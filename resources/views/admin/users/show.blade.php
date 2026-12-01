@extends('layouts.app')

@section('title', 'Riwayat Pesanan: ' . $user->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Riwayat Pesanan: {{ $user->name }}</h2>
        <p class="text-grey mb-0">{{ $user->email }}</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-libby">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="bg-navy rounded-libby p-3">
    <div class="table-responsive">
        <table class="table table-dark table-striped mb-0">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                <tr>
                    <td>{{ $o->book->title ?? '-' }}</td>
                    <td>{{ $o->quantity }}</td>
                    <td>Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                    <td>{{ $o->status }}</td>
                    <td>{{ $o->created_at?->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-grey">Belum ada pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
