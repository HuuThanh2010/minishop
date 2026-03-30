@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Order Placed</h3>
            <p>Your order <strong>#{{ $order->id }}</strong> has been placed successfully.</p>

            <h5>Items</h5>
            <ul class="list-group mb-3">
                @foreach($order->items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $item->product->name }}</strong>
                            <div class="small text-muted">Qty: {{ $item->quantity }}</div>
                        </div>
                        <div>{{ number_format($item->price * $item->quantity, 2) }} USD</div>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex justify-content-between">
                <div></div>
                <div>
                    <h5>Total: {{ number_format($order->total_price, 2) }} USD</h5>
                </div>
            </div>

            <a href="/products" class="btn btn-primary mt-3">Continue Shopping</a>
        </div>
    </div>
@endsection
