@extends('layouts.admin.app')
@section('title', 'Tambah Product')

@section('content')
<h1 class="h4 mb-3">Tambah Product</h1>
<a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">Kembali</a>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
</div>
@endif

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
    <div class="mb-3"><label>Price</label><input type="number" name="price" class="form-control" value="{{ old('price') }}" required></div>
    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
