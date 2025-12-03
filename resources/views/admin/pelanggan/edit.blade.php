@extends('layouts.admin.app')

@section('content')
<main class="content">
    <div class="container-fluid">

    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Pelanggan</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4">Edit Pelanggan</h1>
                <p class="mb-0">Form untuk mengedit data pelanggan.</p>
            </div>
            <div>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">

                    {{-- FORM UTAMA --}}
                    <form action="{{ route('pelanggan.update', $dataPelanggan->pelanggan_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input name="first_name" type="text" id="first_name" class="form-control"
                                        value="{{ old('first_name', $dataPelanggan->first_name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input name="last_name" type="text" id="last_name" class="form-control"
                                        value="{{ old('last_name', $dataPelanggan->last_name) }}" required>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="birthday" class="form-label">Birthday</label>
                                    <input name="birthday" type="date" id="birthday" class="form-control"
                                        value="{{ old('birthday', optional($dataPelanggan->birthday)->format('Y-m-d')) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select name="gender" id="gender" class="form-select">
                                        <option value="Male" {{ $dataPelanggan->gender=='Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $dataPelanggan->gender=='Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input name="email" type="email" id="email" class="form-control"
                                        value="{{ old('email', $dataPelanggan->email) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input name="phone" type="text" id="phone" class="form-control"
                                        value="{{ old('phone', $dataPelanggan->phone) }}">
                                </div>

                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                                </div>
                            </div>
                        </div>
                    </form>

                    {{-- FORM UPLOAD FILE --}}
                    <hr class="my-4">
                    <h5>Upload File Pendukung</h5>

                    <form action="{{ route('pelanggan.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="ref_table" value="pelanggan">
                        <input type="hidden" name="ref_id" value="{{ $dataPelanggan->pelanggan_id }}">

                        <div class="mb-3">
                            <label>File (bisa beberapa)</label>
                            <input type="file" name="filename[]" multiple class="form-control">
                        </div>

                        <button class="btn btn-success">Upload</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

</main>
@endsection
