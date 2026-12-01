@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

@guest
<div class="position-relative rounded-libby overflow-hidden mb-5" style="background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%); border: 1px solid rgba(136,146,176,0.2); box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
    <div class="row align-items-center p-4 p-md-5 position-relative z-1">
        <div class="col-lg-7 text-center text-lg-start">
            <h1 class="display-4 fw-bolder mb-3 text-white" style="line-height: 1.2;">
                Start Your Reading <br> <span style="color: #60a5fa;">Journey</span> With Libby
            </h1>
            <p class="lead mb-4" style="color: #a8b2d1; font-size: 1.1rem;">
                Temukan ribuan koleksi buku dari berbagai kategori.
            </p>
            <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                <a href="#katalog" class="btn btn-primary-libby px-4 py-2" style="font-size: 1rem; border-radius: 50px;">
                    <i class="bi bi-search me-2"></i> Mulai Cari Buku
                </a>
            </div>
        </div>

        <!-- ICON BUKU TERBUKA -->
        <div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-center">
            <i class="bi bi-book-half" style="font-size: 11rem; color: #60a5fa; opacity: 0.9; filter: drop-shadow(0 8px 20px rgba(0,0,0,0.3));"></i>
        </div>
    </div>
</div>
@endguest

<div id="katalog" class="mt-4 mt-md-0">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="mb-1 text-white-libby fw-bold">Katalog Buku</h2>
            <p class="text-grey mb-0">Pilih buku favoritmu dari koleksi kami.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('home') }}" class="mb-4">
        <div class="row g-2">
            <div class="col-md-9">
                <div class="d-flex bg-navy rounded-libby p-1" style="border: 1px solid rgba(136,146,176,.3);">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control-libby border-0 bg-transparent text-white shadow-none" placeholder="Cari judul, penulis, atau ISBN...">
                    <button class="btn btn-primary-libby px-4" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="col-md-3">
                <select name="genre" class="form-select-libby h-100" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->name }}" @selected(request('genre')===$cat->name)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <div class="filter-chips mb-4">
        <a href="{{ route('home') }}" class="chip {{ !request('genre') ? 'active' : '' }}">Semua</a>
        @foreach($categories as $cat)
        <a href="{{ route('home', ['genre' => $cat->name]) }}" class="chip {{ request('genre') === $cat->name ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    @if($books->isEmpty())
    <div class="alert alert-libby text-center py-5">
        <i class="bi bi-inbox fs-1 d-block mb-2 text-grey"></i>
        <h5 class="text-white-libby">Buku tidak ditemukan</h5>
        <p class="text-grey mb-0">Coba gunakan kata kunci lain atau ubah filter pencarianmu.</p>
    </div>
    @else
    <div class="row g-4">
        @foreach($books as $book)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('books.show', $book) }}" class="text-decoration-none">
                <div class="card-book h-100">
                    @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="book-cover">
                    @else
                    <div class="book-cover-placeholder"><i class="bi bi-book"></i></div>
                    @endif
                    <div class="card-body">
                        <span class="badge-genre mb-2">{{ $book->genre }}</span>
                        <div class="book-title">{{ $book->title }}</div>
                        <div class="book-author">{{ $book->author }}</div>

                        @php
                        $avg = $book->averageRating();
                        $full = floor($avg);
                        $half = fmod($avg, 1) != 0;
                        $empty = 5 - $full - ($half ? 1 : 0);
                        @endphp
                        <div class="d-flex align-items-center gap-1 mb-2">
                            <span class="text-white fw-bold" style="font-size: 0.9rem;">{{ number_format($avg, 1, ',', '.') }}</span>
                            <span class="text-warning" style="font-size: 0.8rem;">
                                @for($i=0; $i<$full; $i++) <i class="bi bi-star-fill"></i> @endfor
                                    @if($half) <i class="bi bi-star-half"></i> @endif
                                    @for($i=0; $i<$empty; $i++) <i class="bi bi-star"></i> @endfor
                            </span>
                        </div>

                        <div class="book-price mt-auto">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    <div class="mt-5 d-flex justify-content-center">{{ $books->links() }}</div>
    @endif
</div>
@endsection
