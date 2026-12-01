@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<style>
    /* Rating Container */
    .rating-container {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .rating-star {
        position: relative;
        display: inline-block;
        width: 38px;
        height: 42px;
        font-size: 2.5rem;
        line-height: 1;
        color: #495670;
    }

    /* Bintang abu-abu */
    .rating-star::before {
        content: '★';
        position: absolute;
        inset: 0;
    }

    /* Bintang kuning dengan pecahan */
    .rating-star::after {
        content: '★';
        position: absolute;
        top: 0;
        left: 0;
        width: var(--fill, 0%);
        height: 100%;
        overflow: hidden;
        color: #f59e0b;
        white-space: nowrap;
    }

    /* Area klik setengah bintang */
    .rating-star button {
        position: absolute;
        top: 0;
        height: 100%;
        width: 50%;
        padding: 0;
        border: none;
        background: transparent;
        cursor: pointer;
        z-index: 2;
    }

    .rating-star .half-left {
        left: 0;
    }

    .rating-star .half-right {
        right: 0;
    }

    .rating-input {
        width: 85px;
        text-align: center;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .rating-input::-webkit-inner-spin-button,
    .rating-input::-webkit-outer-spin-button {
        opacity: 1;
    }

    .rating-value {
        color: #f59e0b;
        font-weight: bold;
        font-size: 1rem;
    }

    .rating-container button:focus-visible {
        outline: 2px solid #f59e0b;
        outline-offset: 2px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-white-libby fw-bold">
            Pesanan Saya
        </h2>

        <p class="text-grey mb-0">
            Riwayat pembelian buku Anda.
        </p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success-libby">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger-libby">
    {{ session('error') }}
</div>
@endif

@if($orders->isEmpty())

<div class="alert alert-libby text-center py-5">

    <i class="bi bi-bag fs-1 d-block mb-3 text-grey"></i>

    <h5 class="text-white-libby">
        Belum ada pesanan
    </h5>

    <p class="text-grey mb-0">
        Anda belum pernah membeli buku.
        Yuk, cari buku favoritmu!
    </p>

    <a href="{{ route('home') }}"
        class="btn btn-primary-libby mt-3">
        Lihat Katalog Buku
    </a>

</div>

@else

<div class="d-flex flex-column gap-4">

    @foreach($orders as $o)

    <div class="bg-navy rounded-libby p-4"
        style="border: 1px solid rgba(136,146,176,0.2);">

        {{-- INFORMASI PESANAN --}}
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3"
            style="border-color: rgba(136,146,176,0.2) !important;">

            <div>
                <h5 class="text-white-libby mb-1">
                    Pesanan #{{ $o->id }}
                </h5>

                <p class="text-grey small mb-0">
                    {{ $o->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <div>

                @php
                $badgeColor = match($o->status) {
                'paid', 'completed' => 'bg-success',
                'cancelled' => 'bg-danger',
                default => 'bg-warning text-dark',
                };
                @endphp

                <span class="badge {{ $badgeColor }} p-2">
                    {{ strtoupper($o->status) }}
                </span>

            </div>

        </div>

        {{-- INFORMASI BUKU --}}
        <div class="row align-items-center">

            <div class="col-md-6">

                <div class="d-flex gap-3">

                    @if($o->book->image)

                    <img
                        src="{{ asset('storage/' . $o->book->image) }}"
                        class="rounded-libby"
                        style="width: 60px; height: 80px; object-fit: cover;">

                    @endif

                    <div>

                        <strong class="text-white-libby d-block">
                            {{ $o->book->title }}
                        </strong>

                        <span class="text-grey small">
                            Qty: {{ $o->quantity }}
                        </span>

                        <div class="text-blue fw-bold mt-1">
                            Rp {{ number_format($o->total_price, 0, ',', '.') }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-6 text-md-end mt-3 mt-md-0">

                <a href="{{ route('orders.show', $o) }}"
                    class="btn btn-outline-libby btn-sm px-3 py-2">
                    Lihat Detail
                </a>

            </div>

        </div>

        {{-- RATING DAN ULASAN --}}
        @if(in_array($o->status, ['paid', 'completed']))

        <div class="mt-4 pt-3"
            style="border-top: 1px dashed rgba(136,146,176,0.3);">

            @php
            $existingReview = \App\Models\Review::where(
            'user_id',
            auth()->id()
            )
            ->where('order_id', $o->id)
            ->first();
            @endphp

            @if($existingReview)

            {{-- RATING SUDAH DIKIRIM --}}
            <div class="alert alert-success-libby mb-0 d-flex align-items-center gap-3">

                <div>

                    <div class="rating-container">

                        @for($i = 1; $i <= 5; $i++)

                            @php
                            $fill=max(
                            0,
                            min(
                            1,
                            (float) $existingReview->rating - ($i - 1)
                            )
                            ) * 100;
                            @endphp

                            <span
                                class="rating-star"
                                style="--fill: {{ $fill }}%;"></span>

                            @endfor

                    </div>

                    <span class="rating-value">
                        {{ number_format($existingReview->rating, 1, ',', '') }}/5
                    </span>

                </div>

                <div>

                    <strong>Terima kasih!</strong>

                    Anda sudah memberikan rating.

                    @if($existingReview->ulasan)

                    <br>

                    <small class="text-grey">
                        "{{ $existingReview->ulasan }}"
                    </small>

                    @endif

                </div>

            </div>

            @else

            {{-- FORM RATING BARU --}}
            <h6 class="text-white-libby mb-3">

                <i class="bi bi-star me-1 text-warning"></i>

                Beri Rating & Ulasan

            </h6>

            <form
                action="{{ route('books.rate', $o->book_id) }}"
                method="POST"
                class="rating-form">

                @csrf

                <input
                    type="hidden"
                    name="order_id"
                    value="{{ $o->id }}">

                <div class="row g-3">

                    {{-- BINTANG DAN INPUT ANGKA --}}
                    <div class="col-md-5">

                        <label class="form-label text-grey small mb-2">
                            Pilih Bintang
                        </label>

                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            <div class="rating-container">

                                @for($i = 1; $i <= 5; $i++)

                                    <span class="rating-star">

                                    <button
                                        type="button"
                                        class="half-left"
                                        data-value="{{ $i - 0.5 }}"
                                        aria-label="Rating {{ $i - 0.5 }}"></button>

                                    <button
                                        type="button"
                                        class="half-right"
                                        data-value="{{ $i }}"
                                        aria-label="Rating {{ $i }}"></button>

                                    </span>

                                    @endfor

                            </div>

                            <input
                                type="number"
                                name="rating"
                                class="form-control-libby rating-input"
                                min="0.5"
                                max="5"
                                step="0.1"
                                placeholder="0.0"
                                required>

                        </div>

                        <small class="text-grey d-block mt-2">
                            Pilih bintang atau masukkan angka 0.5 - 5.0
                        </small>

                    </div>

                    {{-- ULASAN --}}
                    <div class="col-md-7">

                        <label class="form-label text-grey small">
                            Ulasan (Opsional)
                        </label>

                        <input
                            type="text"
                            name="ulasan"
                            class="form-control-libby"
                            placeholder="Ceritakan pengalamanmu..."
                            maxlength="1000">

                    </div>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary-libby btn-sm mt-4 px-4 py-2">
                    Kirim Rating
                </button>

            </form>

            @endif

        </div>

        @endif

    </div>

    @endforeach

</div>

<div class="mt-4 d-flex justify-content-center">

    {{ $orders->links() }}

</div>

@endif

{{-- JAVASCRIPT RATING --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.rating-form').forEach(function(form) {

            const input = form.querySelector('.rating-input');

            const stars = form.querySelectorAll('.rating-star');

            // Mengatur tampilan bintang berdasarkan angka
            function updateStars(value) {

                value = Math.max(0, Math.min(5, Number(value) || 0));

                stars.forEach(function(star, index) {

                    const fill = Math.max(
                        0,
                        Math.min(1, value - index)
                    ) * 100;

                    star.style.setProperty('--fill', fill + '%');

                });

            }

            // Klik bintang
            stars.forEach(function(star) {

                star.querySelectorAll('button').forEach(function(button) {

                    button.addEventListener('click', function() {

                        const value = Number(this.dataset.value);

                        input.value = value.toFixed(1);

                        updateStars(value);

                    });

                });

            });

            // Ketika angka diubah secara manual
            input.addEventListener('input', function() {

                updateStars(this.value);

            });

            // Tampilan awal
            updateStars(input.value);

        });

    });
</script>

@endsection
