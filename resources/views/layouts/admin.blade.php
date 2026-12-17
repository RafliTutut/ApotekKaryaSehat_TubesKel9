<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Apotek')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/apotek.css') }}">
</head>
<body>
    <div class="aks-admin-shell">
        <aside class="aks-admin-sidebar light">
            <div>
                <strong>Panel Admin</strong>
                <nav class="aks-admin-nav">
                    @foreach ([
                        'admin.dashboard' => 'Dashboard',
                        'admin.medicines.index' => 'Data Obat',
                        'admin.orders.index' => 'Pesanan',
                        'admin.info.edit' => 'Info Apotek',
                        'admin.report' => 'Laporan',
                    ] as $route => $label)
                        <a class="aks-admin-nav-link {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <a class="aks-admin-nav-link" href="{{ route('home') }}">Lihat Website</a>
        </aside>

        <main class="aks-admin-main">
            @include('layouts.messages')
            @yield('content')
        </main>
    </div>
</body>
</html>