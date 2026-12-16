@extends('layouts.app')
@section('title', $product->exists ? 'Edit product' : 'Add product')

@section('content')
<h1 class="h3 page-title mb-3">{{ $product->exists ? 'Edit product' : 'Add product' }}</h1>

<form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="card card-body">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Choose...</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Cost price</label>
            <input type="number" step="0.01" min="0" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Selling price</label>
            <input type="number" step="0.01" min="0" name="selling_price" class="form-control" value="{{ old('selling_price', $product->selling_price) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Reorder level</label>
            <input type="number" min="0" name="reorder_level" class="form-control" value="{{ old('reorder_level', $product->reorder_level) }}" required>
        </div>
        @unless($product->exists)
            <div class="col-md-4">
                <label class="form-label">Opening quantity</label>
                <input type="number" min="0" name="opening_quantity" class="form-control" value="{{ old('opening_quantity', 0) }}">
            </div>
        @endunless
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
        <a href="{{ route('products.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
