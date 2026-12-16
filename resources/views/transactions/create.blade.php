@extends('layouts.app')
@section('title', 'New stock transaction')

@section('content')
<h1 class="h3 page-title mb-3">New stock transaction</h1>

<form method="POST" action="{{ route('transactions.store') }}" class="card card-body">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-select" required>
                <option value="">Choose...</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id', $selectedProduct) == $product->id)>
                        {{ $product->sku }} - {{ $product->name }} (stock: {{ $product->quantity }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="in" @selected(old('type') === 'in')>Stock in</option>
                <option value="out" @selected(old('type') === 'out')>Stock out</option>
                <option value="adjustment" @selected(old('type') === 'adjustment')>Adjustment</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" required>
            <div class="form-text">For adjustment, use a minus number to reduce stock.</div>
        </div>
        <div class="col-md-6" id="supplier-box">
            <label class="form-label">Supplier (stock in only)</label>
            <select name="supplier_id" class="form-select">
                <option value="">None</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Reference no.</label>
            <input type="text" name="reference_no" class="form-control" value="{{ old('reference_no') }}">
        </div>
        <div class="col-12">
            <label class="form-label">Note</label>
            <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const type = document.getElementById('type');
    const supplierBox = document.getElementById('supplier-box');
    const toggleSupplier = () => supplierBox.classList.toggle('d-none', type.value !== 'in');
    type.addEventListener('change', toggleSupplier);
    toggleSupplier();
</script>
@endpush
