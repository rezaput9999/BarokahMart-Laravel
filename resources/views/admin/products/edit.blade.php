@extends('layouts.admin')
@section('title', 'Edit produk')
@section('content')
<h1 class="text-2xl font-extrabold mb-6">Edit produk</h1>
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin._form')</form>
@endsection
