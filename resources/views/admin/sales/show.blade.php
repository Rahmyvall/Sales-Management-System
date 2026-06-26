@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
    <style>
        .sale-show-page .page-heading {
            background: linear-gradient(135deg, #2563eb, #16a34a);
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
        }

        .sale-show-page .page-heading h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .sale-show-page .page-heading p {
            margin-bottom: 0;
            opacity: .9;
        }

        .sale-show-page .main-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .sale-show-page .card-header-custom {
            background: #fff;
            padding: 20px 22px;
            border-bottom: 1px solid #eef2f7;
        }

        .sale-show-page .detail-row {
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .sale-show-page .detail-label {
            font-weight: 700;
            color: #475569;
            margin-bottom: 4px;
        }

        .sale-show-page .detail-value {
            color: #0f172a;
            font-size: 15px;
        }

        .sale-show-page .invoice-badge {
            display: inline-flex;
            align-items: center;
            background: #ecfeff;
            color: #0891b2;
            border: 1px solid #cffafe;
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 700;
        }

        .sale-show-page .total-box {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.18);
        }

        .sale-show-page .total-box p {
            margin-bottom: 6px;
            opacity: .9;
        }

        .sale-show-page .total-box h3 {
            color: #fff;
            margin-bottom: 0;
            font-weight: 800;
        }

        .sale-show-page .btn-custom {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
        }
    </style>

    <div class="container-fluid sale-show-page">

        {{-- Header --}}
        <div class="page-heading">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4>Detail Penjualan</h4>
                    <p>Informasi lengkap transaksi penjualan berdasarkan nomor invoice.</p>
                </div>

                <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-light btn-custom">
                        <i class="ri-arrow-left-line me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        {{-- Breadcrumb --}}
        <div class="row mb-3">
            <div class="col-12">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.sales.index') }}">Penjualan</a>
                    </li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="ri-check-line me-1"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            {{-- Detail Transaksi --}}
            <div class="col-lg-8 mb-4">
                <div class="card main-card">
                    <div class="card-header-custom">
                        <h5 class="mb-1 fw-bold">Informasi Transaksi</h5>
                        <small class="text-muted">Detail data utama penjualan.</small>
                    </div>

                    <div class="card-body p-4">
                        <div class="detail-row">
                            <div class="detail-label">Nomor Invoice</div>
                            <div class="detail-value">
                                <span class="invoice-badge">
                                    <i class="ri-bill-line me-1"></i>
                                    {{ $sale->invoice_no }}
                                </span>
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Customer</div>
                            <div class="detail-value">
                                @if ($sale->customer)
                                    <i class="ri-user-3-line text-primary me-1"></i>
                                    {{ $sale->customer->customer_name }}

                                    @if ($sale->customer->phone)
                                        <div class="text-muted mt-1">
                                            <i class="ri-phone-line me-1"></i>
                                            {{ $sale->customer->phone }}
                                        </div>
                                    @endif

                                    @if ($sale->customer->address)
                                        <div class="text-muted mt-1">
                                            <i class="ri-map-pin-line me-1"></i>
                                            {{ $sale->customer->address }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted">Customer tidak ditemukan</span>
                                @endif
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">User/Kasir</div>
                            <div class="detail-value">
                                @if ($sale->user)
                                    <i class="ri-user-settings-line text-success me-1"></i>
                                    {{ $sale->user->name }}
                                @else
                                    <span class="text-muted">User tidak ditemukan</span>
                                @endif
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tanggal Penjualan</div>
                            <div class="detail-value">
                                <i class="ri-calendar-line text-warning me-1"></i>
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tanggal Dibuat</div>
                            <div class="detail-value">
                                <i class="ri-time-line text-info me-1"></i>
                                {{ $sale->created_at ? $sale->created_at->format('d/m/Y H:i') : '-' }}
                            </div>
                        </div>

                        <div class="detail-row border-0">
                            <div class="detail-label">Terakhir Diperbarui</div>
                            <div class="detail-value">
                                <i class="ri-refresh-line text-secondary me-1"></i>
                                {{ $sale->updated_at ? $sale->updated_at->format('d/m/Y H:i') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="col-lg-4 mb-4">
                <div class="total-box mb-4">
                    <p>Total Penjualan</p>
                    <h3>Rp {{ number_format($sale->total, 0, ',', '.') }}</h3>
                </div>

                <div class="card main-card">
                    <div class="card-header-custom">
                        <h5 class="mb-1 fw-bold">Aksi</h5>
                        <small class="text-muted">Kelola data penjualan ini.</small>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.sales.edit', $sale->id) }}"
                                class="btn btn-warning text-white btn-custom">
                                <i class="ri-edit-line me-1"></i> Edit Penjualan
                            </a>

                            <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-custom">
                                <i class="ri-list-check me-1"></i> Kembali ke List
                            </a>

                            <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-custom w-100">
                                    <i class="ri-delete-bin-line me-1"></i> Hapus Penjualan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
