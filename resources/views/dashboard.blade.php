@extends('layouts.app', ['title' => 'Dashboard'])
@section('content')
<div class="row g-4 mb-5">
    <!-- Total Customers -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card card-primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-body text-center pt-4">
                <h1 class="display-4 fw-bold text-primary">{{ $total_customers ?? 0 }}</h1>
                <h5 class="text-muted">Total Customers</h5>
                <small class="text-success"><i class="fas fa-arrow-up"></i> +{{ rand(2,10) }} this month</small>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card card-warning">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="card-body text-center pt-4">
                <h1 class="display-4 fw-bold text-warning">{{ $pending_orders ?? 0 }}</h1>
                <h5 class="text-muted">Pending Orders</h5>
                <small class="text-danger"><i class="fas fa-arrow-down"></i> {{ rand(1,5) }} urgent</small>
            </div>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card card-danger">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="card-body text-center pt-4">
                <h1 class="display-4 fw-bold text-danger">{{ $low_stock ?? 0 }}</h1>
                <h5 class="text-muted">Low Stock Alerts</h5>
                <small class="text-warning">Restock needed!</small>
            </div>
        </div>
    </div>

    <!-- Revenue -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card card-success">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="card-body text-center pt-4">
                <h1 class="display-4 fw-bold text-success">₱{{ number_format(rand(50000, 200000), 0) }}</h1>
                <h5 class="text-muted">Monthly Revenue</h5>
                <small class="text-success"><i class="fas fa-arrow-up"></i> +{{ rand(10,30) }}%</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-xl-8">
        <div class="card shadow">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Recent Orders</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-modern">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_orders ?? [] as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td>₱{{ number_format($order->total_amount ?? 0, 2) }}</td>
                            <td>
                                <span class="badge {{ $order->status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                    {{ ucfirst($order->status ?? 'pending') }}
                                </span>
                            </td>
                            <td>{{ $order->delivery_date ?? 'N/A' }}</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-xl-4">
        <div class="card shadow h-100">
            <div class="card-header bg-gradient-success text-white">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-modern">
                        <i class="fas fa-plus me-2"></i>New Order
                    </a>
                    <a href="{{ route('customers.create') }}" class="btn btn-info btn-modern">
                        <i class="fas fa-user-plus me-2"></i>New Customer
                    </a>
                    <a href="{{ route('products.create') }}" class="btn btn-warning btn-modern">
                        <i class="fas fa-box me-2"></i>New Product
                    </a>
                    <a href="/reports" class="btn btn-secondary btn-modern">
                        <i class="fas fa-chart-bar me-2"></i>Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection