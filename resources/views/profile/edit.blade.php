@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="mb-3">
    <a href="{{ url()->previous() }}" class="btn btn-outline-libby btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
<div class="row g-4">
    {{-- Sidebar --}}
    <div class="col-md-4">
        <div class="bg-navy rounded-libby p-4 text-center">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}"
                     alt="{{ $user->name }}"
                     class="rounded-circle mb-3"
                     style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--blue);">
            @else
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width: 120px; height: 120px; background: var(--blue); color: var(--white); font-size: 3rem; font-weight: 800;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <h4 class="mb-1">{{ $user->name }}</h4>
            <p class="text-grey small mb-3">{{ $user->email }}</p>

            @if($user->is_admin)
                <span class="badge-genre">Admin</span>
            @else
                <span class="badge-genre">Member</span>
            @endif

            @if($user->bio)
                <hr style="border-color: rgba(136,146,176,.2);">
                <p class="text-grey small mb-0" style="white-space: pre-line;">{{ $user->bio }}</p>
            @endif
        </div>

        <div class="bg-navy rounded-libby p-4 mt-4">
            <h6 class="text-grey mb-3 text-uppercase small" style="letter-spacing: .05em;">Info Akun</h6>
            <p class="small mb-1"><i class="bi bi-telephone me-2 text-blue"></i>{{ $user->phone ?: 'Belum diisi' }}</p>
            <p class="small mb-1"><i class="bi bi-envelope me-2 text-blue"></i>{{ $user->email }}</p>
            <p class="small mb-0"><i class="bi bi-calendar me-2 text-blue"></i>Bergabung {{ $user->created_at->format('M Y') }}</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="col-md-8">
        <div class="bg-navy rounded-libby p-4 mb-4">
            <h4 class="mb-1">Edit Profil</h4>
            <p class="text-grey small mb-4">
                <i class="bi bi-lock me-1"></i>
                Email/akun tidak dapat diubah. Hubungi admin jika perlu mengganti email.
            </p>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control-libby"
                           value="{{ $user->email }}" disabled
                           style="opacity: .6; cursor: not-allowed;">
                    <small class="text-grey">Terkunci — tidak dapat diedit.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control-libby"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control-libby"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="Contoh: 081234567890">
                </div>

                <div class="mb-3">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control-libby" rows="4"
                              placeholder="Ceritakan sedikit tentang dirimu... (maks 500 karakter)">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Avatar</label>
                    <input type="file" name="avatar" class="form-control-libby" accept="image/*">
                    <small class="text-grey">JPG/PNG/WebP, maks 2MB.</small>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary-libby" type="submit">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-outline-libby">Batal</a>
                </div>
            </form>
        </div>

        {{-- Ganti Password (terpisah) --}}
        <div class="bg-navy rounded-libby p-4">
            <h5 class="mb-1">Ganti Password</h5>
            <p class="text-grey small mb-4">Gunakan password yang kuat dan belum pernah dipakai.</p>

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Password Saat Ini *</label>
                    <input type="password" name="current_password" class="form-control-libby" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru *</label>
                    <input type="password" name="password" class="form-control-libby" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" class="form-control-libby" required>
                </div>

                <button class="btn btn-outline-libby" type="submit">
                    <i class="bi bi-shield-lock me-1"></i> Update Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
