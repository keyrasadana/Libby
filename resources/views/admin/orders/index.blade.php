@extends('layouts.app')

@section('title', 'Kelola Pesanan User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Kelola Pesanan User</h2>
        <p class="text-grey mb-0">Daftar seluruh transaksi buku dari pelanggan.</p>
    </div>
</div>

@if($orders->isEmpty())
<div class="alert alert-libby text-center py-5">
    <i class="bi bi-inbox fs-1 d-block mb-3 text-grey"></i>
    <h5 class="text-white-libby">Belum ada pesanan masuk</h5>
    <p class="text-grey mb-0">Saat user melakukan pembelian, datanya akan muncul di sini.</p>
</div>
@else
<div class="table-responsive">
    <table class="table-libby">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Pemesan</th>
                <th>Buku</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td>#{{ $o->id }}</td>
                <td>
                    <strong class="text-white-libby">{{ $o->user->name }}</strong><br>
                    <small class="text-grey">{{ $o->user->email }}</small>
                </td>
                <td>{{ $o->book->title }}</td>
                <td>{{ $o->quantity }}</td>
                <td>Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                <td>{{ $o->payment_method }}</td>
                <td>
                    @php
                    $badgeColor = match($o->status) {
                    'paid', 'completed' => 'bg-success',
                    'cancelled' => 'bg-danger',
                    default => 'bg-warning text-dark',
                    };
                    @endphp
                    <span class="badge {{ $badgeColor }}">{{ strtoupper($o->status) }}</span>
                </td>
                <td>
                    <a href="{{ route('admin.orders.show', $o) }}" class="btn btn-primary-libby btn-sm">
                        <i class="bi bi-eye"></i> Detail & Ubah Status
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endif
@endsection
