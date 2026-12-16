<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventory') - Inventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --brand: #4f46e5; --brand-dark: #4338ca; }
        body { font-family: 'Inter', 'Kantumruy Pro', sans-serif; background: #f3f4f8; color: #1f2937; }
        .navbar-app { background: linear-gradient(90deg, #1e1b4b, #312e81); box-shadow: 0 2px 10px rgba(0,0,0,.15); }
        .navbar-app .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .navbar-app .nav-link { color: rgba(255,255,255,.75); border-radius: 8px; padding: .5rem .85rem; margin: 0 .1rem; }
        .navbar-app .nav-link:hover { color: #fff; background: rgba(255,255,255,.1); }
        .navbar-app .nav-link.active { color: #fff; background: rgba(255,255,255,.18); }
        .card { border: 0; border-radius: 14px; box-shadow: 0 1px 3px rgba(16,24,40,.08), 0 1px 2px rgba(16,24,40,.04); }
        .card-header { background: #fff; border-bottom: 1px solid #eef0f4; font-weight: 600; border-radius: 14px 14px 0 0 !important; padding: .9rem 1.1rem; }
        .table > :not(caption) > * > * { padding: .8rem 1rem; }
        .table thead th { background: #f8f9fc; color: #6b7280; font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 600; border-bottom: 1px solid #eef0f4; }
        .table-hover tbody tr:hover { background: #f5f6ff; }
        .btn { border-radius: 8px; font-weight: 500; }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .form-control, .form-select { border-radius: 8px; padding: .55rem .8rem; border-color: #dfe3ea; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(79,70,229,.15); }
        .page-title { font-weight: 700; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .alert { border: 0; border-radius: 10px; }
        a { text-decoration: none; }
        .pagination { margin-bottom: 0; }
    </style>
</head>
<body>
@auth
<nav class="navbar navbar-expand-lg navbar-dark navbar-app mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}"><i class="bi bi-boxes me-1"></i> Inventory</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('products.*')) active @endif" href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i> Products</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('transactions.*')) active @endif" href="{{ route('transactions.index') }}"><i class="bi bi-arrow-left-right"></i> Stock</a></li>
                @if(auth()->user()->isAdmin())
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('categories.*')) active @endif" href="{{ route('categories.index') }}"><i class="bi bi-tags"></i> Categories</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('suppliers.*')) active @endif" href="{{ route('suppliers.index') }}"><i class="bi bi-truck"></i> Suppliers</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('users.*')) active @endif" href="{{ route('users.index') }}"><i class="bi bi-people"></i> Users</a></li>
                @endif
            </ul>
            @php
                $me = auth()->user();
                $impersonating = session('impersonator_id');
                $others = $me->isAdmin()
                    ? \App\Models\User::where('id', '!=', $me->id)->orderBy('name')->get()
                    : collect();
            @endphp

            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="rounded-circle bg-light text-dark fw-bold d-flex align-items-center justify-content-center" style="width:34px;height:34px">
                        {{ strtoupper(mb_substr($me->name, 0, 1)) }}
                    </span>
                    <span class="d-none d-lg-inline">{{ $me->name }}</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="min-width: 290px; border-radius: 14px;">
                    <li>
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light border border-primary-subtle">
                            <span class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width:44px;height:44px">
                                {{ strtoupper(mb_substr($me->name, 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-semibold">{{ $me->name }}</div>
                                <div class="small text-muted">{{ $me->email }} &middot; {{ ucfirst($me->role) }}</div>
                            </div>
                        </div>
                    </li>

                    @if($impersonating)
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('users.switch-back') }}">
                                @csrf
                                <button class="dropdown-item rounded-3 py-2"><i class="bi bi-arrow-return-left me-2"></i> Back to admin</button>
                            </form>
                        </li>
                    @endif

                    @if($others->isNotEmpty())
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2 small text-muted mb-1">Switch account</li>
                        @foreach($others as $other)
                            <li>
                                <form method="POST" action="{{ route('users.switch', $other) }}">
                                    @csrf
                                    <button class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-3">
                                        <span class="rounded-circle bg-secondary-subtle text-dark fw-bold d-flex align-items-center justify-content-center" style="width:36px;height:36px">
                                            {{ strtoupper(mb_substr($other->name, 0, 1)) }}
                                        </span>
                                        <span>
                                            <span class="d-block fw-medium">{{ $other->name }}</span>
                                            <span class="d-block small text-muted">{{ ucfirst($other->role) }}</span>
                                        </span>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    @endif

                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item rounded-3 py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
@endauth

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
