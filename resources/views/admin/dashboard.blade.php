@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .stat-icon {
        font-size: 1.5rem;
    }

    .stat-green {
        color: #10b981;
    }

    .stat-blue {
        color: #2563eb;
    }

    .stat-purple {
        color: #a78bfa;
    }

    .stat-yellow {
        color: #f59e0b;
    }

    .stat-pink {
        color: #ec4899;
    }

    .stat-red {
        color: #ef4444;
    }
</style>
@endpush

@section('content')

<h2 class="mb-1">Dashboard</h2>
<p class="text-grey mb-4">Ringkasan aktivitas Libby.</p>

{{-- Kartu Statistik --}}
@php
$cards = [
[
'label' => 'Pendapatan',
'value' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
'icon' => 'bi-cash-stack',
'color' => 'stat-green'
],
[
'label' => 'Total Order',
'value' => number_format($totalOrders),
'icon' => 'bi-bag',
'color' => 'stat-blue'
],
[
'label' => 'Order Selesai',
'value' => number_format($paidOrders),
'icon' => 'bi-check-circle',
'color' => 'stat-purple'
],
[
'label' => 'Total Buku',
'value' => number_format($totalBooks),
'icon' => 'bi-book',
'color' => 'stat-yellow'
],
[
'label' => 'User Terdaftar',
'value' => number_format($totalUsers),
'icon' => 'bi-people',
'color' => 'stat-pink'
],
[
'label' => 'Pesan Belum Dibaca',
'value' => number_format($unreadMsgs),
'icon' => 'bi-chat-dots',
'color' => 'stat-red'
],
];
@endphp

<div class="row g-3 mb-4">

    @foreach($cards as $c)

    <div class="col-6 col-md-4 col-lg-2">

        <div class="bg-navy rounded-libby p-3 h-100">
    @if($c['label'] === 'Pesan Belum Dibaca')
        <a href="{{ route('admin.chat.index') }}" class="text-decoration-none d-block">
    @elseif($c['label'] === 'User Terdaftar')
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none d-block">
    @endif
    <i class="bi {{ $c['icon'] }} stat-icon {{ $c['color'] }}"></i>
    <p class="text-grey small mb-1 mt-2">{{ $c['label'] }}</p>
    <h5 class="mb-0 text-white-libby" style="font-weight: 800;">{{ $c['value'] }}</h5>
    @if(in_array($c['label'], ['Pesan Belum Dibaca', 'User Terdaftar']))
        </a>
    @endif
</div>

    </div>

    @endforeach

</div>

{{-- Chart Row 1 --}}
<div class="row g-3 mb-3">

    <div class="col-lg-8">

        <div class="bg-navy rounded-libby p-4">

            <h6 class="mb-3">
                <i class="bi bi-graph-up me-1"></i>
                Pendapatan 7 Hari Terakhir
            </h6>

            <canvas id="revenueChart" height="90"></canvas>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="bg-navy rounded-libby p-4">

            <h6 class="mb-3">
                <i class="bi bi-pie-chart me-1"></i>
                Status Order
            </h6>

            <canvas id="statusChart" height="180"></canvas>

        </div>

    </div>

</div>

{{-- Chart Row 2 --}}
<div class="row g-3">

    <div class="col-lg-6">

        <div class="bg-navy rounded-libby p-4">

            <h6 class="mb-3">
                <i class="bi bi-trophy me-1"></i>
                Top 5 Buku Terlaris
            </h6>

            <canvas id="topBooksChart" height="160"></canvas>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="bg-navy rounded-libby p-4">

            <h6 class="mb-3">
                <i class="bi bi-bar-chart me-1"></i>
                Order per Kategori
            </h6>

            <canvas id="genreChart" height="160"></canvas>

        </div>

    </div>

</div>

{{-- Data untuk Chart.js --}}
<div
    id="dashboardData"
    hidden
    data-revenue-labels="{{ json_encode($revenueLabels) }}"
    data-revenue-data="{{ json_encode($revenueData) }}"
    data-status-counts="{{ json_encode($statusCounts) }}"
    data-top-books="{{ json_encode($topBooks->map(fn($b) => ['title' => $b->book->title ?? '-', 'qty' => (int) $b->qty])->values()) }}"
    data-orders-by-genre="{{ json_encode($ordersByGenre) }}"></div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Mengambil data dari Blade
        const dashboardData = document.getElementById('dashboardData');

        const revenueLabels = JSON.parse(dashboardData.dataset.revenueLabels);
        const revenueData = JSON.parse(dashboardData.dataset.revenueData);
        const statusData = JSON.parse(dashboardData.dataset.statusCounts);
        const topBooks = JSON.parse(dashboardData.dataset.topBooks);
        const genres = JSON.parse(dashboardData.dataset.ordersByGenre);

        // Warna grafik
        const blue = '#2563eb';
        const blueSoft = 'rgba(37, 99, 235, 0.25)';
        const grey = '#8892b0';
        const greyGrid = 'rgba(136, 146, 176, 0.15)';

        Chart.defaults.color = grey;
        Chart.defaults.borderColor = greyGrid;
        Chart.defaults.font.family = 'Inter, sans-serif';

        // === 1. Pendapatan ===
        new Chart(document.getElementById('revenueChart'), {

            type: 'line',

            data: {
                labels: revenueLabels,

                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: revenueData,
                    borderColor: blue,
                    backgroundColor: blueSoft,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: blue,
                    pointRadius: 4
                }]
            },

            options: {
                responsive: true,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: (ctx) =>
                                'Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: (v) =>
                                'Rp ' + Number(v).toLocaleString('id-ID')
                        }
                    }
                }
            }

        });

        // === 2. Status Order ===
        new Chart(document.getElementById('statusChart'), {

            type: 'doughnut',

            data: {
                labels: Object.keys(statusData).map(s => s.toUpperCase()),

                datasets: [{
                    data: Object.values(statusData),

                    backgroundColor: [
                        '#f59e0b',
                        '#10b981',
                        '#ef4444',
                        '#a78bfa',
                        '#2563eb'
                    ],

                    borderColor: '#112240',
                    borderWidth: 3
                }]
            },

            options: {
                responsive: true,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            padding: 12
                        }
                    }
                }
            }

        });

        // === 3. Top 5 Buku Terlaris ===
        new Chart(document.getElementById('topBooksChart'), {

            type: 'bar',

            data: {
                labels: topBooks.map(b =>
                    b.title.length > 25 ?
                    b.title.substring(0, 25) + '...' :
                    b.title
                ),

                datasets: [{
                    label: 'Terjual',
                    data: topBooks.map(b => b.qty),
                    backgroundColor: blue,
                    borderRadius: 6
                }]
            },

            options: {
                indexAxis: 'y',

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,

                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }

        });

        // === 4. Order per Kategori ===
        new Chart(document.getElementById('genreChart'), {

            type: 'bar',

            data: {
                labels: Object.keys(genres),

                datasets: [{
                    label: 'Jumlah Order',
                    data: Object.values(genres),
                    backgroundColor: blueSoft,
                    borderColor: blue,
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },

            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            stepSize: 1
                        }
                    },

                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }

        });

    });
</script>

@endpush
