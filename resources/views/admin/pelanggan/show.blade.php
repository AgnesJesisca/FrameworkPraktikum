@extends('layouts.admin.app')
@section('title', 'Detail Pelanggan')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
        <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
            <li class="breadcrumb-item">
                <a href="{{ route('pelanggan.index') }}">
                    <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
            <li class="breadcrumb-item active">Detail Pelanggan</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div>
            <h1 class="h4">Detail Pelanggan</h1>
            <p class="mb-0">Informasi lengkap data pelanggan.</p>
        </div>
        <div>
            <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary ms-2">Kembali</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">

                <h5 class="fw-bold mb-3">Data Pelanggan</h5>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <p><strong>First Name:</strong> {{ $pelanggan->first_name }}</p>
                        <p><strong>Last Name:</strong> {{ $pelanggan->last_name }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Gender:</strong> {{ $pelanggan->gender }}</p>
                        <p><strong>Birthday:</strong> {{ $pelanggan->birthday }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Email:</strong> {{ $pelanggan->email }}</p>
                        <p><strong>Phone:</strong> {{ $pelanggan->phone }}</p>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold mb-3">Uploaded Files</h5>

                @if ($files->count() > 0)
                    <div class="list-group">

                        @foreach ($files as $file)
                            <a href="{{ asset('uploads/pelanggan/' . $file->filename) }}"
                               target="_blank"
                               class="list-group-item list-group-item-action d-flex align-items-center">

                                <i class="fas fa-file-alt me-2"></i>
                                {{ $file->filename }}

                                <span class="ms-auto text-muted" style="font-size: 12px;">
                                    {{ $file->created_at->format('d M Y') }}
                                </span>
                            </a>
                        @endforeach

                    </div>
                @else
                    <p class="text-muted">Belum ada file yang diupload.</p>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
