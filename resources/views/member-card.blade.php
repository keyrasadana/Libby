@extends('layouts.app')

@section('title', 'Kartu Member')

@section('content')
<div class="container mt-4" style="max-width: 700px; margin: 0 auto;">

    <!-- Tombol Aksi (Kembali & Cetak) -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-libby btn-sm px-3 py-2" style="border-radius: 8px; border: 1px solid #8892b0; color: #fff; text-decoration: none;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary-libby btn-sm px-3 py-2" style="border-radius: 8px; background: #1e3a8a; color: #fff; border: none;">
            <i class="bi bi-printer me-1"></i> Cetak Kartu
        </button>
    </div>

    <!-- KARTU MEMBER -->
    <div style="background-color: #112240; border-radius: 16px; overflow: hidden; border: 1px solid rgba(136,146,176,0.3); box-shadow: 0 10px 30px rgba(0,0,0,0.5);">

        <!-- Bagian Atas (Biru Gelap) -->
        <div style="background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%); padding: 2rem; color: white;">

            <!-- Header: Judul & Badge -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 45px; height: 45px; background: rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-weight: 800; font-size: 1.3rem; letter-spacing: 0.5px;">KARTU MEMBER LIBBY</h4>
                        <div style="color: #a8b2d1; font-size: 0.9rem;">Libby Bookstore — Digital Customer Card</div>
                    </div>
                </div>
                <span style="background-color: #10b981; color: white; padding: 6px 16px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; white-space: nowrap;">Member Aktif</span>
            </div>

            <!-- Body: Info & QR Code -->
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;">

                <!-- Sisi Kiri (Info) -->
                <div style="flex: 1; min-width: 250px;">
                    <div style="font-size: 0.8rem; color: #a8b2d1; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Nomor Induk Member</div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: white; margin-bottom: 1.5rem; letter-spacing: 1px;">{{ $user->member_id ?? 'MBR-2026-0000' }}</div>

                    <div style="font-size: 0.8rem; color: #a8b2d1; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Nama Lengkap</div>
                    <div style="font-size: 1.2rem; font-weight: 600; color: white; margin-bottom: 1.5rem;">{{ $user->name }}</div>

                    <div style="display: flex; gap: 2rem;">
                        <div>
                            <div style="font-size: 0.8rem; color: #a8b2d1; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Tipe Akun</div>
                            <div style="font-size: 1rem; font-weight: 600; color: white;">{{ $user->is_admin ? 'Administrator' : 'Pelanggan Umum' }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.8rem; color: #a8b2d1; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Terdaftar Sejak</div>
                            <div style="font-size: 1rem; font-weight: 600; color: white;">{{ $user->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan (QR Code) -->
                <div style="margin-left: 2rem;">
                    <div style="background: white; padding: 1rem; border-radius: 12px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                        <div id="qrcode"></div>
                        <div style="font-size: 0.75rem; font-weight: bold; color: #112240; margin-top: 10px;">{{ $user->member_id ?? 'MBR-2026-0000' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Bawah (Putih Bersih) -->
        <div style="background: white; padding: 1.5rem 2rem; color: #334155;">
            <h6 style="color: #0f172a; font-weight: bold; margin-bottom: 0.8rem; font-size: 1rem;">Informasi Penggunaan Kartu Member:</h6>
            <ol style="margin: 0; padding-left: 1.2rem; font-size: 0.9rem; line-height: 1.6;">
                <li>Kartu ini merupakan identitas resmi pelanggan terdaftar di Libby Bookstore.</li>
                <li>Gunakan akun Anda untuk menambahkan buku ke keranjang dan melakukan transaksi pembelian online maupun di kasir toko.</li>
            </ol>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generate QR Code
        new QRCode(document.getElementById('qrcode'), {
            text: "{{ $user->member_id ?? 'MBR-2026-0000' }}",
            width: 120,
            height: 120,
            colorDark: "#112240",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    });
</script>
@endpush
