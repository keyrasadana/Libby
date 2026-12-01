@extends('layouts.app')

@section('title', 'Kelola Pesanan #' . $order->id)

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2 class="mb-0">Kelola Pesanan #{{ $order->id }}</h2>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-libby">Kembali ke Daftar</a>
</div>

<div class="bg-navy rounded-libby p-4 mb-4">
    @if($order->book->image)
    <div class="text-center mb-3">
        <img src="{{ asset('storage/' . $order->book->image) }}" class="rounded-libby" style="max-width:180px;" alt="">
    </div>
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <p class="text-grey mb-1">Pemesan (User)</p>
            <strong>{{ $order->user->name }}</strong><br>
            <small class="text-grey">{{ $order->user->email }}</small>
        </div>
        <div class="col-md-6">
            <p class="text-grey mb-1">Buku</p>
            <strong>{{ $order->book->title }}</strong>
        </div>
        <div class="col-md-3">
            <p class="text-grey mb-1">Qty</p>
            <strong>{{ $order->quantity }}</strong>
        </div>
        <div class="col-md-3">
            <p class="text-grey mb-1">Total</p>
            <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
        </div>
        <div class="col-md-3">
            <p class="text-grey mb-1">Metode</p>
            <strong>{{ $order->payment_method }}</strong>
        </div>
        <div class="col-md-3">
            <p class="text-grey mb-1">Status Saat Ini</p>
            <span class="badge-genre">{{ strtoupper($order->status) }}</span>
        </div>
    </div>
</div>

<!-- FORM UBAH STATUS (HANYA MUNCUL DI HALAMAN ADMIN) -->
<div class="bg-navy rounded-libby p-4 text-center">
    <h5>Ubah Status Pesanan</h5>
    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
        @csrf @method('PATCH')
        <select name="status" class="form-select-libby w-auto">
            <option value="pending" @selected($order->status === 'pending')>Pending (Menunggu)</option>
            <option value="paid" @selected($order->status === 'paid')>Paid (Sudah Dibayar)</option>
            <option value="completed" @selected($order->status === 'completed')>Completed (Selesai/Dikirim)</option>
            <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled (Batal)</option>
        </select>
        <button type="submit" class="btn btn-primary-libby" onclick="return confirm('Ubah status pesanan ini?')">
            <i class="bi bi-check-lg me-1"></i> Simpan Status
        </button>
    </form>
</div>
@endsection
