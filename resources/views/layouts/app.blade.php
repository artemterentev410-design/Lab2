<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AutoSalon') — AutoSalon</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">A</span><span>AUTO<span class="accent">SALON</span></span></a>
        <div class="menu-caption">МЕНЮ</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ <span>Панель управления</span></a>
        <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">♙ <span>Покупатели</span></a>
        <a class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}" href="{{ route('cars.index') }}">▣ <span>Автомобили</span></a>
        <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">▤ <span>Заказы</span></a>
        <div class="sidebar-bottom"><span class="status-dot"></span> Система автосалона</div>
    </aside>
    <main class="main">
        <header class="topbar"><div><span class="topbar-label">УПРАВЛЕНИЕ АВТОСАЛОНОМ</span><h1>@yield('heading', 'Панель управления')</h1></div><div class="admin-chip"><span class="avatar">AD</span><span>Администратор</span></div></header>
        @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert error">{{ session('error') }}</div> @endif
        @if($errors->any()) <div class="alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div> @endif
        @yield('content')
        <footer>© {{ date('Y') }} AutoSalon · Система управления автосалоном</footer>
    </main>
</div>
</body>
</html>
