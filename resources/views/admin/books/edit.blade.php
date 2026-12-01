@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<h2 class="mb-4">Edit Buku</h2>

<form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('admin.books._form', ['book' => $book])

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary-libby" type="submit">
            <i class="bi bi-check-lg me-1"></i> Update
        </button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-libby">Batal</a>
    </div>
</form>
@endsection
