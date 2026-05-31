@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-user"></i> Customer Details</h3>
                <div>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>#{{ $customer->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td><h5 class="text-primary">{{ $customer->name }}</h5></td>
                            </tr>
                            <tr>
                                <td><strong>Phone:</strong></td>
                                <td><i class="fas fa-phone text-success"></i> {{ $customer->phone }}</td>
                            </tr>
                            <tr>
                                <td><strong>Address:</strong></td>
                                <td>{{ $customer->address }}</td>
                            </tr>
                            <tr>
                                <td><strong>Balance:</strong></td>
                                <td>
                                    <span class="badge fs-6 {{ $customer->balance > 0 ? 'bg-success' : 'bg-secondary' }}">
                                        ₱{{ number_format($customer->balance, 2) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Orders:</strong></td>
                                <td><span class="badge bg-info fs-6">{{ $customer->orders_count }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $customer->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Updated:</strong></td>
                                <td>{{ $customer->updated_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Recent Orders</h5>
            </div>
            <div class="card-body">
                @if($customer->orders->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($customer->orders->take(5) as $order)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>#{{ $order->id }}</strong> 
                                <br>
                                <small>{{ $order->delivery_date->format('M d') }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'delivered' ? 'success' : 'danger') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <br><small>₱{{ number_format($order->total_amount, 2) }}</small>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>No orders yet</p>
                        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">Create Order</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection