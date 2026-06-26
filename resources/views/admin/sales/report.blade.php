@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    <style>
        .report-page .page-heading {
            background: linear-gradient(135deg, #0f766e, #2563eb);
            border-radius: 20px;
            padding: 26px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.18);
        }

        .report-page .page-heading h4 {
            color: #fff;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .report-page .page-heading p {
            margin-bottom: 0;
            opacity: .92;
        }

        .report-page .btn-custom {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .report-page .stat-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            overflow: hidden;
        }

        .report-page .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .report-page .filter-card,
        .report-page .main-card {
            border: 0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .report-page .card-header-custom {
            background: #fff;
            padding: 20px 22px;
            border-bottom: 1px solid #eef2f7;
        }

        .report-page .form-label {
            font-weight: 700;
            color: #334155;
            font-size: 13px;
        }

        .report-page .form-control {
            border-radius: 12px;
            height: 44px;
            border-color: #e5e7eb;
        }

        .report-page .table {
            margin-bottom: 0;
        }

        .report-page .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .4px;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px;
            white-space: nowrap;
        }

        .report-page .table tbody td {
            padding: 15px 14px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }

        .report-page .invoice-badge {
            background: #ecfeff;
            color: #0891b2;
            border: 1px solid #cffafe;
            padding: 7px 10px;
            border-radius: 999px;
            font-weight: 700;
            display: inline-block;
        }

        .report-page .customer-name {
            font-weight: 700;
            color: #0f172a;
        }

        .report-page .customer-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .report-page .date-badge {
            background: #fef9c3;
            color: #a16207;
            border: 1px solid #fde68a;
            padding: 7px 10px;
            border-radius: 999px;
            font-weight: 600;
            display: inline-block;
        }

        .report-page .total-text {
            font-weight: 800;
            color: #16a34a;
        }

        .report-page .empty-state {
            padding: 48px 20px;
            text-align: center;
            color: #64748b;
        }

        .report-page .empty-state i {
            font-size: 48px;
            color: #94a3b8;
            margin-bottom: 12px;
        }

        .report-page .report-summary {
            background: linear-gradient(135deg, #f8fafc, #eef6ff);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
        }

        .report-page .pagination {
            margin-bottom: 0;
        }

        @media print {

            body {
                background: #fff !important;
                font-size: 12px;
            }

            .no-print {
                display: none !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                margin-bottom: 10px !important;
            }

            .card-header-custom,
            .card-header,
            .card-body {
                padding: 8px 10px !important;
            }

            .report-summary {
                margin-bottom: 10px !important;
            }

            table {
                font-size: 11px !important;
            }

            table th,
            table td {
                padding: 6px 8px !important;
            }
        }
    </style>

    @php
        $totalTransaksi = $sales->total();
        $rataRata = $totalTransaksi > 0 ? $totalReport / $totalTransaksi : 0;

        $periodeText = 'Semua Periode';

        if (!empty($dateFrom) && !empty($dateTo)) {
            $periodeText =
                \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') .
                ' - ' .
                \Carbon\Carbon::parse($dateTo)->format('d/m/Y');
        } elseif (!empty($dateFrom)) {
            $periodeText = 'Mulai ' . \Carbon\Carbon::parse($dateFrom)->format('d/m/Y');
        } elseif (!empty($dateTo)) {
            $periodeText = 'Sampai ' . \Carbon\Carbon::parse($dateTo)->format('d/m/Y');
        }
    @endphp

    <div class="container-fluid report-page">

        {{-- Header --}}
        <div class="page-heading">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4>Laporan Penjualan</h4>
                    <p>Rekap transaksi penjualan berdasarkan invoice, customer, kasir, tanggal, dan total pembayaran.</p>
                </div>

                <div class="col-md-4 mt-3 mt-md-0 text-md-end no-print">
                    <button type="button" onclick="window.print()" class="btn btn-light btn-custom me-1">
                        <i class="ri-printer-line me-1"></i> Cetak
                    </button>

                    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-light btn-custom">
                        <i class="ri-arrow-left-line me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        {{-- Breadcrumb --}}
        <div class="row mb-3 no-print">
            <div class="col-12">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.sales.index') }}">Penjualan</a>
                    </li>
                    <li class="breadcrumb-item active">Laporan Penjualan</li>
                </ol>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row mb-4">
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Laporan</p>
                            <h5 class="mb-0 fw-bold">
                                Rp {{ number_format($totalReport, 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="ri-money-dollar-circle-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Transaksi</p>
                            <h5 class="mb-0 fw-bold">
                                {{ number_format($totalTransaksi, 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="ri-shopping-bag-3-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Rata-rata</p>
                            <h5 class="mb-0 fw-bold">
                                Rp {{ number_format($rataRata, 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="ri-line-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Ditampilkan</p>
                            <h5 class="mb-0 fw-bold">
                                {{ number_format($sales->count(), 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="ri-file-list-3-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card filter-card mb-4 no-print">
            <div class="card-header-custom">
                <h5 class="mb-1 fw-bold">Filter Laporan</h5>
                <small class="text-muted">Gunakan filter untuk menampilkan laporan berdasarkan keyword dan rentang
                    tanggal.</small>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.sales.report') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4 mb-3">
                            <label for="search" class="form-label">Cari Data</label>
                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="Invoice, customer, atau kasir..." value="{{ $search ?? request('search') }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="date_from" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="date_from" id="date_from" class="form-control"
                                value="{{ $dateFrom ?? request('date_from') }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="date_to" class="form-label">Tanggal Selesai</label>
                            <input type="date" name="date_to" id="date_to" class="form-control"
                                value="{{ $dateTo ?? request('date_to') }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-custom">
                                    <i class="ri-filter-3-line me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>

                    @if (request('search') || request('date_from') || request('date_to'))
                        <div class="mt-1">
                            <a href="{{ route('admin.sales.report') }}" class="btn btn-outline-secondary btn-custom">
                                <i class="ri-refresh-line me-1"></i> Reset Filter
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        {{-- Report Info --}}
        <div class="report-summary mb-4">
            <div class="row">

                <div class="col-md-4 mb-2 mb-md-0">
                    <small class="text-muted d-block">Periode Laporan</small>
                    <strong>{{ $periodeText }}</strong>
                </div>

                <div class="col-md-4 mb-2 mb-md-0">
                    <small class="text-muted d-block">Keyword</small>
                    <strong>{{ $search ?: 'Semua Data' }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Cetak</small>
                    <strong>{{ now()->format('d/m/Y H:i') }}</strong>
                </div>

            </div>
        </div>

        {{-- Table --}}
        <div class="card main-card border-0 shadow-sm">

            {{-- HEADER --}}
            <div class="card-header bg-white border-0 py-3 px-3">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">

                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            Data Laporan Penjualan
                        </h5>

                        <small class="text-muted">
                            Daftar transaksi yang sesuai dengan filter laporan.
                        </small>
                    </div>

                    <div class="no-print">
                        <span class="badge rounded-pill bg-primary px-3 py-2">
                            {{ number_format($totalTransaksi, 0, ',', '.') }} Transaksi
                        </span>
                    </div>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr class="text-uppercase small text-muted">
                                <th width="60" class="text-center">No</th>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Kasir / User</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($sales as $index => $sale)
                                <tr>

                                    <td class="text-center text-muted">
                                        {{ $sales->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold text-primary">
                                            #{{ $sale->invoice_no }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($sale->customer)
                                            <div class="fw-semibold text-dark">
                                                {{ $sale->customer->customer_name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $sale->customer->phone ?? '-' }}
                                            </small>
                                        @else
                                            <span class="text-muted">Customer tidak ditemukan</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sale->user)
                                            <span class="fw-semibold text-dark">
                                                {{ $sale->user->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">User tidak ditemukan</span>
                                        @endif
                                    </td>

                                    <td class="text-muted">
                                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                                    </td>

                                    <td class="text-end fw-bold text-success">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                </tr>
                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-5">

                                        <div class="py-4">

                                            <i class="ri-file-search-line fs-1 text-muted mb-3 d-block"></i>

                                            <h6 class="fw-bold mb-1">Data tidak ditemukan</h6>

                                            <p class="text-muted mb-3">
                                                Tidak ada transaksi sesuai filter yang dipilih.
                                            </p>

                                            <a href="{{ route('admin.sales.report') }}"
                                                class="btn btn-outline-primary btn-sm no-print">
                                                Tampilkan Semua
                                            </a>

                                        </div>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                        @if ($sales->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end fw-bold">
                                        Total Keseluruhan
                                    </th>

                                    <th class="text-end fw-bold text-success">
                                        Rp {{ number_format($totalReport, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

            </div>

            {{-- FOOTER PAGINATION --}}
            @if ($sales->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3 no-print">

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">

                        <small class="text-muted">
                            Menampilkan
                            <strong>{{ $sales->firstItem() }}</strong>
                            -
                            <strong>{{ $sales->lastItem() }}</strong>
                            dari
                            <strong>{{ $sales->total() }}</strong>
                            data
                        </small>

                        <div>
                            {{ $sales->links() }}
                        </div>

                    </div>

                </div>
            @endif

        </div>
        {{-- MAIN CARD --}}
        <div class="card border-0 shadow-sm main-card">

            {{-- HEADER --}}
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">

                    <div>
                        <h5 class="mb-1 fw-bold">Data Laporan Penjualan</h5>
                        <small class="text-muted">
                            Daftar transaksi berdasarkan filter yang dipilih
                        </small>
                    </div>

                    <div class="no-print">
                        <span class="badge bg-primary px-3 py-2 rounded-pill">
                            {{ number_format($totalTransaksi, 0, ',', '.') }} Transaksi
                        </span>
                    </div>

                </div>
            </div>

            {{-- TABLE --}}
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light sticky-top" style="top:0; z-index:2;">
                            <tr>
                                <th class="text-center" width="60">No</th>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Kasir / User</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($sales as $index => $sale)
                                <tr>

                                    <td class="text-center text-muted">
                                        {{ $sales->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold text-primary">
                                            #{{ $sale->invoice_no }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($sale->customer)
                                            <div class="fw-semibold">
                                                {{ $sale->customer->customer_name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $sale->customer->phone ?? '-' }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sale->user)
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="ri-user-settings-line text-primary"></i>
                                                <span class="fw-semibold">{{ $sale->user->name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-muted">
                                        <i class="ri-calendar-line me-1"></i>
                                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                                    </td>

                                    <td class="text-end fw-bold">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-5">

                                        <div class="py-4">
                                            <i class="ri-file-search-line fs-1 text-muted mb-3 d-block"></i>

                                            <h6 class="fw-bold mb-1">Data tidak ditemukan</h6>
                                            <p class="text-muted mb-3">
                                                Tidak ada transaksi sesuai filter yang dipilih.
                                            </p>

                                            <a href="{{ route('admin.sales.report') }}"
                                                class="btn btn-outline-primary btn-sm no-print">
                                                Reset Filter
                                            </a>
                                        </div>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                        @if ($sales->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end">Total Keseluruhan</th>
                                    <th class="text-end">
                                        Rp {{ number_format($totalReport, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

            </div>

            {{-- FOOTER PAGINATION --}}
            @if ($sales->hasPages())
                <div class="card-footer bg-white border-0 py-3 no-print">

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">

                        <small class="text-muted">
                            Menampilkan <strong>{{ $sales->firstItem() }}</strong>
                            - <strong>{{ $sales->lastItem() }}</strong>
                            dari <strong>{{ $sales->total() }}</strong> data
                        </small>

                        <div>
                            {{ $sales->links() }}
                        </div>

                    </div>

                </div>
            @endif

        </div>

    </div>
@endsection
