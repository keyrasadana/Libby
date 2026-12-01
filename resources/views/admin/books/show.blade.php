@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Detail Buku</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-primary-libby">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-libby">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        @if($book->image)
        <img src="{{ asset('storage/' . $book->image) }}" class="img-fluid rounded-libby" alt="">
        @else
        <div class="bg-navy rounded-libby d-flex align-items-center justify-content-center"
            style="aspect-ratio: 2/3; font-size: 3rem; color: var(--grey);">
            <i class="bi bi-book"></i>
        </div>
        @endif
    </div>
    <div class="col-md-9">
        <span class="badge-genre mb-2">{{ $book->genre }}</span>
        <h1 class="mb-2">{{ $book->title }}</h1>
        <p class="text-grey">oleh {{ $book->author }}</p>

        <table class="table-libby mt-3">
            <tr>
                <th width="200">Harga</th>
                <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>{{ $book->stock }}</td>
            </tr>
            <tr>
                <th>Tanggal Terbit</th>
                <td>{{ $book->published_at ?? '-' }}</td>
            </tr>
            <tr>
                <th>ISBN</th>
                <td>{{ $book->isbn ?? '-' }}</td>
            </tr>
            <tr>
                <th>Penerbit</th>
                <td>{{ $book->publisher ?? '-' }}</td>
            </tr>
        </table>

        <h5 class="mt-4">Sinopsis</h5>
        <p style="color: var(--grey-light); white-space: pre-line;">{{ $book->description }}</p>
    </div>
</div>
@endsection
