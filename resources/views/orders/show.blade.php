@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0 text-white-libby fw-bold">Detail Pesanan #{{ $order->id }}</h2>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-libby">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="bg-navy rounded-libby p-4 mb-4" style="border: 1px solid rgba(136,146,176,0.2);">
    <div class="row g-3">
        <div class="col-md-6">
            @if($order->book->image)
            <img src="{{ asset('storage/' . $order->book->image) }}" class="rounded-libby mb-2" style="max-width:120px;" alt="">
            @endif
            <p class="text-grey mb-1">Buku</p>
            <strong class="text-white-libby fs-5">{{ $order->book->title }}</strong>

            <!-- BINTANG MUNCUL KALAU STATUS VALID -->
            @if(in_array($order->status, ['paid', 'completed', 'cancelled']))
            @php
            $avgRating = $order->book->averageRating();
            $totalReviews = $order->book->reviews()->count();

            $fullStars = floor($avgRating);
            $halfStar = fmod($avgRating, 1) != 0; // Rumus sakti: ngecek ada koma atau nggak
            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
            @endphp

            <div class="d-flex align-items-center gap-2 mt-2 mb-3">
                <span class="fs-5 fw-bold text-white">{{ number_format($avgRating, 1, ',', '.') }}</span>
                <div class="text-warning fs-5">
                    @for($i = 0; $i < $fullStars; $i++)
                        <i class="bi bi-star-fill"></i>
                        @endfor
                        @if($halfStar)
                        <i class="bi bi-star-half"></i>
                        @endif
                        @for($i = 0; $i < $emptyStars; $i++)
                            <i class="bi bi-star"></i>
                            @endfor
                </div>
                <span class="text-grey small ms-1">({{ $totalReviews }} ulasan)</span>
            </div>
            @endif

        </div>
        <div class="col-md-2">
            <p class="text-grey mb-1">Qty</p>
            <strong class="text-white-libby fs-5">{{ $order->quantity }}</strong>
        </div>
        <div class="col-md-4">
            <p class="text-grey mb-1">Total</p>
            <strong class="text-blue fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
        </div>

        <div class="col-md-6 mt-4">
            <p class="text-grey mb-1">Metode Pembayaran</p>
            <strong class="text-white-libby">{{ $order->payment_method ?? '-' }}</strong>
        </div>
        <div class="col-md-6 mt-4">
            <p class="text-grey mb-1">Status Pesanan</p>
            @php
            $badgeColor = match($order->status) {
            'paid', 'completed' => 'bg-success',
            'cancelled' => 'bg-danger',
            default => 'bg-warning text-dark',
            };
            @endphp
            <span class="badge {{ $badgeColor }} p-2">{{ strtoupper($order->status) }}</span>
        </div>
    </div>
</div>

@if($order->status === 'pending')
<div class="alert alert-libby">
    <i class="bi bi-info-circle me-1"></i>
    Pesanan sedang menunggu konfirmasi dari Admin.
</div>
@elseif(in_array($order->status, ['paid', 'completed']))
<div class="alert alert-success-libby">
    <i class="bi bi-check-circle me-1"></i>
    Pembayaran telah dikonfirmasi. Terima kasih!
</div>
@elseif($order->status === 'cancelled')
<div class="alert alert-danger-libby">
    <i class="bi bi-x-circle me-1"></i>
    Pesanan ini telah dibatalkan.
</div>
@endif
@endsection
