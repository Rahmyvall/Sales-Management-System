@extends('layouts.app')

@section('title', 'Edit Penjualan')

@section('content')
    <style>
        .sale-form-page .page-heading {
            background: linear-gradient(135deg, #f59e0b, #0ea5e9);
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.18);
        }

        .sale-form-page .page-heading h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .sale-form-page .page-heading p {
            margin-bottom: 0;
            opacity: .9;
        }

        .sale-form-page .main-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .sale-form-page .card-header-custom {
            background: #fff;
            padding: 20px 22px;
            border-bottom: 1px solid #eef2f7;
        }

        .sale-form-page .form-label {
            font-weight: 600;
            color: #334155;
        }

        .sale-form-page .form-control,
        .sale-form-page .form-select {
            border-radius: 12px;
            height: 44px;
            border-color: #e5e7eb;
        }

        .sale-form-page .btn-custom {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .sale-form-page .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            color: #475569;
        }
    </style>

    <div class="container-fluid sale-form-page">

        {{-- Header --}}
        <div class="page-heading">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4>Edit Penjualan</h4>
                    <p>Perbarui data transaksi penjualan yang sudah tersimpan.</p>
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
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>

        {{-- Alert Error --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="ri-error-warning-line me-1"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Validation Error --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <strong>Terjadi kesalahan.</strong>
                <div class="mt-2">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="card main-card">
            <div class="card-header-custom">
                <h5 class="mb-1 fw-bold">Form Edit Penjualan</h5>
                <small class="text-muted">Edit data invoice, customer, tanggal, dan total transaksi.</small>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.sales.update', $sale->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- Invoice --}}
                        <div class="col-md-6 mb-3">
                            <label for="invoice_no" class="form-label">
                                Nomor Invoice <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="invoice_no" id="invoice_no"
                                class="form-control @error('invoice_no') is-invalid @enderror"
                                value="{{ old('invoice_no', $sale->invoice_no) }}" placeholder="Masukkan nomor invoice">

                            @error('invoice_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Customer --}}
                        <div class="col-md-6 mb-3">
                            <label for="customer_id" class="form-label">
                                Customer <span class="text-danger">*</span>
                            </label>
                            <select name="customer_id" id="customer_id"
                                class="form-select @error('customer_id') is-invalid @enderror">
                                <option value="">-- Pilih Customer --</option>

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->customer_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal --}}
                        <div class="col-md-6 mb-3">
                            <label for="sale_date" class="form-label">
                                Tanggal Penjualan <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="sale_date" id="sale_date"
                                class="form-control @error('sale_date') is-invalid @enderror"
                                value="{{ old('sale_date', \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d')) }}">

                            @error('sale_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Total --}}
                        <div class="col-md-6 mb-3">
                            <label for="total" class="form-label">
                                Total Penjualan <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="total" id="total"
                                class="form-control @error('total') is-invalid @enderror"
                                value="{{ old('total', $sale->total) }}" placeholder="Contoh: 150000" min="0"
                                step="0.01">

                            @error('total')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="info-box mb-4">
                        <div>
                            <i class="ri-user-settings-line me-1"></i>
                            User/Kasir:
                            <strong>{{ $sale->user->name ?? 'User tidak ditemukan' }}</strong>
                        </div>
                        <div class="mt-1">
                            <i class="ri-time-line me-1"></i>
                            Dibuat pada:
                            <strong>{{ $sale->created_at ? $sale->created_at->format('d/m/Y H:i') : '-' }}</strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-custom">
                            <i class="ri-close-line me-1"></i> Batal
                        </a>

                        <button type="submit" class="btn btn-warning text-white btn-custom">
                            <i class="ri-save-line me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
