@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2><i class="fas fa-box"></i> Products</h2>
    <a href="/products/create" class="btn btn-primary">Add Product</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>₱{{ number_format($product->price, 2) }}</td>
                <td>
                    <span class="badge {{ $product->stock < 10 ? 'bg-danger' : 'bg-success' }}">
                        {{ $product->stock }}
                    </span>
                </td>
               <td>
    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">View</a>
    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" 
          onsubmit="return confirm('Delete {{ $product->name }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
    </form>
</td>
            @empty
            <tr><td colspan="5" class="text-center">No products</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection