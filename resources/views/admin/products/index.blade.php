@extends('layouts.admin')

@section('title', 'Admin - Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Products</h3>
        <a href="/admin/products/create" class="btn btn-sm btn-primary">Add Product</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price (USD)</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td style="width:80px"><img src="{{ (Str::startsWith($p->image, ['http://','https://']) ? $p->image : asset('storage/'.$p->image)) }}" style="width:60px;height:40px;object-fit:cover"></td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->category->name ?? '—' }}</td>
                    <td>{{ number_format($p->price,2) }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>
                        <a href="/admin/products/{{ $p->id }}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>

                        <form method="POST" action="/admin/products/{{ $p->id }}" class="d-inline" onsubmit="return confirm('Delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection
