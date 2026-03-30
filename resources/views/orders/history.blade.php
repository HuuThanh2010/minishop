@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <h3>My Orders</h3>

    @if($orders->isEmpty())
        <p>No orders found.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Total (USD)</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            @php
                                $status = $order->status;
                                $map = [
                                    'pending' => 'warning',
                                    'processing' => 'primary',
                                    'done' => 'success',
                                    'cancelled' => 'danger',
                                ];
                            @endphp
                            <span class="badge bg-{{ $map[$status] ?? 'secondary' }}">{{ ucfirst($status) }}</span>
                        </td>
                        <td>
                            <a href="{{ url('/orders/'.$order->id) }}" class="btn btn-sm btn-outline-primary">View details</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links('pagination::bootstrap-5') }}
    @endif
@endsection
