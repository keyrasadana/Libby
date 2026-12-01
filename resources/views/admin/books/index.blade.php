@extends('layouts.app')

@section('title', 'Kelola Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Kelola Buku</h2>
        <p class="text-grey mb-0">Total {{ $books->total() }} buku terdaftar.</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary-libby">
        <i class="bi bi-plus-lg me-1"></i> Tambah Buku
    </a>
</div>

<div class="table-responsive">
    <table class="table-libby">
        <thead>
            <tr>
                <th width="60">Cover</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr>
                <td>
                    @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" class="thumb" alt="">
                    @else
                    <div class="thumb d-flex align-items-center justify-content-center">
                        <i class="bi bi-book text-grey"></i>
                    </div>
                    @endif
                </td>
                <td>
                    <strong class="text-white-libby">{{ $book->title }}</strong>
                    <div class="text-grey small">{{ $book->isbn ?? 'Tanpa ISBN' }}</div>
                </td>
                <td>{{ $book->author }}</td>
                <td><span class="badge-genre">{{ $book->genre }}</span></td>
                <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                <td>{{ $book->stock }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('admin.books.show', $book) }}" class="btn btn-outline-libby btn-sm">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline-libby btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                        class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger-libby btn-sm" type="submit">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-grey py-4">
                    Belum ada buku. Klik "Tambah Buku" untuk memulai.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $books->links() }}
</div>
@endsection
