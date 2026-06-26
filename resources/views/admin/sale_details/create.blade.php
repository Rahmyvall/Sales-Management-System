@extends('layouts.app')

@section('content')
    <style>
        .wrap {
            padding: 20px 0;
        }

        .card-modern {
            border: none;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .06);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #0ea5e9, #22c55e);
            color: #fff;
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 20px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            height: 44px;
        }

        .subtotal-box {
            background: #ecfdf5;
            font-weight: 700;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .btn-modern {
            border-radius: 12px;
            padding: 10px 16px;
        }
    </style>

    <div class="container-fluid wrap">

        {{-- HEADER --}}
        <div class="header">
            <h4 class="mb-0">{{ $title }}</h4>
            <small>Tambah detail transaksi penjualan</small>
        </div>

        {{-- CARD --}}
        <div class="card card-modern">
            <div class="card-body">

                <form action="{{ route('admin.sale-details.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        {{-- INVOICE --}}
                        <div class="col-md-4">
                            <label class="form-label">Invoice</label>
                            <select name="sale_id" class="form-select" required>
                                <option value="">-- Pilih Invoice --</option>
                                @foreach ($sales as $sale)
                                    <option value="{{ $sale->id }}">
                                        {{ $sale->invoice_no }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRODUCT --}}
                        <div class="col-md-4">
                            <label class="form-label">Produk</label>
                            <select name="product_id" id="product" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>

                                {{-- FIX: product_name --}}
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- QTY --}}
                        <div class="col-md-2">
                            <label class="form-label">Qty</label>
                            <input type="number" name="qty" id="qty" class="form-control" value="1"
                                min="1">
                        </div>

                        {{-- PRICE --}}
                        <div class="col-md-2">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" id="price" class="form-control">
                        </div>

                        {{-- SUBTOTAL --}}
                        <div class="col-md-4">
                            <label class="form-label">Subtotal</label>
                            <input type="text" id="subtotal" class="form-control subtotal-box" readonly>
                        </div>

                    </div>

                    <hr class="my-4">

                    <button class="btn btn-success btn-modern text-white">
                        Simpan Data
                    </button>

                </form>

            </div>
        </div>

    </div>

    {{-- JS AUTO HITUNG --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            let product = document.getElementById('product');
            let qty = document.getElementById('qty');
            let price = document.getElementById('price');
            let subtotal = document.getElementById('subtotal');

            function calc() {
                let q = parseInt(qty.value || 0);
                let p = parseFloat(price.value || 0);
                subtotal.value = (q * p).toLocaleString('id-ID');
            }

            product.addEventListener('change', function() {
                let selected = this.options[this.selectedIndex];
                price.value = selected.dataset.price || 0;
                calc();
            });

            qty.addEventListener('input', calc);
            price.addEventListener('input', calc);

        });
    </script>
@endsection
