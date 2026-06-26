@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        <!-- HEADER MODERN -->
        <div class="p-4 mb-4 rounded-4 text-white" style="background: linear-gradient(135deg,#4f46e5,#06b6d4);">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="mb-1 fw-bold">Category Management</h3>
                    <small class="opacity-75">Kelola kategori produk dengan lebih mudah</small>
                </div>

                <div class="d-flex gap-2">

                    <form method="GET" class="position-relative">
                        <input type="text" name="search" class="form-control form-control-sm rounded-pill ps-4"
                            placeholder="Search category...">
                    </form>

                    <a href="{{ route('admin.categories.create') }}"
                        class="btn btn-light btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa fa-plus me-1"></i> New Category
                    </a>

                </div>

            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="bg-light">
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-4">#</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($categories as $i => $category)
                            <tr class="table-hover-row">

                                <!-- NO -->
                                <td class="ps-4 text-muted fw-semibold">
                                    {{ $categories->firstItem() + $i }}
                                </td>

                                <!-- CATEGORY -->
                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="avatar-circle">
                                            {{ strtoupper(substr($category->category_name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ $category->category_name }}
                                            </div>
                                            <span class="badge-soft">Active</span>
                                        </div>

                                    </div>
                                </td>

                                <!-- DESCRIPTION -->
                                <td class="text-muted small">
                                    {{ $category->description ?? 'No description available' }}
                                </td>

                                <!-- ACTION -->
                                <td class="text-center pe-4">

                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="btn btn-icon btn-sm btn-outline-primary">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-icon btn-sm btn-outline-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-5">

                                    <div class="py-4">
                                        <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
                                        <h6 class="fw-bold">No Category Found</h6>
                                        <small class="text-muted">Start by adding your first category</small>

                                        <div class="mt-3">
                                            <a href="{{ route('admin.categories.create') }}"
                                                class="btn btn-primary btn-sm rounded-pill">
                                                Add Category
                                            </a>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER PAGINATION -->
            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">

                <small class="text-muted">
                    Showing {{ $categories->firstItem() }} - {{ $categories->lastItem() }}
                    of {{ $categories->total() }}
                </small>

                <div class="pagination-modern">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>

    <!-- STYLE MODERN -->
    <style>
        .table-hover-row {
            transition: all .2s ease;
        }

        .table-hover-row:hover {
            background: #f9fafb;
            transform: translateY(-1px);
        }

        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .badge-soft {
            font-size: 11px;
            padding: 2px 10px;
            border-radius: 20px;
            background: #eef2ff;
            color: #4f46e5;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .pagination-modern .page-link {
            border-radius: 10px !important;
            margin: 0 2px;
        }
    </style>
@endsection
