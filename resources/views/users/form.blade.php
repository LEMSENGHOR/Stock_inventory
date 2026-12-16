@extends('layouts.app')
@section('title', $user->exists ? 'Edit user' : 'Add user')

@section('content')
<h1 class="h3 page-title mb-3">{{ $user->exists ? 'Edit user' : 'Add user' }}</h1>

<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card card-body">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select">
            <option value="staff" @selected(old('role', $user->role) === 'staff')>Staff</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Password @if($user->exists)<span class="text-muted">(leave empty to keep)</span>@endif</label>
        <input type="password" name="password" class="form-control" minlength="8" @required(! $user->exists)>
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control" @required(! $user->exists)>
    </div>
    <div>
        <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
        <a href="{{ route('users.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
