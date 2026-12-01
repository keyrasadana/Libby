@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h2 class="mb-4">Checkout</h2>

<div class="row g-4">
    <div class="col-md-7">
        <div class="bg-navy rounded-libby p-4">
            <h5 class="mb-3">Detail Buku</h5>
            <div class="d-flex gap-3">
                @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" class="rounded-libby"
                    style="width: 90px; height: 120px; object-fit: cover;">
                @endif
                <div>
                    <h6 class="text-white-libby mb-1">{{ $book->title }}</h6>
                    <p class="text-grey small mb-1">{{ $book->author }}</p>
                    <p class="text-blue fw-bold mb-0">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="bg-navy rounded-libby p-4">
            <h5 class="mb-3">Ringkasan</h5>
            <form action="{{ route('orders.store', $book) }}" method="POST">
                @csrf
                <label class="form-label">Jumlah</label>
                <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock }}"
                    class="form-control-libby mb-3" required>

                <label class="form-label">Metode Pembayaran</label>
                <select name="payment_method" class="form-select-libby mb-3" required>
                    <option value="">— Pilih Metode —</option>
                    <optgroup label="Transfer Bank">
                        <option value="BCA">BCA</option>
                        <option value="BNI">BNI</option>
                        <option value="BRI">BRI</option>
                        <option value="MANDIRI">Mandiri</option>
                        <option value="SeaBank">SeaBank</option>
                        <option value="CIMB">CIMB Niaga</option>
                        <option value="NeoBank">NeoBank</option>
                        <option value="AlloBank">AlloBank</option>
                        <option value="Danamon">Danamon</option>
                        <option value="OCBC">OCBC</option>
                    </optgroup>
                    <optgroup label="E-Wallet">
                        <option value="Gopay">Gopay</option>
                        <option value="OVO">OVO</option>
                        <option value="Dana">Dana</option>
                    </optgroup>
                    <option value="COD">Cash on Delivery (Bayar di Tempat)</option>
                </select>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-grey">Stok tersedia</span>
                    <strong>{{ $book->stock }}</strong>
                </div>

                <button class="btn btn-primary-libby w-100" type="submit">
                    <i class="bi bi-bag-check me-1"></i> Buat Pesanan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
