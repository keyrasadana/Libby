@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<h2 class="mb-4">Tambah Buku Baru</h2>

<form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('admin.books._form', ['book' => null])

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary-libby" type="submit">
            <i class="bi bi-check-lg me-1"></i> Simpan
        </button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-libby">Batal</a>
    </div>
</form>
@endsection
