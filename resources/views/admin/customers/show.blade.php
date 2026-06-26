@extends('layouts.app')

@section('title', 'Detail Customer')

@section('content')
    <style>
        .customer-detail-page {
            --primary: #2563eb;
            --secondary: #06b6d4;
            --dark: #0f172a;
            --muted: #64748b;
            --soft: #f8fafc;
            --border: #e5e7eb;
        }

        .customer-detail-page .hero-card {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 28px;
            color: #fff;
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, .28), transparent 30%),
                linear-gradient(135deg, #1d4ed8, #0891b2);
            box-shadow: 0 18px 38px rgba(37, 99, 235, 0.22);
            margin-bottom: 22px;
        }

        .customer-detail-page .hero-card::after {
            content: "";
            position: absolute;
            right: -80px;
            bottom: -80px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
        }

        .customer-detail-page .hero-title {
            position: relative;
            z-index: 2;
        }

        .customer-detail-page .hero-title h4 {
            color: #fff;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .customer-detail-page .hero-title p {
            margin-bottom: 0;
            opacity: .92;
        }

        .customer-detail-page .btn-modern {
            border-radius: 14px;
            padding: 10px 16px;
            font-weight: 700;
            border: 0;
            box-shadow: none;
        }

        .customer-detail-page .breadcrumb a {
            color: var(--primary);
            font-weight: 600;
        }

        .customer-detail-page .profile-card,
        .customer-detail-page .info-card,
        .customer-detail-page .action-card {
            border: 0;
            border-radius: 22px;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .customer-detail-page .profile-top {
            background: linear-gradient(180deg, #f8fafc, #ffffff);
            padding: 32px 24px;
            text-align: center;
            border-bottom: 1px solid #eef2f7;
        }

        .customer-detail-page .avatar-lg {
            width: 104px;
            height: 104px;
            border-radius: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 42px;
            font-weight: 900;
            background: linear-gradient(135deg, #2563eb, #22c55e);
            box-shadow: 0 14px 30px rgba(37, 99, 235, .25);
            margin-bottom: 16px;
        }

        .customer-detail-page .customer-name {
            color: var(--dark);
            font-weight: 800;
            margin-bottom: 6px;
        }

        .customer-detail-page .customer-id {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: #2563eb;
            font-weight: 700;
            font-size: 13px;
        }

        .customer-detail-page .profile-meta {
            padding: 20px 24px;
        }

        .customer-detail-page .meta-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px dashed #e5e7eb;
        }

        .customer-detail-page .meta-row:last-child {
            border-bottom: 0;
        }

        .customer-detail-page .meta-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 20px;
        }

        .customer-detail-page .icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .customer-detail-page .icon-green {
            background: #ecfdf5;
            color: #16a34a;
        }

        .customer-detail-page .icon-orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .customer-detail-page .meta-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 2px;
        }

        .customer-detail-page .meta-value {
            color: var(--dark);
            font-weight: 700;
            word-break: break-word;
        }

        .customer-detail-page .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid #eef2f7;
            background: #fff;
        }

        .customer-detail-page .section-header h5 {
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 3px;
        }

        .customer-detail-page .section-header small {
            color: var(--muted);
        }

        .customer-detail-page .detail-grid {
            padding: 24px;
        }

        .customer-detail-page .detail-item {
            border: 1px solid #eef2f7;
            border-radius: 18px;
            padding: 18px;
            height: 100%;
            background: #fff;
            transition: .2s ease;
        }

        .customer-detail-page .detail-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        }

        .customer-detail-page .detail-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .35px;
            margin-bottom: 10px;
        }

        .customer-detail-page .detail-value {
            color: var(--dark);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .customer-detail-page .empty-text {
            color: #94a3b8;
            font-weight: 600;
        }

        .customer-detail-page .action-card .card-body {
            padding: 22px;
        }

        .customer-detail-page .action-btn {
            width: 100%;
            border-radius: 14px;
            padding: 11px 14px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .customer-detail-page .danger-zone {
            background: #fff1f2;
            border: 1px solid #ffe4e6;
            border-radius: 16px;
            padding: 14px;
            margin-top: 12px;
        }

        .customer-detail-page .danger-zone small {
            color: #be123c;
            display: block;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .customer-detail-page .hero-card {
                padding: 22px;
                border-radius: 20px;
            }

            .customer-detail-page .hero-action {
                margin-top: 16px;
                text-align: left !important;
            }

            .customer-detail-page .btn-modern {
                width: 100%;
            }
        }
    </style>

    <div class="container-fluid customer-detail-page">

        {{-- Hero Header --}}
        <div class="hero-card">
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <div class="col-md-8 hero-title">
                    <h4>Detail Customer</h4>
                    <p>Informasi lengkap customer, kontak, alamat, dan riwayat data.</p>
                </div>

                <div class="col-md-4 text-md-end hero-action">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light btn-modern">
                        <i class="ri-arrow-left-line me-1"></i> Kembali ke Data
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
                    <li class="breadcrumb-item active">Detail Customer</li>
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
            {{-- Left Profile --}}
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="card profile-card">
                    <div class="profile-top">
                        <div class="avatar-lg">
                            {{ strtoupper(substr($customer->customer_name, 0, 1)) }}
                        </div>

                        <h4 class="customer-name">{{ $customer->customer_name }}</h4>

                        <span class="customer-id">
                            <i class="ri-hashtag"></i>
                            Customer ID {{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <div class="profile-meta">
                        <div class="meta-row">
                            <div class="meta-icon icon-blue">
                                <i class="ri-user-3-line"></i>
                            </div>
                            <div>
                                <div class="meta-label">Nama Customer</div>
                                <div class="meta-value">{{ $customer->customer_name }}</div>
                            </div>
                        </div>

                        <div class="meta-row">
                            <div class="meta-icon icon-green">
                                <i class="ri-phone-line"></i>
                            </div>
                            <div>
                                <div class="meta-label">Nomor Telepon</div>
                                <div class="meta-value">
                                    {{ $customer->phone ?? 'Belum ada nomor telepon' }}
                                </div>
                            </div>
                        </div>

                        <div class="meta-row">
                            <div class="meta-icon icon-orange">
                                <i class="ri-map-pin-line"></i>
                            </div>
                            <div>
                                <div class="meta-label">Alamat</div>
                                <div class="meta-value">
                                    {{ $customer->address ?? 'Belum ada alamat' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Card --}}
                <div class="card action-card mt-4">
                    <div class="section-header">
                        <h5>Aksi Customer</h5>
                        <small>Pilih aksi untuk mengelola data customer.</small>
                    </div>

                    <div class="card-body">
                        <a href="{{ route('admin.customers.edit', $customer->id) }}"
                            class="btn btn-warning text-white action-btn">
                            <i class="ri-edit-line me-1"></i> Edit Customer
                        </a>

                        @if ($customer->phone)
                            <a href="tel:{{ $customer->phone }}" class="btn btn-info text-white action-btn">
                                <i class="ri-phone-line me-1"></i> Hubungi Customer
                            </a>

                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank"
                                class="btn btn-success action-btn">
                                <i class="ri-whatsapp-line me-1"></i> WhatsApp
                            </a>
                        @endif

                        <a href="{{ route('admin.customers.index') }}" class="btn btn-light action-btn">
                            <i class="ri-arrow-left-line me-1"></i> Kembali
                        </a>

                        <div class="danger-zone">
                            <small>
                                <strong>Zona Hapus.</strong> Data yang dihapus tidak dapat dikembalikan.
                            </small>

                            <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data customer ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger action-btn mb-0">
                                    <i class="ri-delete-bin-line me-1"></i> Hapus Customer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Detail --}}
            <div class="col-xl-8 col-lg-7 mb-4">
                <div class="card info-card">
                    <div class="section-header">
                        <h5>Informasi Customer</h5>
                        <small>Detail data utama customer yang tersimpan di sistem.</small>
                    </div>

                    <div class="detail-grid">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="ri-user-line text-primary"></i>
                                        Nama Customer
                                    </div>

                                    <p class="detail-value">
                                        {{ $customer->customer_name }}
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="ri-phone-line text-success"></i>
                                        Nomor Telepon
                                    </div>

                                    <p class="detail-value">
                                        @if ($customer->phone)
                                            {{ $customer->phone }}
                                        @else
                                            <span class="empty-text">Belum ada nomor telepon</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="ri-map-pin-line text-danger"></i>
                                        Alamat Customer
                                    </div>

                                    <p class="detail-value">
                                        @if ($customer->address)
                                            {{ $customer->address }}
                                        @else
                                            <span class="empty-text">Belum ada alamat</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="ri-calendar-check-line text-info"></i>
                                        Tanggal Dibuat
                                    </div>

                                    <p class="detail-value">
                                        {{ $customer->created_at ? $customer->created_at->format('d M Y, H:i') : '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="ri-time-line text-warning"></i>
                                        Terakhir Diperbarui
                                    </div>

                                    <p class="detail-value">
                                        {{ $customer->updated_at ? $customer->updated_at->format('d M Y, H:i') : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Summary Card --}}
                <div class="card info-card mt-4">
                    <div class="section-header">
                        <h5>Ringkasan Data</h5>
                        <small>Status kelengkapan informasi customer.</small>
                    </div>

                    <div class="detail-grid">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="detail-item text-center">
                                    <div class="mb-2">
                                        <i class="ri-user-3-line fs-2 text-primary"></i>
                                    </div>
                                    <div class="detail-label justify-content-center">
                                        Nama
                                    </div>
                                    <p class="detail-value text-success">Tersedia</p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-item text-center">
                                    <div class="mb-2">
                                        <i
                                            class="ri-phone-line fs-2 {{ $customer->phone ? 'text-success' : 'text-muted' }}"></i>
                                    </div>
                                    <div class="detail-label justify-content-center">
                                        Telepon
                                    </div>
                                    <p class="detail-value {{ $customer->phone ? 'text-success' : 'empty-text' }}">
                                        {{ $customer->phone ? 'Tersedia' : 'Kosong' }}
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-item text-center">
                                    <div class="mb-2">
                                        <i
                                            class="ri-map-pin-line fs-2 {{ $customer->address ? 'text-danger' : 'text-muted' }}"></i>
                                    </div>
                                    <div class="detail-label justify-content-center">
                                        Alamat
                                    </div>
                                    <p class="detail-value {{ $customer->address ? 'text-success' : 'empty-text' }}">
                                        {{ $customer->address ? 'Tersedia' : 'Kosong' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-light btn-modern">
                                <i class="ri-arrow-left-line me-1"></i> Kembali
                            </a>

                            <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                class="btn btn-primary btn-modern">
                                <i class="ri-edit-line me-1"></i> Edit Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
