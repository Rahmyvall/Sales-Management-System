@extends('layouts.app')

@section('title', 'Dashboard Penjualan')

@section('content')
    @php
        /*
        |--------------------------------------------------------------------------
        | DATA DASHBOARD DINAMIS DARI DATABASE
        |--------------------------------------------------------------------------
        */

        $totalPenjualan = \App\Models\Sale::sum('total');

        $totalPenjualanBulanIni = \App\Models\Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total');

        $bulanLalu = now()->subMonthNoOverflow();

        $totalPenjualanBulanLalu = \App\Models\Sale::whereMonth('sale_date', $bulanLalu->month)
            ->whereYear('sale_date', $bulanLalu->year)
            ->sum('total');

        $persentasePenjualan = 0;

        if ($totalPenjualanBulanLalu > 0) {
            $persentasePenjualan =
                (($totalPenjualanBulanIni - $totalPenjualanBulanLalu) / $totalPenjualanBulanLalu) * 100;
        }

        $totalPesanan = \App\Models\Sale::count();

        $totalPesananHariIni = \App\Models\Sale::whereDate('sale_date', now()->toDateString())->count();

        $totalPelanggan = \App\Models\Customer::count();

        $pelangganBaruBulanIni = \App\Models\Customer::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalKategori = \App\Models\Category::count();

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN HARI INI
        |--------------------------------------------------------------------------
        */

        $transaksiHariIni = \App\Models\Sale::whereDate('sale_date', now()->toDateString())->count();

        $pendapatanHariIni = \App\Models\Sale::whereDate('sale_date', now()->toDateString())->sum('total');

        $statusSistem = 'Aktif';

        /*
        |--------------------------------------------------------------------------
        | CARD DASHBOARD
        |--------------------------------------------------------------------------
        */

        $cards = [
            [
                'title' => 'Total Penjualan',
                'value' => 'Rp ' . number_format($totalPenjualan, 0, ',', '.'),
                'icon' => 'ri-wallet-3-line',
                'color' => 'primary',
                'desc' =>
                    ($persentasePenjualan >= 0 ? '+' : '') . number_format($persentasePenjualan, 1) . '% bulan ini',
            ],
            [
                'title' => 'Total Pesanan',
                'value' => number_format($totalPesanan, 0, ',', '.'),
                'icon' => 'ri-shopping-bag-3-line',
                'color' => 'success',
                'desc' => $totalPesananHariIni . ' hari ini',
            ],
            [
                'title' => 'Kategori Produk',
                'value' => number_format($totalKategori, 0, ',', '.'),
                'icon' => 'ri-stack-line',
                'color' => 'primary',
                'desc' => 'Total kategori di sistem',
            ],
            [
                'title' => 'Pelanggan',
                'value' => number_format($totalPelanggan, 0, ',', '.'),
                'icon' => 'ri-user-line',
                'color' => 'info',
                'desc' => $pelangganBaruBulanIni . ' baru bulan ini',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | PESANAN TERBARU
        |--------------------------------------------------------------------------
        */

        $orders = \App\Models\Sale::with('customer')
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()
            ->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'invoice' => $sale->invoice_no,
                    'customer' => $sale->customer->customer_name ?? 'Customer tidak ditemukan',
                    'total' => 'Rp ' . number_format($sale->total, 0, ',', '.'),
                    'status' => 'Selesai',
                ];
            });
    @endphp

    <div class="container-fluid py-3">

        {{-- HEADER --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Penjualan</h3>
                <small class="text-muted">Overview performa bisnis & transaksi terbaru</small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.sales.report') }}" class="btn btn-light border">
                    <i class="ri-file-list-3-line me-1"></i> Laporan
                </a>

                <a href="{{ route('admin.sales.create') }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i> Transaksi
                </a>
            </div>
        </div>

        {{-- CARDS --}}
        <div class="row g-3 mb-4">
            @foreach ($cards as $card)
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">{{ $card['title'] }}</p>
                                    <h4 class="fw-bold mb-1">{{ $card['value'] }}</h4>
                                    <small class="text-muted">{{ $card['desc'] }}</small>
                                </div>

                                <div class="text-{{ $card['color'] }}">
                                    <i class="{{ $card['icon'] }} fs-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- MAIN SECTION --}}
        <div class="row g-3">

            {{-- TABLE PESANAN TERBARU --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">

                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Pesanan Terbaru</h6>

                        <a href="{{ route('admin.sales.index') }}"
                            class="badge bg-light text-dark border text-decoration-none">
                            Live
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($orders as $o)
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $o['invoice'] ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $o['customer'] ?? 'Customer tidak ditemukan' }}
                                        </td>

                                        <td class="fw-semibold text-success">
                                            {{ $o['total'] ?? 'Rp 0' }}
                                        </td>

                                        <td>
                                            @if (($o['status'] ?? '') == 'Selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @elseif (($o['status'] ?? '') == 'Proses')
                                                <span class="badge bg-warning text-dark">Proses</span>
                                            @else
                                                <span class="badge bg-secondary">Menunggu</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('admin.sales.show', $o['id']) }}"
                                                class="btn btn-sm btn-outline-primary rounded-pill">
                                                <i class="ri-eye-line me-1"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ri-shopping-bag-3-line d-block fs-3 mb-2"></i>
                                                Belum ada data pesanan terbaru.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer bg-white border-0 text-end">
                        <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-primary rounded-pill">
                            Lihat Semua Pesanan
                            <i class="ri-arrow-right-line ms-1"></i>
                        </a>
                    </div>

                </div>
            </div>

            {{-- RIGHT PANEL --}}
            <div class="col-lg-4">

                {{-- RINGKASAN HARI INI --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body">

                        <h6 class="fw-bold mb-3">Ringkasan Hari Ini</h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Transaksi</span>
                            <strong>{{ number_format($transaksiHariIni, 0, ',', '.') }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Pendapatan</span>
                            <strong>
                                Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Status</span>

                            @if ($statusSistem == 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </div>

                    </div>
                </div>

                {{-- QUICK ACTION --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">

                        <h6 class="fw-bold mb-3">Quick Action</h6>

                        <a href="{{ route('admin.sales.create') }}" class="btn btn-primary w-100 mb-2">
                            <i class="ri-add-line me-1"></i> Tambah Pesanan
                        </a>

                        <a href="{{ route('admin.sales.report') }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="ri-file-list-3-line me-1"></i> Lihat Laporan
                        </a>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark w-100">
                            <i class="ri-settings-3-line me-1"></i> Pengaturan
                        </a>

                    </div>
                </div>

            </div>

        </div>

    </div>
@endsection
