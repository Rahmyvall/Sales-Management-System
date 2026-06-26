@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4 px-2">

            <div>
                <h3 class="fw-bold mb-1">Add Product</h3>
                <p class="text-muted mb-0">Tambahkan produk baru ke sistem inventory</p>
            </div>

            <a href="{{ route('admin.products.index') }}" class="btn btn-light border shadow-sm px-4">
                ← Back
            </a>

        </div>

        <!-- FULL WIDTH CARD -->
        <div class="card border-0 shadow-sm rounded-4 mx-2">

            <div class="card-body p-5">

                <form action="{{ route('admin.products.store') }}" method="POST">
                    @csrf

                    <div class="row g-5">

                        <!-- LEFT COLUMN -->
                        <div class="col-lg-6">

                            <h6 class="text-muted mb-3">PRODUCT INFORMATION</h6>

                            <!-- CATEGORY -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Category</label>
                                <select name="category_id" class="form-select form-select-lg shadow-sm border-0" required>
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">
                                            {{ $cat->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- PRODUCT NAME -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Product Name</label>
                                <input type="text" name="product_name"
                                    class="form-control form-control-lg shadow-sm border-0" placeholder="Enter product name"
                                    required>
                            </div>

                            <!-- DESCRIPTION -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Description</label>
                                <textarea name="description" rows="6" class="form-control form-control-lg shadow-sm border-0"
                                    placeholder="Optional description..."></textarea>
                            </div>

                        </div>

                        <!-- RIGHT COLUMN -->
                        <div class="col-lg-6">

                            <h6 class="text-muted mb-3">STOCK & PRICING</h6>

                            <!-- PRICE -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Price</label>
                                <input type="number" name="price" class="form-control form-control-lg shadow-sm border-0"
                                    placeholder="0" required>
                            </div>

                            <!-- STOCK -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Stock</label>
                                <input type="number" name="stock" class="form-control form-control-lg shadow-sm border-0"
                                    placeholder="0" required>
                            </div>

                            <!-- PREVIEW BOX -->
                            <div class="p-4 bg-light rounded-4 border">
                                <h6 class="mb-2">Preview Info</h6>
                                <small class="text-muted">
                                    Pastikan data sudah benar sebelum disimpan.
                                </small>
                            </div>

                        </div>

                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="d-flex justify-content-end gap-2 mt-5">

                        <button type="reset" class="btn btn-light border px-4 py-2">
                            Reset
                        </button>

                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            Save Product
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
