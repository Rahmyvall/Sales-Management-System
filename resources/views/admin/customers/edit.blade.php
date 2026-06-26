@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <style>
        .customer-form-page .page-heading {
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
        }

        .customer-form-page .page-heading h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .customer-form-page .page-heading p {
            margin-bottom: 0;
            opacity: .9;
        }

        .customer-form-page .main-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .customer-form-page .card-header-custom {
            background: #fff;
            padding: 20px 22px;
            border-bottom: 1px solid #eef2f7;
        }

        .customer-form-page .form-control {
            border-radius: 12px;
            min-height: 45px;
            border-color: #e5e7eb;
        }

        .customer-form-page textarea.form-control {
            min-height: 120px;
        }

        .customer-form-page .form-label {
            font-weight: 600;
            color: #334155;
        }

        .customer-form-page .btn-custom {
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
        }
    </style>

    <div class="container-fluid customer-form-page">

        {{-- Header --}}
        <div class="page-heading">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4>Edit Customer</h4>
                    <p>Perbarui data customer yang sudah terdaftar.</p>
                </div>

                <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light btn-custom">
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
                        <a href="{{ route('admin.customers.index') }}">Customer</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>

        {{-- Alert Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <strong>Periksa kembali data yang diisi.</strong>
                <div class="mt-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Card Form --}}
        <div class="card main-card">
            <div class="card-header-custom">
                <h5 class="mb-1 fw-bold">Form Edit Customer</h5>
                <small class="text-muted">
                    Customer ID: #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                </small>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="customer_name" class="form-label">
                                Nama Customer <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="customer_name" id="customer_name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                value="{{ old('customer_name', $customer->customer_name) }}"
                                placeholder="Masukkan nama customer" required>

                            @error('customer_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">
                                Nomor Telepon
                            </label>

                            <input type="text" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $customer->phone) }}" placeholder="Contoh: 081234567890">

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">
                                Alamat
                            </label>

                            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror"
                                placeholder="Masukkan alamat customer">{{ old('address', $customer->address) }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-light btn-custom">
                            Batal
                        </a>

                        <a href="{{ route('admin.customers.show', $customer->id) }}"
                            class="btn btn-info btn-custom text-white">
                            <i class="ri-eye-line me-1"></i> Detail
                        </a>

                        <button type="submit" class="btn btn-primary btn-custom">
                            <i class="ri-save-line me-1"></i> Update Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
