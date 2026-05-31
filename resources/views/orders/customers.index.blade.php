@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-users"></i> Customers
        <span class="badge bg-primary">{{ $customers->total() ?? 0 }}</span>
    </h2>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Customer
    </a>
</div>

@if($customers->isEmpty())
    <div class="alert alert-info text-center">
        <h4>No customers yet</h4>
        <p>
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                Create first customer
            </a>
        </p>
    </div>
@else
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Balance</th>
                <th>Orders</th>
                <th>Total Qty</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td><strong>#{{ $customer->id }}</strong></td>
                <td>{{ $customer->name }}</td>
                <td><i class="fas fa-phone"></i> {{ $customer->phone }}</td>
                <td>{{ Str::limit($customer->address, 30) }}</td>
                <td>
                    <span class="badge {{ $customer->balance > 0 ? 'bg-success' : 'bg-secondary' }}">
                        ₱{{ number_format($customer->balance, 2) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ ($customer->orders_count ?? 0) == 0 ? 'bg-danger' : 'bg-primary' }}">
                        {{ $customer->orders_count ?? 0 }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ ($customer->total_items_ordered ?? 0) == 0 ? 'bg-danger' : 'bg-info' }}">
                        {{ $customer->total_items_ordered ?? 0 }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-info" title="View">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete {{ $customer->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $customers->appends(request()->query())->links() }}
</div>
@endif

@endsection