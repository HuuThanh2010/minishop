<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    protected CurrencyService $currency;

    public function __construct(CurrencyService $currency)
    {
        $this->currency = $currency;
    }
    public function index(Request $request)
    {
        $query = Product::query()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        if ($request->filled('search')) {
            $q = $request->query('search');
            $query->where('name', 'like', "%{$q}%");
        }

        $products = $query->paginate(12)->appends($request->query());

        // attach VND price for each product using injected CurrencyService
        foreach ($products->items() as $p) {
            $p->vnd_price = $this->currency->convertToVND((float) $p->price);
        }

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved',
            'data' => ProductResource::collection($products),
            'meta' => [
                'pagination' => [
                    'total' => $products->total(),
                    'count' => $products->count(),
                    'per_page' => $products->perPage(),
                    'current_page' => $products->currentPage(),
                    'total_pages' => $products->lastPage(),
                ],
            ],
        ]);
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);
        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
                'data' => (object) [],
            ], 404);
        }

        // attach VND price
        $product->vnd_price = $this->currency->convertToVND((float) $product->price);

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved',
            'data' => new ProductResource($product),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'string', 'max:255', 'unique:products,slug'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'data' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if (! isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
            $i = 1;
            while (Product::where('slug', $data['slug'])->exists()) {
                $data['slug'] = Str::slug($data['name'])."-{$i}";
                $i++;
            }
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product = Product::create($data);
        $product->vnd_price = $this->currency->convertToVND((float) $product->price);

        return response()->json([
            'success' => true,
            'message' => 'Product created',
            'data' => new ProductResource($product->load('category')),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
                'data' => (object) [],
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['sometimes', 'string', 'max:255'],
            'slug' => ['sometimes', 'string', 'max:255', "unique:products,slug,{$id}"],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
            'category_id' => ['sometimes', 'exists:categories,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'data' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            // delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);
        $product->vnd_price = $this->currency->convertToVND((float) $product->price);

        return response()->json([
            'success' => true,
            'message' => 'Product updated',
            'data' => new ProductResource($product->load('category')),
        ]);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
                'data' => (object) [],
            ], 404);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted',
            'data' => (object) [],
        ]);
    }
}
