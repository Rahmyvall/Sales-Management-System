@extends('layouts.app')

@section('content')
    <style>
        .wrap {
            padding: 24px 0;
        }

        /* HEADER */
        .header-modern {
            background: linear-gradient(135deg, #6366f1, #22c55e);
            color: #fff;
            padding: 22px;
            border-radius: 20px;
            margin-bottom: 20px;
            box-shadow: 0 15px 35px rgba(99, 102, 241, .25);
        }

        .header-modern h4 {
            font-weight: 800;
            margin: 0;
        }

        .header-modern small {
            opacity: .9;
        }

        /* CARD */
        .card-modern {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .06);
            overflow: hidden;
        }

        .card-body-modern {
            padding: 24px;
        }

        /* FORM */
        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #475569;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            height: 44px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6366f1;
            box-shadow: none;
        }

        /* BUTTON */
        .btn-modern {
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            box-shadow: 0 10px 25px rgba(99, 102, 241, .25);
        }

        .btn-primary-modern:hover {
            transform: translateY(-1px);
        }
    </style>

    <div class="container-fluid wrap">

        {{-- HEADER --}}
        <div class="header-modern">
            <h4>{{ $title }}</h4>
            <small>Edit detail transaksi penjualan (invoice, produk, qty, price)</small>
        </div>

        {{-- CARD --}}
        <div class="card card-modern">

            <div class="card-body card-body-modern">

                <form action="{{ route('admin.sale-details.update', $detail->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- INVOICE --}}
                        <div class="col-md-4">
                            <label class="form-label">Invoice</label>
                            <select name="sale_id" class="form-select">
                                @foreach ($sales as $sale)
                                    <option value="{{ $sale->id }}"
                                        {{ $detail->sale_id == $sale->id ? 'selected' : '' }}>
                                        {{ $sale->invoice_no }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRODUCT --}}
                        <div class="col-md-4">
                            <label class="form-label">Produk</label>
                            <select name="product_id" class="form-select">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                        {{ $detail->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- QTY --}}
                        <div class="col-md-2">
                            <label class="form-label">Qty</label>
                            <input type="number" name="qty" class="form-control" value="{{ $detail->qty }}"
                                min="1">
                        </div>

                        {{-- PRICE --}}
                        <div class="col-md-2">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" class="form-control" value="{{ $detail->price }}">
                        </div>

                    </div>

                    <hr class="my-4">

                    <button class="btn btn-primary-modern btn-modern text-white">
                        Update Data
                    </button>

                </form>

            </div>

        </div>

    </div>
@endsection
