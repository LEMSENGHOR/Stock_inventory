@extends('layouts.app')
@section('title', $supplier->exists ? 'Edit supplier' : 'Add supplier')

@section('content')
<h1 class="h3 page-title mb-3">{{ $supplier->exists ? 'Edit supplier' : 'Add supplier' }}</h1>

<form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}" class="card card-body">
    @csrf
    @if($supplier->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $supplier->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea>
    </div>
    <div>
        <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
