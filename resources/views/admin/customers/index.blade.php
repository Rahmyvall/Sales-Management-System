@extends('layouts.app')

@section('title', 'Data Customer')

@section('content')
    <style>
        .customer-page .page-heading {
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
        }

        .customer-page .page-heading h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .customer-page .page-heading p {
            margin-bottom: 0;
            opacity: .9;
        }

        .customer-page .stat-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .customer-page .main-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .customer-page .card-header-custom {
            background: #fff;
            padding: 20px 22px;
            border-bottom: 1px solid #eef2f7;
        }

        .customer-page .search-box .form-control {
            border-radius: 12px 0 0 12px;
            height: 44px;
            border-color: #e5e7eb;
        }

        .customer-page .search-box .btn {
            height: 44px;
        }

        .customer-page .btn-add {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .customer-page .table {
            margin-bottom: 0;
        }

        .customer-page .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .4px;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px;
        }

        .customer-page .table tbody td {
            padding: 15px 14px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }

        .customer-page .customer-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #22c55e);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .customer-page .customer-name {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .customer-page .customer-sub {
            font-size: 12px;
            color: #64748b;
        }

        .customer-page .badge-phone {
            background: #ecfeff;
            color: #0891b2;
            border: 1px solid #cffafe;
            padding: 7px 10px;
            border-radius: 999px;
            font-weight: 600;
        }

        .customer-page .address-text {
            max-width: 420px;
            color: #475569;
            line-height: 1.5;
        }

        .customer-page .btn-action {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin: 0 2px;
        }

        .customer-page .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #64748b;
        }

        .customer-page .empty-state i {
            font-size: 46px;
            color: #94a3b8;
            margin-bottom: 10px;
        }

        .customer-page .pagination {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .customer-page .page-heading {
                padding: 20px;
            }

            .customer-page .card-header-custom {
                padding: 16px;
            }

            .customer-page .btn-add {
                width: 100%;
                margin-top: 12px;
            }
        }
    </style>

    <div class="container-fluid customer-page">

        {{-- Header --}}
        <div class="page-heading">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4>Data Customer</h4>
                    <p>Kelola data customer, nomor telepon, dan alamat pelanggan.</p>
                </div>

                <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                    <a href="{{ route('admin.customers.create') }}" class="btn btn-light btn-add">
                        <i class="ri-add-line me-1"></i> Tambah Customer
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
                    <li class="breadcrumb-item active">Customer</li>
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
                            <p class="text-muted mb-1">Total Customer</p>
                            <h4 class="mb-0">{{ $customers->total() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-primary bg-opacity-10 text-primary">
                                <i class="ri-user-3-line fs-4"></i>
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
                            <h4 class="mb-0">{{ $customers->count() }}</h4>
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
                            <p class="text-muted mb-1">Halaman</p>
                            <h4 class="mb-0">{{ $customers->currentPage() }} / {{ $customers->lastPage() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-success bg-opacity-10 text-success">
                                <i class="ri-file-list-3-line fs-4"></i>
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
                        <h5 class="mb-1 fw-bold">List Customer</h5>
                        <small class="text-muted">Daftar seluruh data customer yang terdaftar.</small>
                    </div>

                    <div class="col-md-7 mt-3 mt-md-0">
                        <form action="{{ route('admin.customers.index') }}" method="GET">
                            <div class="input-group search-box">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama, telepon, atau alamat..." value="{{ request('search') }}">

                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-search-line me-1"></i> Cari
                                </button>

                                @if (request('search'))
                                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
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
                                <th>Customer</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th width="16%" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($customers as $index => $customer)
                                <tr>
                                    <td class="text-center text-muted">
                                        {{ $customers->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="customer-avatar">
                                                {{ strtoupper(substr($customer->customer_name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="customer-name">
                                                    {{ $customer->customer_name }}
                                                </div>
                                                <div class="customer-sub">
                                                    Customer ID: #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($customer->phone)
                                            <span class="badge-phone">
                                                <i class="ri-phone-line me-1"></i>
                                                {{ $customer->phone }}
                                            </span>
                                        @else
                                            <span class="text-muted">Belum ada</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="address-text">
                                            @if ($customer->address)
                                                <i class="ri-map-pin-line text-danger me-1"></i>
                                                {{ \Illuminate\Support\Str::limit($customer->address, 80) }}
                                            @else
                                                <span class="text-muted">Belum ada alamat</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.customers.show', $customer->id) }}"
                                            class="btn btn-info btn-sm btn-action text-white" title="Detail">
                                            <i class="ri-eye-line"></i>
                                        </a>

                                        <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                            class="btn btn-warning btn-sm btn-action text-white" title="Edit">
                                            <i class="ri-edit-line"></i>
                                        </a>

                                        <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data customer ini?')">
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
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="ri-user-search-line d-block"></i>

                                            @if (request('search'))
                                                <h5 class="fw-bold mb-1">Customer tidak ditemukan</h5>
                                                <p class="mb-3">
                                                    Tidak ada data customer dengan kata kunci
                                                    <strong>"{{ request('search') }}"</strong>.
                                                </p>

                                                <a href="{{ route('admin.customers.index') }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="ri-refresh-line me-1"></i> Tampilkan Semua
                                                </a>
                                            @else
                                                <h5 class="fw-bold mb-1">Belum ada data customer</h5>
                                                <p class="mb-3">Silakan tambahkan data customer pertama.</p>

                                                <a href="{{ route('admin.customers.create') }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="ri-add-line me-1"></i> Tambah Customer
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

            @if ($customers->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <small class="text-muted">
                            Menampilkan
                            <strong>{{ $customers->firstItem() }}</strong>
                            sampai
                            <strong>{{ $customers->lastItem() }}</strong>
                            dari
                            <strong>{{ $customers->total() }}</strong>
                            data
                        </small>

                        <div>
                            {{ $customers->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection
