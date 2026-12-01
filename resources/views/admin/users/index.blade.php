@extends('layouts.app')

@section('title', 'User Terdaftar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">User Terdaftar</h2>
        <p class="text-grey mb-0">Daftar pengguna terdaftar.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-libby">
        <i class="bi bi-arrow-left me-1"></i> Dashboard
    </a>
</div>

<div class="bg-navy rounded-libby p-3">
    <div class="table-responsive">
        <table class="table table-dark table-striped mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td><a href="{{ route('admin.users.show', $u) }}" class="text-white-libby">{{ $u->name }}</a></td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone ?? '-' }}</td>
                    <td>{{ $u->created_at?->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-grey">Belum ada user terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
