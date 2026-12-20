<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barokah Mart')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-gray-800 min-h-screen flex flex-col">
@if (request()->routeIs('login', 'register'))
{{-- Halaman Masuk / Daftar: tanpa navbar toko --}}
<header class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-extrabold text-green-700">Barokah Mart</a>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-gray-600 hover:text-green-700">&larr; Kembali ke beranda</a>
    </div>
</header>
@else
<header class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
        <a href="{{ route('home') }}" class="text-xl font-extrabold text-green-700">Barokah Mart</a>
        <form action="{{ route('products.index') }}" class="flex-1 min-w-[200px]">
            <input name="q" value="{{ request('q') }}" placeholder="Cari beras, minyak goreng, telur..."
                   class="w-full rounded-lg border-gray-300 focus:border-green-700 focus:ring-green-700">
        </form>
        @auth
            <a href="{{ route('cart.index') }}" class="font-semibold text-green-700 border border-green-700 rounded-lg px-4 py-2">
                Keranjang ({{ \App\Models\CartItem::where('user_id', auth()->id())->count() }})
            </a>
            <a href="{{ route('orders.index') }}" class="text-sm font-semibold">Pesanan</a>
            <a href="{{ route('profile.edit') }}" class="text-sm font-semibold">Profil</a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-amber-700">Admin</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="text-sm font-semibold text-gray-600">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="bg-green-700 text-white font-semibold rounded-lg px-4 py-2">Masuk</a>
            <a href="{{ route('register') }}" class="text-sm font-semibold">Daftar</a>
        @endauth
    </div>
    <nav class="max-w-6xl mx-auto px-4 pb-3 flex flex-wrap justify-center gap-6 text-sm font-semibold">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('products.index') }}">Semua Produk</a>
        <a href="{{ route('orders.index') }}">Riwayat Pesanan</a>
        <a href="{{ route('home') }}#tentang">Tentang Kami</a>
    </nav>
</header>
@endif
<div class="max-w-6xl mx-auto px-4 mt-4">
    @if (session('success'))<div class="bg-green-100 text-green-900 rounded-lg px-4 py-3 mb-2">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="bg-red-100 text-red-900 rounded-lg px-4 py-3 mb-2">{{ session('error') }}</div>@endif
    @if ($errors->any() && !request()->routeIs('login', 'register'))<div class="bg-red-100 text-red-900 rounded-lg px-4 py-3 mb-2">{{ $errors->first() }}</div>@endif
</div>
<main class="flex-1">
    @yield('content')
</main>
<footer class="bg-gray-900 text-white mt-12">
    <div class="max-w-6xl mx-auto px-4 py-6 flex flex-wrap justify-between gap-3 text-sm">
        <b>Barokah Mart</b><span>Pelayanan cepat &middot; Stok terjaga &middot; Belanja tanpa datang ke toko</span>
    </div>
</footer>
</body>
</html>