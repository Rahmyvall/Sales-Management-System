@extends('layouts.app')

@section('title', 'Data Penjualan')

@section('content')
    <style>
        .sale-page .page-heading {
            background: linear-gradient(135deg, #16a34a, #0ea5e9);
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.18);
        }

        .sale-page .page-heading h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .sale-page .page-heading p {
            margin-bottom: 0;
            opacity: .9;
        }

        .sale-page .stat-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .sale-page .main-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .sale-page .card-header-custom {
            background: #fff;
            padding: 20px 22px;
            border-bottom: 1px solid #eef2f7;
        }

        .sale-page .search-box .form-control {
            border-radius: 12px 0 0 12px;
            height: 44px;
            border-color: #e5e7eb;
        }

        .sale-page .search-box .btn {
            height: 44px;
        }

        .sale-page .btn-add {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .sale-page .table {
            margin-bottom: 0;
        }

        .sale-page .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .4px;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px;
        }

        .sale-page .table tbody td {
            padding: 15px 14px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }

        .sale-page .invoice-box {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #22c55e, #0ea5e9);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .sale-page .invoice-no {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .sale-page .invoice-sub {
            font-size: 12px;
            color: #64748b;
        }

        .sale-page .badge-customer {
            background: #ecfeff;
            color: #0891b2;
            border: 1px solid #cffafe;
            padding: 7px 10px;
            border-radius: 999px;
            font-weight: 600;
            display: inline-block;
        }

        .sale-page .badge-date {
            background: #fef9c3;
            color: #a16207;
            border: 1px solid #fde68a;
            padding: 7px 10px;
            border-radius: 999px;
            font-weight: 600;
            display: inline-block;
        }

        .sale-page .total-text {
            font-weight: 700;
            color: #16a34a;
        }

        .sale-page .user-text {
            color: #475569;
            font-weight: 600;
        }

        .sale-page .btn-action {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin: 0 2px;
        }

        .sale-page .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #64748b;
        }

        .sale-page .empty-state i {
            font-size: 46px;
            color: #94a3b8;
            margin-bottom: 10px;
        }

        .sale-page .pagination {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .sale-page .page-heading {
                padding: 20px;
            }

            .sale-page .card-header-custom {
                padding: 16px;
            }

            .sale-page .btn-add {
                width: 100%;
                margin-top: 12px;
            }
        }
    </style>

    <div class="container-fluid sale-page">

        {{-- Header --}}
        <div class="page-heading">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4>Data Penjualan</h4>
                    <p>Kelola data transaksi penjualan, invoice, customer, tanggal, dan total pembayaran.</p>
                </div>

                <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                    <a href="{{ route('admin.sales.create') }}" class="btn btn-light btn-add">
                        <i class="ri-add-line me-1"></i> Tambah Penjualan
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
                    <li class="breadcrumb-item active">Penjualan</li>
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

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="ri-error-warning-line me-1"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Statistic --}}
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Penjualan</p>
                            <h4 class="mb-0">{{ $sales->total() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-primary bg-opacity-10 text-primary">
                                <i class="ri-shopping-cart-2-line fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Ditampilkan</p>
                            <h4 class="mb-0">{{ $sales->count() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-info bg-opacity-10 text-info">
                                <i class="ri-list-check-2 fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Nominal Halaman Ini</p>
                            <h4 class="mb-0">
                                Rp {{ number_format($sales->getCollection()->sum('total'), 0, ',', '.') }}
                            </h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-success bg-opacity-10 text-success">
                                <i class="ri-money-dollar-circle-line fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="card main-card">
            <div class="card-header-custom">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <h5 class="mb-1 fw-bold">List Penjualan</h5>
                        <small class="text-muted">Daftar seluruh transaksi penjualan yang terdaftar.</small>
                    </div>

                    <div class="col-md-7 mt-3 mt-md-0">
                        <form action="{{ route('admin.sales.index') }}" method="GET">
                            <div class="input-group search-box">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari invoice, customer, user, tanggal, atau total..."
                                    value="{{ request('search') }}">

                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-search-line me-1"></i> Cari
                                </button>

                                @if (request('search'))
                                    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">
                                        <i class="ri-refresh-line me-1"></i> Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="6%" class="text-center">No</th>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>User/Kasir</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th width="16%" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($sales as $index => $sale)
                                <tr>
                                    <td class="text-center text-muted">
                                        {{ $sales->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="invoice-box">
                                                <i class="ri-bill-line"></i>
                                            </div>

                                            <div>
                                                <div class="invoice-no">
                                                    {{ $sale->invoice_no }}
                                                </div>
                                                <div class="invoice-sub">
                                                    Sale ID: #{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($sale->customer)
                                            <span class="badge-customer">
                                                <i class="ri-user-3-line me-1"></i>
                                                {{ $sale->customer->customer_name }}
                                            </span>
                                        @else
                                            <span class="text-muted">Customer tidak ditemukan</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sale->user)
                                            <span class="user-text">
                                                <i class="ri-user-settings-line text-primary me-1"></i>
                                                {{ $sale->user->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">User tidak ditemukan</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge-date">
                                            <i class="ri-calendar-line me-1"></i>
                                            {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="total-text">
                                            Rp {{ number_format($sale->total, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.sales.show', $sale->id) }}"
                                            class="btn btn-info btn-sm btn-action text-white" title="Detail">
                                            <i class="ri-eye-line"></i>
                                        </a>

                                        <a href="{{ route('admin.sales.edit', $sale->id) }}"
                                            class="btn btn-warning btn-sm btn-action text-white" title="Edit">
                                            <i class="ri-edit-line"></i>
                                        </a>

                                        <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm btn-action"
                                                title="Hapus">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="ri-shopping-cart-2-line d-block"></i>

                                            @if (request('search'))
                                                <h5 class="fw-bold mb-1">Data penjualan tidak ditemukan</h5>
                                                <p class="mb-3">
                                                    Tidak ada data penjualan dengan kata kunci
                                                    <strong>"{{ request('search') }}"</strong>.
                                                </p>

                                                <a href="{{ route('admin.sales.index') }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="ri-refresh-line me-1"></i> Tampilkan Semua
                                                </a>
                                            @else
                                                <h5 class="fw-bold mb-1">Belum ada data penjualan</h5>
                                                <p class="mb-3">Silakan tambahkan data penjualan pertama.</p>

                                                <a href="{{ route('admin.sales.create') }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="ri-add-line me-1"></i> Tambah Penjualan
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($sales->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <small class="text-muted">
                            Menampilkan
                            <strong>{{ $sales->firstItem() }}</strong>
                            sampai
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

    </div>
@endsection
