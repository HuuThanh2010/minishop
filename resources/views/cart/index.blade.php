@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <h3>Your Cart</h3>

    @if(empty($items))
        <p>Your cart is empty.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price (USD)</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $it)
                    <tr>
                        <td>{{ $it['product']->name }}</td>
                        <td>{{ $it['quantity'] }}</td>
                        <td>{{ number_format($it['product']->price, 2) }}</td>
                        <td>{{ number_format($it['subtotal'], 2) }}</td>
                        <td>
                            <form method="POST" action="/cart/remove">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $it['product']->id }}">
                                <button class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="/products" class="btn btn-secondary">Continue Shopping</a>
            </div>
            <div class="d-flex align-items-center">
                <h5 class="me-3">Total: {{ number_format($total, 2) }} USD</h5>
                @auth
                    <form method="POST" action="/checkout">
                        @csrf
                        <button class="btn btn-success">Checkout</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-primary">Login to Checkout</a>
                @endauth
            </div>
        </div>
    @endif
@endsection
