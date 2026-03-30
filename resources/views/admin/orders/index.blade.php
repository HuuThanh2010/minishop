@extends('layouts.admin')

@section('title', 'Admin - Orders')

@section('content')
    <h3>All Orders</h3>

    

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ optional($order->user)->email ?? '—' }}</td>
                    <td>{{ number_format($order->total_price, 2) }} USD</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td>
                        <form method="POST" action="{{ url('/admin/orders/'.$order->id.'/status') }}" class="d-inline">
                            @csrf
                            @php
                                $transitions = [
                                    'pending' => ['pending','processing','cancelled'],
                                    'processing' => ['processing','done','cancelled'],
                                    'done' => ['done'],
                                    'cancelled' => ['cancelled'],
                                ];
                                $options = $transitions[$order->status] ?? [$order->status];
                            @endphp
                            <select name="status" class="form-select form-select-sm d-inline w-auto">
                                @foreach($options as $opt)
                                    <option value="{{ $opt }}" {{ $order->status == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary ms-2">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
@endsection
