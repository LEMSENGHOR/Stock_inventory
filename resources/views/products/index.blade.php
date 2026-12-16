@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 page-title mb-0">Products</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add product</a>
    @endif
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" class="form-control" placeholder="Search name or SKU" value="{{ request('q') }}">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="low" @checked(request('low_stock'))>
            <label class="form-check-label" for="low">Low stock only</label>
        </div>
    </div>
    <div class="col-md-3">
        <button class="btn btn-secondary">Filter</button>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Reset</a>
    </div>
</form>

<div class="card table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>SKU</th><th>Name</th><th>Category</th><th class="text-end">Cost</th><th class="text-end">Price</th><th class="text-end">Qty</th><th class="text-end">Actions</th></tr>
        </thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->sku }}</td>
                <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                <td>{{ $product->category->name }}</td>
                <td class="text-end">{{ number_format($product->cost_price, 2) }}</td>
                <td class="text-end">{{ number_format($product->selling_price, 2) }}</td>
                <td class="text-end">
                    <span class="badge {{ $product->isLowStock() ? 'text-bg-danger' : 'text-bg-success' }}">{{ $product->quantity }}</span>
                </td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('transactions.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-outline-primary">Stock</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete this product AND all of its stock history?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">No products found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
