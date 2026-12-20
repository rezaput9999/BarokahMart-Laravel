@extends('layouts.shop')
@section('title', 'Masuk - Barokah Mart')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
<div class="grid md:grid-cols-2 rounded-2xl overflow-hidden border bg-white">
    <div class="bg-green-700 text-white p-10 hidden md:flex flex-col justify-center gap-4">
        <div class="text-3xl font-extrabold">Selamat datang kembali</div>
        <p>Masuk untuk melanjutkan belanja kebutuhan pokok Anda.</p>
        <ul class="space-y-2 font-semibold"><li>&#10003; Belanja sembako tanpa antre</li><li>&#10003; Pantau status pesanan</li><li>&#10003; Pembayaran bank atau e-wallet</li></ul>
    </div>
    <form method="POST" action="{{ route('login') }}" class="p-8 md:p-10 space-y-5">@csrf
        <h1 class="text-3xl font-extrabold">Masuk</h1>
        @if (session('status'))<div class="bg-green-100 text-green-900 rounded-lg px-4 py-3 text-sm">{{ session('status') }}</div>@endif
        <div>
            <label for="email" class="font-semibold block mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-lg border-gray-300 focus:border-green-700 focus:ring-green-700">
            @error('email')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="font-semibold block mb-1">Password</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-lg border-gray-300 pr-20 focus:border-green-700 focus:ring-green-700">
                <button type="button" onclick="const i=document.getElementById('password');i.type=i.type==='password'?'text':'password';this.textContent=i.type==='password'?'Lihat':'Sembunyi'" class="absolute right-3 top-2.5 text-sm font-semibold text-green-700">Lihat</button>
            </div>
            @error('password')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="rounded border-gray-300 text-green-700"> Ingat saya</label>
            @if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="font-semibold text-green-700">Lupa password?</a>@endif
        </div>
        <button class="w-full bg-green-700 text-white font-semibold rounded-lg py-3">Masuk</button>
        <p class="text-sm text-center">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-green-700">Daftar</a></p>
        <p class="text-sm text-center"><a href="{{ route('home') }}" class="text-gray-600">Lanjutkan sebagai tamu</a></p>
    </form>
</div>
</div>
@endsection
