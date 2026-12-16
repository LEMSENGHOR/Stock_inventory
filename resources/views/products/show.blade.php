@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 page-title mb-0">{{ $product->name }}</h1>
    <a href="{{ route('transactions.create', ['product_id' => $product->id]) }}" class="btn btn-primary">Stock in / out</a>
</div>

<div class="card card-body mb-4">
    <dl class="row mb-0">
        <dt class="col-sm-3">SKU</dt><dd class="col-sm-9">{{ $product->sku }}</dd>
        <dt class="col-sm-3">Category</dt><dd class="col-sm-9">{{ $product->category->name }}</dd>
        <dt class="col-sm-3">Cost price</dt><dd class="col-sm-9">{{ number_format($product->cost_price, 2) }}</dd>
        <dt class="col-sm-3">Selling price</dt><dd class="col-sm-9">{{ number_format($product->selling_price, 2) }}</dd>
        <dt class="col-sm-3">Quantity</dt>
        <dd class="col-sm-9">
            {{ $product->quantity }}
            @if($product->isLowStock()) <span class="badge text-bg-danger">Low stock</span> @endif
        </dd>
        <dt class="col-sm-3">Reorder level</dt><dd class="col-sm-9">{{ $product->reorder_level }}</dd>
        <dt class="col-sm-3">Description</dt><dd class="col-sm-9">{{ $product->description ?: '-' }}</dd>
    </dl>
</div>

<h2 class="h5">Stock history</h2>
<div class="card table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Date</th><th>Type</th><th class="text-end">Qty</th><th>Supplier</th><th>Reference</th><th>Note</th><th>By</th></tr></thead>
        <tbody>
        @forelse($transactions as $item)
            <tr>
                <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                <td>@include('transactions.badge', ['type' => $item->type])</td>
                <td class="text-end">{{ $item->quantity }}</td>
                <td>{{ $item->supplier?->name ?? '-' }}</td>
                <td>{{ $item->reference_no ?? '-' }}</td>
                <td>{{ $item->note ?? '-' }}</td>
                <td>{{ $item->user->name }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">No history yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection
