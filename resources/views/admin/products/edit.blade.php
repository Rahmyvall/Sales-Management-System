@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4 px-2">

            <div>
                <h3 class="fw-bold mb-1">Edit Product</h3>
                <p class="text-muted mb-0">Perbarui data produk yang sudah ada</p>
            </div>

            <a href="{{ route('admin.products.index') }}" class="btn btn-light border shadow-sm px-4">
                ← Back
            </a>

        </div>

        <!-- CARD -->
        <div class="card border-0 shadow-sm rounded-4 mx-2">

            <div class="card-body p-5">

                <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-5">

                        <!-- LEFT COLUMN -->
                        <div class="col-lg-6">

                            <h6 class="text-muted mb-3">PRODUCT DATA</h6>

                            <!-- CATEGORY -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Category</label>
                                <select name="category_id" class="form-select form-select-lg shadow-sm border-0">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- PRODUCT CODE -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Product Code</label>
                                <input type="text" name="product_code" value="{{ $product->product_code }}"
                                    class="form-control form-control-lg shadow-sm border-0">
                            </div>

                            <!-- PRODUCT NAME -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Product Name</label>
                                <input type="text" name="product_name" value="{{ $product->product_name }}"
                                    class="form-control form-control-lg shadow-sm border-0">
                            </div>

                        </div>

                        <!-- RIGHT COLUMN -->
                        <div class="col-lg-6">

                            <h6 class="text-muted mb-3">STOCK & PRICING</h6>

                            <!-- PRICE -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Price</label>
                                <input type="number" name="price" value="{{ $product->price }}"
                                    class="form-control form-control-lg shadow-sm border-0">
                            </div>

                            <!-- STOCK -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Stock</label>
                                <input type="number" name="stock" value="{{ $product->stock }}"
                                    class="form-control form-control-lg shadow-sm border-0">
                            </div>

                            <!-- INFO BOX -->
                            <div class="p-4 bg-light border rounded-4">
                                <h6 class="mb-1">Update Notice</h6>
                                <small class="text-muted">
                                    Pastikan perubahan data sudah sesuai sebelum menyimpan.
                                </small>
                            </div>

                        </div>

                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="d-flex justify-content-end gap-2 mt-5">

                        <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-4 py-2">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            Update Product
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
