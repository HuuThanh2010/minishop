@extends('layouts.admin')

@section('title', 'Admin - Edit Product')

@section('content')
    <h3>Edit Product</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/products/{{ $product->id }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" value="{{ old('name', $product->name) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price (USD)</label>
                <input name="price" value="{{ old('price', $product->price) }}" class="form-control" type="number" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock</label>
                <input name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" type="number">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">-- select --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Image URL</label>
            <input name="image" value="{{ old('image', $product->image) }}" class="form-control" placeholder="https://... or storage path">
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="/admin/products" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
