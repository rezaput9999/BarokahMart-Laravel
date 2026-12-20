@extends('layouts.admin')
@section('title', 'Tambah produk')
@section('content')
<h1 class="text-2xl font-extrabold mb-6">Tambah produk</h1>
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">@csrf @include('admin._form')</form>
@endsection
