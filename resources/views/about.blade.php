@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-3">
    <a href="{{ url()->previous() }}" class="btn btn-outline-libby btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
<div class="container py-5">
    <div class="bg-navy rounded-libby p-5 text-center">
        <h1 class="mb-3">Tentang Libby</h1>
        <p class="text-grey mb-4">
            Libby adalah toko buku online yang menyediakan berbagai koleksi buku
            dari berbagai genre. Kami berkomitmen untuk memberikan pengalaman
            membaca terbaik dengan harga terjangkau dan layanan yang ramah.
        </p>
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <i class="bi bi-book fs-1 text-blue"></i>
                <h5 class="mt-2">Koleksi Lengkap</h5>
                <p class="text-grey">Ribuan judul buku dari berbagai kategori.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-truck fs-1 text-blue"></i>
                <h5 class="mt-2">Pengiriman Cepat</h5>
                <p class="text-grey">Buku sampai ke tangan Anda dengan cepat.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-shield-check fs-1 text-blue"></i>
                <h5 class="mt-2">Aman &amp; Terpercaya</h5>
                <p class="text-grey">Transaksi aman dan data Anda terlindungi.</p>
            </div>
        </div>
    </div>
</div>
@endsection