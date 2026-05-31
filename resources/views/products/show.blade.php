@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-box-open"></i> {{ $product->name }}
                    </h3>
                    <div>
                        <span class="badge fs-6 {{ $product->stock < 10 ? 'bg-danger' : ($product->stock < 50 ? 'bg-warning' : 'bg-success') }}">
                            Stock: {{ $product->stock }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>#{{ $product->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Price:</strong></td>
                                <td><h4 class="text-success">₱{{ number_format($product->price, 2) }}</h4></td>
                            </tr>
                            <tr>
                                <td><strong>Stock Level:</strong></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar {{ $product->stock < 10 ? 'bg-danger' : ($product->stock < 50 ? 'bg-warning' : 'bg-success') }}" 
                                             style="width: {{ min(100, ($product->stock / 200) * 100) }}%;">
                                            {{ $product->stock }} units
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Description:</strong></td>
                                <td>{{ $product->description ?: 'No description' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Stock Status</h6>
                            @if($product->stock == 0)
                                <p class="mb-0"><strong class="text-danger">OUT OF STOCK</strong></p>
                            @elseif($product->stock < 10)
                                <p class="mb-0"><strong class="text-warning">Low Stock - Order more!</strong></p>
                            @elseif($product->stock < 50)
                                <p class="mb-0 text-warning">Medium Stock</p>
                            @else
                                <p class="mb-0 text-success">Good Stock Level</p>
                            @endif
                        </div>

                        <div class="card bg-light">
                            <div class="card-body text-center p-3">
                                <h5>Quick Actions</h5>
                                <div class="btn-group-vertical btn-group-sm w-100" role="group">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit Product
                                    </a>
                                    <a href="{{ route('orders.create') }}" class="btn btn-outline-success">
                                        <i class="fas fa-shopping-cart"></i> Create Order
                                    </a>
                                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-list"></i> All Products
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Products
                    </a>
                    <div>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" 
                              onsubmit="return confirm('Delete {{ $product->name }}? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection