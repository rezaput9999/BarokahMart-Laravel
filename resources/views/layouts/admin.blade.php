
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Barokah Mart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-gray-800">
<div class="flex min-h-screen">

    <aside class="w-56 shrink-0 bg-gray-900 text-white p-5 space-y-4 text-sm font-semibold">
        <div class="text-lg font-extrabold">Barokah Admin</div>

        <a class="block hover:text-green-400" href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>

        <a class="block hover:text-green-400" href="{{ route('admin.products.index') }}">
            Stok &amp; Produk
        </a>

        <a class="block hover:text-green-400" href="{{ route('admin.categories.index') }}">
            Kategori
        </a>

        <a class="block hover:text-green-400" href="{{ route('admin.orders.index') }}">
            Pesanan
        </a>

        <a class="block hover:text-green-400" href="{{ route('admin.expenses.index') }}">
            Biaya Operasional
        </a>

        <div class="border-t border-gray-700 pt-4"></div>

        <a class="block text-amber-300 hover:text-amber-200" href="{{ route('home') }}">
            Lihat toko
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="hover:text-red-400">Keluar</button>
        </form>
    </aside>

    <main class="flex-1 p-8 min-w-0">

        @if (session('success'))
            <div class="bg-green-100 text-green-900 rounded-lg px-4 py-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-900 rounded-lg px-4 py-3 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')

    </main>
</div>

@yield('scripts')

</body>
</html>
