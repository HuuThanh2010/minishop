@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Products</h3>
    </div>

    <div class="row row-cols-1 row-cols-md-4 g-4">
        @forelse($products as $product)
            <div class="col">
                <a href="{{ url('/products/'.$product->id) }}" style="color:inherit;text-decoration:none;display:block;cursor:pointer;">
                    <div class="card h-100">
                        @if($product->image)
                            @php $img = $product->image; @endphp
                            @if(\Illuminate\Support\Str::startsWith($img, ['http://','https://']))
                                <img src="{{ $img }}" class="card-img-top" alt="{{ $product->name }}" style="width:100%;height:180px;object-fit:cover;">
                            @else
                                <img src="{{ asset('storage/'.$img) }}" class="card-img-top" alt="{{ $product->name }}" style="width:100%;height:180px;object-fit:cover;">
                            @endif
                        @else
                            <svg class="bd-placeholder-img card-img-top" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#868e96"></rect></svg>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text mb-1">USD: {{ number_format($product->price, 2) }}</p>
                            @php
                                $vnd = isset($product->vnd_price) ? $product->vnd_price : ($product->price * 25000);
                                // round to nearest thousand
                                $vndRounded = round($vnd / 1000) * 1000;
                                $vndFormatted = number_format($vndRounded, 0, ',', '.');
                            @endphp
                            <p class="card-text mb-3">VND: {{ $vndFormatted }} ₫</p>

                            <form method="POST" action="/cart/add" class="mt-auto" onsubmit="event.stopPropagation();">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-primary w-100" onclick="event.stopPropagation();">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <p>No products found.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@endsection
