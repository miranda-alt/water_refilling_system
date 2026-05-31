@extends('layouts.app')
@section('content')
<h2>Edit Customer: {{ $customer->name }}</h2>
<form action="{{ route('customers.update', $customer) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Address <span class="text-danger">*</span></label>
        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address', $customer->address) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Balance</label>
        <input type="number" name="balance" step="0.01" class="form-control @error('balance') is-invalid @enderror" value="{{ old('balance', $customer->balance) }}">
    </div>
    <button type="submit" class="btn btn-success">Update Customer</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection