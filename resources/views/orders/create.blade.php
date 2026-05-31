@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-md-8">
        <h2><i class="fas fa-shopping-cart"></i> New Order</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Customer <span class="text-danger">*</span></label>
                <select name="customer_id" class="form-control" required>
                    <option value="">Select Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} - {{ $customer->phone }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Delivery Date <span class="text-danger">*</span></label>
                <input type="date" name="delivery_date" class="form-control" 
                       value="{{ old('delivery_date') }}" 
                       required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>

            <h5>Order Items <span class="text-danger">*</span></h5>
            <div id="order-items">
                <div class="item-row mb-3 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Product</label>
                            <select name="items[0][product_id]" class="form-control product-select" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                        {{ $product->name }} - ₱{{ number_format($product->price, 2) }} (Stock: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Quantity</label>
                            <input type="number" name="items[0][quantity]" class="form-control quantity" min="1" max="100" required>
                        </div>
                        <div class="col-md-3">
                            <label>Subtotal</label>
                            <input type="number" class="form-control subtotal" readonly step="0.01">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-primary mb-3" onclick="addItemRow()">+ Add Another Item</button>

            <div class="text-end">
                <button type="submit" class="btn btn-success btn-lg">Create Order</button>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
let rowIndex = 1;

function addItemRow() {
    const container = document.getElementById('order-items');
    const newRow = `
        <div class="item-row mb-3 p-3 border rounded">
            <div class="row">
                <div class="col-md-4">
                    <label>Product</label>
                    <select name="items[${rowIndex}][product_id]" class="form-control product-select" required>
                        <option value="">Select Product</option>
                        ${document.querySelector('.product-select').innerHTML}
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Quantity</label>
                    <input type="number" name="items[${rowIndex}][quantity]" class="form-control quantity" min="1" max="100" required>
                </div>
                <div class="col-md-3">
                    <label>Subtotal</label>
                    <input type="number" class="form-control subtotal" readonly step="0.01">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newRow);
    rowIndex++;
    attachEventListeners(); // Re-attach listeners to new row
}

function removeRow(button) {
    if (document.querySelectorAll('.item-row').length > 1) {
        button.closest('.item-row').remove();
    }
}

function attachEventListeners() {
    document.querySelectorAll('.product-select').forEach(select => {
        select.removeEventListener('change', handleProductChange);
        select.addEventListener('change', handleProductChange);
    });
    
    document.querySelectorAll('.quantity').forEach(input => {
        input.removeEventListener('input', handleQuantityChange);
        input.addEventListener('input', handleQuantityChange);
    });
}

function handleProductChange(e) {
    const row = e.target.closest('.item-row');
    const price = e.target.selectedOptions[0]?.dataset.price || 0;
    const quantityInput = row.querySelector('.quantity');
    const subtotalInput = row.querySelector('.subtotal');
    
    quantityInput.dataset.price = price;
    if (quantityInput.value) {
        subtotalInput.value = (price * quantityInput.value).toFixed(2);
    }
}

function handleQuantityChange(e) {
    const row = e.target.closest('.item-row');
    const price = e.target.dataset.price || 0;
    const subtotalInput = row.querySelector('.subtotal');
    subtotalInput.value = (price * e.target.value).toFixed(2);
}

// Initialize
document.addEventListener('DOMContentLoaded', attachEventListeners);
</script>
@endsection