<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    private function cartCacheKey(int $userId): string
    {
        return "api_cart_user_{$userId}";
    }

    private function getCartForUser(int $userId): array
    {
        return Cache::get($this->cartCacheKey($userId), []);
    }

    private function putCartForUser(int $userId, array $cart): void
    {
        Cache::put($this->cartCacheKey($userId), $cart, now()->addDay());
    }

    private function forgetCartForUser(int $userId): void
    {
        Cache::forget($this->cartCacheKey($userId));
    }

    public function addToCart(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
                'data' => (object) [],
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'data' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $cart = $this->getCartForUser($user->id);
        $pid = (int) $data['product_id'];
        $qty = (int) $data['quantity'];

        if (isset($cart[$pid])) {
            $cart[$pid] = $cart[$pid] + $qty;
        } else {
            $cart[$pid] = $qty;
        }

        $this->putCartForUser($user->id, $cart);

        return response()->json([
            'success' => true,
            'message' => 'Added to cart',
            'data' => $cart,
        ]);
    }

    public function cart(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
                'data' => (object) [],
            ], 401);
        }

        $cart = $this->getCartForUser($user->id);
        if (empty($cart)) {
            return response()->json([
                'success' => true,
                'message' => 'Cart is empty',
                'data' => ['items' => [], 'total' => 0],
            ]);
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        $total = 0;
        foreach ($cart as $pid => $qty) {
            $product = $products->get($pid);
            if (! $product) continue;
            $subtotal = $product->price * $qty;
            $items[] = [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => $product->image ? url('storage/'.$product->image) : null,
                ],
                'quantity' => $qty,
                'subtotal' => (float) $subtotal,
            ];
            $total += $subtotal;
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart retrieved',
            'data' => ['items' => $items, 'total' => (float) $total],
        ]);
    }

    public function removeFromCart(Request $request, $product_id)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
                'data' => (object) [],
            ], 401);
        }

        $cart = $this->getCartForUser($user->id);
        $pid = (int) $product_id;
        if (isset($cart[$pid])) {
            unset($cart[$pid]);
            $this->putCartForUser($user->id, $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Removed from cart',
            'data' => $cart,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
                'data' => (object) [],
            ], 401);
        }

        $cart = $this->getCartForUser($user->id);
        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty',
                'data' => (object) [],
            ], 400);
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        // check stock
        foreach ($cart as $pid => $qty) {
            $product = $products->get($pid);
            if (! $product) {
                return response()->json([
                    'success' => false,
                    'message' => "Product {$pid} not found",
                    'data' => (object) [],
                ], 404);
            }
            if ($product->stock < $qty) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for product {$product->name}",
                    'data' => (object) [],
                ], 400);
            }
        }

        DB::beginTransaction();
        try {
            $total = 0;
            foreach ($cart as $pid => $qty) {
                $p = $products->get($pid);
                $total += $p->price * $qty;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart as $pid => $qty) {
                $p = $products->get($pid);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'quantity' => $qty,
                    'price' => $p->price,
                ]);

                // decrement stock
                $p->decrement('stock', $qty);
            }

            DB::commit();

            $this->forgetCartForUser($user->id);

            return response()->json([
                'success' => true,
                'message' => 'Order placed',
                'data' => $order->load('items.product'),
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Order failed: ' . $e->getMessage(),
                'data' => (object) [],
            ], 500);
        }
    }

    public function userOrders(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)->with('items.product')->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved',
            'data' => $orders,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'in:pending,processing,done,cancelled'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'data' => $validator->errors(),
            ], 422);
        }

        $order = Order::find($id);
        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
                'data' => (object) [],
            ], 404);
        }

        $current = $order->status;
        $next = $request->input('status');
        $transitions = [
            'pending' => ['pending', 'processing', 'cancelled'],
            'processing' => ['processing', 'done', 'cancelled'],
            'done' => ['done'],
            'cancelled' => ['cancelled'],
        ];

        if (! isset($transitions[$current]) || ! in_array($next, $transitions[$current], true)) {
            return response()->json([
                'success' => false,
                'message' => "Invalid transition from {$current} to {$next}",
                'data' => (object) [],
            ], 422);
        }

        if ($next === $current) {
            return response()->json([
                'success' => true,
                'message' => 'No change',
                'data' => $order,
            ]);
        }

        $order->status = $request->input('status');
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Order status updated',
            'data' => $order,
        ]);
    }
}
