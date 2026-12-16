@extends('layouts.app')
@section('title', 'Stock transactions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 page-title mb-0">Stock transactions</h1>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New transaction</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="">All types</option>
            @foreach(['in' => 'In', 'out' => 'Out', 'adjustment' => 'Adjustment'] as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><input type="date" name="from" class="form-control" value="{{ request('from') }}" title="From date"></div>
    <div class="col-md-3"><input type="date" name="to" class="form-control" value="{{ request('to') }}" title="To date"></div>
    <div class="col-md-3">
        <button class="btn btn-secondary">Filter</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-primary">Reset</a>
    </div>
</form>

<div class="card table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Product</th><th>Type</th><th class="text-end">Qty</th><th>Supplier</th><th>Reference</th><th>Note</th><th>By</th></tr></thead>
        <tbody>
        @forelse($transactions as $item)
            <tr>
                <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                <td><a href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a></td>
                <td>@include('transactions.badge', ['type' => $item->type])</td>
                <td class="text-end">{{ $item->quantity }}</td>
                <td>{{ $item->supplier?->name ?? '-' }}</td>
                <td>{{ $item->reference_no ?? '-' }}</td>
                <td>{{ $item->note ?? '-' }}</td>
                <td>{{ $item->user->name }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">No transactions.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection
