@extends('layouts.app')

@section('title', $book->title)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb" style="--bs-breadcrumb-divider-color: var(--grey);">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-grey">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home', ['genre' => $book->genre]) }}" class="text-grey">{{ $book->genre }}</a></li>
        <li class="breadcrumb-item active" style="color: var(--grey-light);">{{ $book->title }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-md-4">
        @if($book->image)
        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="img-fluid rounded-libby shadow-libby" style="width: 100%; aspect-ratio: 2/3; object-fit: cover;">
        @else
        <div class="bg-navy rounded-libby shadow-libby d-flex align-items-center justify-content-center" style="width: 100%; aspect-ratio: 2/3; color: var(--grey); font-size: 4rem;"><i class="bi bi-book"></i></div>
        @endif
    </div>

    <div class="col-md-8">
        <span class="badge-genre mb-3">{{ $book->genre }}</span>
        <h1 class="mb-2">{{ $book->title }}</h1>

        <!-- ========================================== -->
        <!-- LOGIKA BINTANG (FIX TOTAL) -->
        <!-- ========================================== -->
        @php
        $avgRating = $book->averageRating();
        $totalReviews = $book->reviews()->count();

        // 1. Bintang Penuh (Angka bulatnya)
        $fullStars = floor($avgRating);

        // 2. Bintang Setengah (Cek apakah ada angka di belakang koma)
        // fmod($avgRating, 1) akan menghasilkan 0 kalau bulat (misal 4.0), dan 0.7 kalau desimal (4.7).
        $halfStar = fmod($avgRating, 1) != 0;

        // 3. Bintang Kosong (Sisanya)
        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
        @endphp

        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="fs-4 fw-bold text-white">{{ number_format($avgRating, 1, ',', '.') }}</span>

            <div class="text-warning fs-5">
                {{-- Render Bintang Penuh --}}
                @for($i = 0; $i < $fullStars; $i++)
                    <i class="bi bi-star-fill"></i>
                    @endfor

                    {{-- Render Bintang Setengah (Kalau ada koma) --}}
                    @if($halfStar)
                    <i class="bi bi-star-half"></i>
                    @endif

                    {{-- Render Bintang Kosong --}}
                    @for($i = 0; $i < $emptyStars; $i++)
                        <i class="bi bi-star"></i>
                        @endfor
            </div>

            <span class="text-grey small ms-1">({{ $totalReviews }} ulasan)</span>
        </div>
        <!-- ========================================== -->

        <p class="text-grey mb-4">
            <i class="bi bi-person me-1"></i> {{ $book->author }}
            @if($book->published_at) &nbsp;·&nbsp; <i class="bi bi-calendar me-1"></i> {{ $book->published_at }} @endif
        </p>

        <div class="mb-4">
            <span class="text-blue" style="font-size: 2rem; font-weight: 800;">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
        </div>

        <div class="mb-4">
            <span class="text-grey">Stok:</span>
            <strong class="{{ $book->stock > 0 ? 'text-white-libby' : 'text-danger' }}">{{ $book->stock > 0 ? $book->stock . ' tersedia' : 'Habis' }}</strong>
        </div>

        <div class="d-flex gap-2 mb-4">
            @auth
            @if($book->stock > 0 && !auth()->user()->is_admin)
            <form method="POST" action="{{ route('cart.store', $book) }}" class="d-flex gap-2">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock }}" class="form-control-libby" style="width:80px;">
                <button class="btn btn-primary-libby px-4" type="submit"><i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang</button>
            </form>
            @endif
            @else
            <a href="{{ route('login') }}" class="btn btn-primary-libby px-4"><i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Membeli</a>
            @endauth
            <a href="{{ route('home') }}" class="btn btn-outline-libby"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>

        <div class="bg-navy rounded-libby p-4 mb-4">
            <h5 class="mb-3"><i class="bi bi-info-circle me-2"></i>Detail Buku</h5>
            <table class="table table-borderless mb-0" style="color: var(--grey-light);">
                <tr>
                    <td width="35%" class="text-grey">Penulis</td>
                    <td>{{ $book->author }}</td>
                </tr>
                <tr>
                    <td class="text-grey">Penerbit</td>
                    <td>{{ $book->publisher ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-grey">Tanggal Terbit</td>
                    <td>{{ $book->published_at ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-grey">ISBN</td>
                    <td>{{ $book->isbn ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-grey">Kategori</td>
                    <td>{{ $book->genre }}</td>
                </tr>
                <tr>
                    <td class="text-grey">Stok</td>
                    <td>{{ $book->stock }}</td>
                </tr>
            </table>
        </div>

        <div class="bg-navy rounded-libby p-4 mb-4">
            <h5 class="mb-3"><i class="bi bi-book me-2"></i>Sinopsis</h5>
            <p class="mb-0" style="color: var(--grey-light); white-space: pre-line;">{{ $book->description }}</p>
        </div>

        <div class="bg-navy rounded-libby p-4">
            <h5 class="mb-3"><i class="bi bi-chat-left-text me-2"></i>Ulasan Pembeli ({{ $totalReviews }})</h5>
            @forelse($book->reviews as $review)
            <div class="border-bottom pb-3 mb-3" style="border-color: rgba(136,146,176,.2) !important;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="text-white-libby">{{ $review->user->name ?? 'User' }}</strong>
                    <div class="text-warning small">
                        @for($i=1; $i<=5; $i++)
                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                            @endfor
                    </div>
                </div>
                @if($review->ulasan) <p class="mb-0 text-grey small">"{{ $review->ulasan }}"</p>
                @else <p class="mb-0 text-grey small fst-italic">Hanya memberi rating.</p> @endif
            </div>
            @empty
            <p class="text-grey small mb-0">Belum ada ulasan untuk buku ini.</p>
            @endforelse
        </div>
    </div>
</div>

@if($related->isNotEmpty())
<hr class="my-5" style="border-color: rgba(136,146,176,.2);">
<h3 class="mb-4">Buku Serupa</h3>
<div class="row g-4">
    @foreach($related as $rel)
    <div class="col-6 col-md-3">
        <a href="{{ route('books.show', $rel) }}" class="text-decoration-none">
            <div class="card-book">
                @if($rel->image) <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->title }}" class="book-cover">
                @else <div class="book-cover-placeholder"><i class="bi bi-book"></i></div> @endif
                <div class="card-body">
                    <div class="book-title">{{ $rel->title }}</div>
                    <div class="book-author">{{ $rel->author }}</div>
                    <div class="book-price">Rp {{ number_format($rel->price, 0, ',', '.') }}</div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endif
@endsection
