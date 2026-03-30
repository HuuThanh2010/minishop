@extends('layouts.app')

@section('title', 'Order #'.$order->id)

@section('content')
    <h3>Order #{{ $order->id }}</h3>

    <p><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
    <p><strong>Total:</strong> {{ number_format($order->total_price, 2) }} USD</p>
    <p><strong>Status:</strong> <span class="badge bg-{{ ['pending'=>'warning','processing'=>'primary','done'=>'success','cancelled'=>'danger'][$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span></p>

    <h5>Items</h5>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted product' }}</td>
                    <td>{{ number_format($item->price, 2) }} USD</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price * $item->quantity, 2) }} USD</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ url('/orders/history') }}" class="btn btn-secondary">Back to orders</a>
@endsection
