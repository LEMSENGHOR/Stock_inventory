@extends('layouts.app')
@section('title', $category->exists ? 'Edit category' : 'Add category')

@section('content')
<h1 class="h3 page-title mb-3">{{ $category->exists ? 'Edit category' : 'Add category' }}</h1>

<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="card card-body">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
    </div>
    <div>
        <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
        <a href="{{ route('categories.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
