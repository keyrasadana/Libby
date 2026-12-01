<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Libby') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background: var(--midnight-blue, #0a192f);">
    <div class="w-100" style="max-width: 420px; padding: 1rem;">
        <div class="text-center mb-4">
            <a href="{{ url('/') }}" style="font-size: 2rem; font-weight: 800; color: #fff; text-decoration: none;">
                Lib<span style="color:#2563eb;">by</span>
            </a>
            <p style="color:#8892b0; margin: 0.25rem 0 0; font-size: 0.9rem;">Toko Buku Digital</p>
        </div>
        <div style="background:#112240; border:1px solid rgba(136,146,176,0.15); border-radius:12px; padding:2rem; box-shadow:0 4px 20px rgba(0,0,0,0.3);">
            {{ $slot }}
        </div>
    </div>
</body>

</html>
