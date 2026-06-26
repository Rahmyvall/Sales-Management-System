@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        <!-- HEADER MODERN -->
        <div class="p-4 mb-4 rounded-4 text-white" style="background: linear-gradient(135deg,#6366f1,#06b6d4);">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="mb-1 fw-bold">Create Category</h3>
                    <small class="opacity-75">Tambahkan kategori produk baru ke sistem</small>
                </div>

                <a href="{{ route('admin.categories.index') }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm">
                    <i class="fa fa-arrow-left me-1"></i> Back
                </a>

            </div>

        </div>

        <!-- FORM CARD -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

            <div class="card-body p-4">

                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="row g-4">

                        <!-- CATEGORY NAME -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">
                                Category Name
                            </label>

                            <input type="text" name="category_name" class="form-control form-control-lg rounded-3"
                                placeholder="e.g. Food, Beverage" required>

                            <small class="text-muted">Nama kategori harus unik dan jelas</small>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">
                                Description
                            </label>

                            <input type="text" name="description" class="form-control form-control-lg rounded-3"
                                placeholder="Optional description">

                            <small class="text-muted">Penjelasan singkat kategori</small>
                        </div>

                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="d-flex justify-content-end mt-4 gap-2">

                        <a href="{{ route('admin.categories.index') }}" class="btn btn-light border rounded-pill px-4">
                            Cancel
                        </a>

                        <button class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="fa fa-save me-1"></i> Save Category
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- STYLE MODERN -->
    <style>
        .form-control {
            border: 1px solid #e5e7eb;
            transition: all .2s ease;
        }

        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .15);
        }

        .card {
            backdrop-filter: blur(10px);
        }
    </style>
@endsection
