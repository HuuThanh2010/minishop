@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                @php $img = $product->image; @endphp
                @if(\Illuminate\Support\Str::startsWith($img, ['http://','https://']))
                    <img src="{{ $img }}" class="img-fluid" alt="{{ $product->name }}">
                @else
                    <img src="{{ asset('storage/'.$img) }}" class="img-fluid" alt="{{ $product->name }}">
                @endif
            @else
                <div class="border bg-light" style="height:400px;display:flex;align-items:center;justify-content:center">No image</div>
            @endif
        </div>
        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted">Category: {{ $product->category->name ?? '—' }}</p>
            <p>{!! nl2br(e($product->description)) !!}</p>

            <p><strong>Price:</strong> {{ number_format($product->price, 2) }} USD</p>
            @php
                $vnd = isset($product->vnd_price) ? $product->vnd_price : ($product->price * 25000);
                $vndRounded = round($vnd / 1000) * 1000;
                $vndFormatted = number_format($vndRounded, 0, ',', '.');
            @endphp
            <p><strong>Approx:</strong> {{ $vndFormatted }} ₫</p>

            <p><strong>Stock:</strong> {{ $product->stock }}</p>

            <form method="POST" action="/cart/add" class="d-inline">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1" min="1" class="form-control d-inline w-auto me-2" style="width:100px;"> 
                <button class="btn btn-primary">Add to cart</button>
            </form>

            <a href="/products" class="btn btn-outline-secondary btn-back">Back to Products</a>
        </div>
    </div>
@endsection
