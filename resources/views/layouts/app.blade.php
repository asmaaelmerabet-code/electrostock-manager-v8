<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tableau de bord') — ElectroStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="es-app">
    <aside class="es-sidebar">
        <div class="es-sidebar-brand">
            <h1>ElectroStock</h1>
            <span>Gestion de stock électronique</span>
        </div>
        <nav class="es-nav">
            <a href="{{ route('dashboard') }}" class="es-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="es-nav-icon">📊</span> Tableau de bord
            </a>
            <a href="{{ route('products.index') }}" class="es-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="es-nav-icon">📦</span> Produits
            </a>
            <a href="{{ route('stock.index') }}" class="es-nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}">
                <span class="es-nav-icon">🏪</span> Stock
            </a>
            <a href="{{ route('sales.index') }}" class="es-nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <span class="es-nav-icon">💰</span> Ventes
            </a>
        </nav>
    </aside>

    <div class="es-main">
        <header class="es-topbar">
            <h1 class="es-topbar-title">@yield('page-title', 'ElectroStock Manager')</h1>
            <span class="text-muted small">{{ now()->translatedFormat('l d F Y') }}</span>
        </header>

        <main class="es-content">
            @if(session('success'))
                <div class="es-alert es-alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="es-alert es-alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="es-alert es-alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
