@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="container mt-4">

    <!-- Header Halaman -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="color: white; font-weight: bold; margin-bottom: 0.2rem;">Kelola Kategori</h2>
            <p style="color: #8892b0; margin: 0;">Atur daftar kategori buku yang tersedia di Libby.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" style="background: #1e3a8a; color: white; padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; font-weight: 600; border: 1px solid #2563eb; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>

    <!-- Tabel Kategori -->
    <div style="background: #112240; border-radius: 12px; border: 1px solid rgba(136,146,176,0.2); padding: 1rem; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid rgba(136,146,176,0.3);">
                    <th style="padding: 1rem; color: #8892b0; width: 80px; text-align: center;">No</th>
                    <th style="padding: 1rem; color: #8892b0;">Nama Kategori</th>
                    <th style="padding: 1rem; color: #8892b0; width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $cat)
                <tr style="border-bottom: 1px solid rgba(136,146,176,0.1);">
                    <td style="padding: 1rem; color: white; text-align: center; vertical-align: middle;">
                        {{ $categories->firstItem() + $index }}
                    </td>
                    <td style="padding: 1rem; color: white; font-weight: 600; vertical-align: middle;">
                        {{ $cat->name }}
                    </td>
                    <td style="padding: 1rem; text-align: center; vertical-align: middle;">

                        <!-- Flexbox untuk tombol sejajar -->
                        <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.categories.edit', $cat) }}" style="background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid #38bdf8; padding: 0.4rem 0.8rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <!-- Tombol Hapus (dibungkus form) -->
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>

                        </div>
                        <!-- Akhir Flexbox -->

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="padding: 3rem; text-align: center; color: #8892b0;">
                        <i class="bi bi-tags" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                        Belum ada kategori yang ditambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION MANUAL -->
    @if ($categories->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; background: #112240; padding: 1rem; border-radius: 8px;">
        <div style="color: #8892b0; font-size: 0.9rem;">
            Menampilkan {{ $categories->firstItem() }} - {{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
        </div>
        <div style="display: flex; gap: 5px;">
            @if ($categories->onFirstPage())
            <span style="padding: 0.5rem 1rem; background: #1a2f4f; color: #495670; border-radius: 6px; cursor: not-allowed;">&laquo; Prev</span>
            @else
            <a href="{{ $categories->previousPageUrl() }}" style="padding: 0.5rem 1rem; background: #1e3a8a; color: white; border-radius: 6px; text-decoration: none;">&laquo; Prev</a>
            @endif

            @if ($categories->hasMorePages())
            <a href="{{ $categories->nextPageUrl() }}" style="padding: 0.5rem 1rem; background: #1e3a8a; color: white; border-radius: 6px; text-decoration: none;">Next &raquo;</a>
            @else
            <span style="padding: 0.5rem 1rem; background: #1a2f4f; color: #495670; border-radius: 6px; cursor: not-allowed;">Next &raquo;</span>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection
