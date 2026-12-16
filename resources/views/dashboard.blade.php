@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="h3 page-title mb-3"><i class="bi bi-speedometer2 text-primary"></i> Dashboard</h1>

<div class="row g-3 mb-4">
    @foreach([
        ['Products', $productCount, 'bi-box-seam', '#4f46e5', '#eef2ff'],
        ['Categories', $categoryCount, 'bi-tags', '#0891b2', '#ecfeff'],
        ['Suppliers', $supplierCount, 'bi-truck', '#d97706', '#fffbeb'],
        ['Stock value (cost)', number_format($stockValue, 2), 'bi-cash-stack', '#059669', '#ecfdf5'],
        ['Low stock', $lowStockCount, 'bi-exclamation-triangle', '#dc2626', '#fef2f2'],
    ] as [$label, $value, $icon, $color, $bg])
        <div class="col-6 col-lg">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="color: {{ $color }}; background: {{ $bg }}"><i class="bi {{ $icon }}"></i></div>
                    <div>
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-4 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Low stock</span>
                <a href="{{ route('products.index', ['low_stock' => 1]) }}">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Reorder at</th></tr></thead>
                    <tbody>
                    @forelse($lowStock as $product)
                        <tr>
                            <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                            <td class="text-end text-danger">{{ $product->quantity }}</td>
                            <td class="text-end">{{ $product->reorder_level }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted text-center">All stock is OK.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Recent stock activity</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Date</th><th>Product</th><th>Type</th><th class="text-end">Qty</th><th>By</th></tr></thead>
                    <tbody>
                    @forelse($recent as $item)
                        <tr>
                            <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td>@include('transactions.badge', ['type' => $item->type])</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td>{{ $item->user->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted text-center">No activity yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
