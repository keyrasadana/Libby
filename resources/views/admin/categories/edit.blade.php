@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 text-white-libby fw-bold">Edit Kategori</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-libby" style="border-radius: 8px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="bg-navy rounded-libby p-4 p-md-5 mx-auto" style="max-width: 600px; border: 1px solid rgba(136,146,176,0.2);">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label text-grey fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control-libby form-control-lg" value="{{ old('name', $category->name) }}" required>
                @error('name')
                <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary-libby py-2" style="border-radius: 8px;">
                    <i class="bi bi-pencil-square me-1"></i> Update Kategori
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
