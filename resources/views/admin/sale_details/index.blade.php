@extends('layouts.app')

@section('content')
    <style>
        .wrap {
            padding: 24px 0;
        }

        /* HEADER MODERN */
        .header-glass {
            background: linear-gradient(135deg, #0ea5e9, #22c55e);
            color: white;
            padding: 24px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(14, 165, 233, .25);
            margin-bottom: 20px;
        }

        .header-glass h4 {
            font-weight: 800;
            margin-bottom: 4px;
        }

        .header-glass small {
            opacity: .9;
        }

        /* CARD */
        .card-modern {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .06);
        }

        .card-top {
            padding: 18px 20px;
            background: #fff;
            border-bottom: 1px solid #eef2f7;
        }

        /* TABLE */
        .table-modern {
            margin: 0;
        }

        .table-modern thead th {
            font-size: 12px;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #64748b;
            background: #f8fafc;
            border: none;
            padding: 14px;
        }

        .table-modern tbody tr {
            transition: .2s ease;
        }

        .table-modern tbody tr:hover {
            background: #f1f5f9;
            transform: scale(1.005);
        }

        /* BADGE */
        .pill {
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 12px;
        }

        .pill-invoice {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .pill-qty {
            background: #ecfeff;
            color: #0891b2;
        }

        .price {
            font-weight: 600;
            color: #0f172a;
        }

        .subtotal {
            font-weight: 800;
            color: #16a34a;
        }

        .product-name {
            font-weight: 600;
            color: #0f172a;
        }

        /* BUTTON */
        .btn-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* EMPTY */
        .empty {
            padding: 60px 20px;
            text-align: center;
            color: #64748b;
        }

        .empty i {
            font-size: 50px;
            opacity: .6;
        }
    </style>

    <div class="container-fluid wrap">

        {{-- HEADER --}}
        <div class="header-glass d-flex justify-content-between align-items-center">
            <div>
                <h4>{{ $title }}</h4>
                <small>Manajemen detail transaksi berbasis invoice, produk, qty & subtotal</small>
            </div>

            <a href="{{ route('admin.sale-details.create') }}" class="btn btn-light shadow-sm">
                <i class="ri-add-line me-1"></i> Tambah Detail
            </a>
        </div>

        {{-- CARD --}}
        <div class="card card-modern">

            <div class="card-top d-flex justify-content-between align-items-center">
                <div>
                    <strong>Sale Details</strong>
                    <div class="text-muted small">Total data: {{ $details->count() }}</div>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table table-modern align-middle">

                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Produk</th>
                            <th class="text-center">Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($details as $i => $item)
                            <tr>

                                <td class="text-center text-muted">{{ $i + 1 }}</td>

                                <td>
                                    <span class="pill pill-invoice">
                                        {{ $item->sale->invoice_no }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->sale->customer->customer_name ?? '-' }}
                                </td>

                                {{-- FIX: product name (bukan product_id) --}}
                                <td class="product-name">
                                    {{ $item->product_id ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <span class="pill pill-qty">
                                        {{ $item->qty }}
                                    </span>
                                </td>

                                <td class="price">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td class="subtotal">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.sale-details.edit', $item->id) }}"
                                        class="btn btn-warning btn-icon text-white">
                                        <i class="ri-edit-line"></i>
                                    </a>

                                    <form action="{{ route('admin.sale-details.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Hapus data ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-icon">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty">
                                        <i class="ri-inbox-line"></i>
                                        <h5 class="mt-2">Belum ada data</h5>
                                        <p>Silakan tambahkan transaksi penjualan</p>

                                        <a href="{{ route('admin.sale-details.create') }}" class="btn btn-primary btn-sm">
                                            Tambah Data
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
