<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    protected CurrencyService $currency;

    public function __construct(CurrencyService $currency)
    {
        $this->currency = $currency;
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        if ($request->filled('search')) {
            $q = $request->query('search');
            $query->where('name', 'like', "%{$q}%");
        }

        $products = $query->paginate(12)->appends($request->query());

        foreach ($products->items() as $p) {
            $p->vnd_price = $this->currency->convertToVND((float) $p->price);
        }

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show product detail page.
     */
    public function show(Request $request, $id)
    {
        $product = Product::with('category')->find($id);
        if (! $product) {
            return redirect('/products')->with('error', 'Product not found');
        }

        $product->vnd_price = $this->currency->convertToVND((float) $product->price);

        return view('products.show', compact('product'));
    }

    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $cart = $request->session()->get('cart', []);
        $pid = (int) $data['product_id'];
        $qty = (int) $data['quantity'];

        if (isset($cart[$pid])) {
            $cart[$pid] = $cart[$pid] + $qty;
        } else {
            $cart[$pid] = $qty;
        }

        $request->session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Added to cart');
    }

    public function cart(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = [];
        $total = 0;

        if (! empty($cart)) {
            $productIds = array_keys($cart);
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart as $pid => $qty) {
                $product = $products->get($pid);
                if (! $product) continue;
                $subtotal = $product->price * $qty;
                $items[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        return view('cart.index', ['items' => $items, 'total' => $total]);
    }

    public function removeFromCart(Request $request)
    {
        $pid = (int) $request->input('product_id');
        $cart = $request->session()->get('cart', []);
        if (isset($cart[$pid])) {
            unset($cart[$pid]);
            $request->session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Removed from cart');
    }

    public function checkout(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return redirect('/login');
        }

        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('success', 'Cart is empty');
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        // check stock
        foreach ($cart as $pid => $qty) {
            $product = $products->get($pid);
            if (! $product) {
                return redirect()->back()->with('error', "Product {$pid} not found");
            }
            if ($product->stock < $qty) {
                return redirect()->back()->with('error', "Insufficient stock for {$product->name}");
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

            // clear cart
            $request->session()->forget('cart');

            return redirect()->route('checkout.success', $order->id);
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Order failed: '.$e->getMessage());
        }
    }

    public function success(Request $request, $id)
    {
        $user = $request->user();
        $order = Order::with('items.product')->find($id);
        if (! $order) {
            return redirect('/')->with('error', 'Order not found');
        }
        if ($order->user_id !== $user->id) {
            return redirect('/')->with('error', 'Unauthorized');
        }

        return view('checkout.success', ['order' => $order]);
    }

    /**
     * Show authenticated user's order history.
     */
    public function history(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('orders.history', compact('orders'));
    }

    /**
     * Show a single order's details for the authenticated user.
     */
    public function orderShow(Request $request, $id)
    {
        $user = $request->user();
        $order = Order::with('items.product')->find($id);
        if (! $order || $order->user_id !== $user->id) {
            return redirect('/')->with('error', 'Order not found or unauthorized');
        }

        return view('orders.show', compact('order'));
    }
}
