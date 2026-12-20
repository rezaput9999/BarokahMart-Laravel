@extends('layouts.shop')
@section('title', 'Daftar - Barokah Mart')
@section('content')
@php($in = 'w-full rounded-lg border-gray-300 focus:border-green-700 focus:ring-green-700')
<div class="max-w-5xl mx-auto px-4 py-10">
<div class="grid md:grid-cols-2 rounded-2xl overflow-hidden border bg-white">
    <div class="bg-green-700 text-white p-10 hidden md:flex flex-col justify-center gap-4">
        <div class="text-3xl font-extrabold">Buat akun Barokah Mart</div>
        <p>Daftar sekali, belanja sembako kapan saja.</p>
        <ul class="space-y-2 font-semibold"><li>&#10003; Alamat tersimpan untuk checkout cepat</li><li>&#10003; Riwayat pesanan tercatat</li></ul>
    </div>
    <form method="POST" action="{{ route('register') }}" class="p-8 md:p-10 space-y-4">@csrf
        <h1 class="text-3xl font-extrabold">Daftar</h1>
        <div><label for="name" class="font-semibold block mb-1">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="{{ $in }}">
            @error('name')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror</div>
        <div><label for="email" class="font-semibold block mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="{{ $in }}">
            @error('email')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror</div>
        <div><label for="phone" class="font-semibold block mb-1">Nomor telepon</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" class="{{ $in }}">
            @error('phone')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror</div>
        <div><label for="address" class="font-semibold block mb-1">Alamat</label>
            <textarea id="address" name="address" rows="2" required autocomplete="street-address" class="{{ $in }}">{{ old('address') }}</textarea>
            @error('address')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror</div>
        <div><label for="password" class="font-semibold block mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="{{ $in }}">
            @error('password')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror</div>
        <div><label for="password_confirmation" class="font-semibold block mb-1">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="{{ $in }}"></div>
        <button class="w-full bg-green-700 text-white font-semibold rounded-lg py-3">Daftar</button>
        <p class="text-sm text-center">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-green-700">Masuk</a></p>
    </form>
</div>
</div>
@endsection
