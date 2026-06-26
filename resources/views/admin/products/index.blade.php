@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-start mb-4 px-2">

            <div>
                <h3 class="fw-bold mb-1">Products</h3>
                <p class="text-muted mb-0">Kelola data produk dengan lebih cepat dan efisien</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-4 shadow-sm rounded-3">
                + Add Product
            </a>

        </div>

        <!-- FILTER -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 mx-2">
            <div class="card-body p-4">

                <form method="GET" class="row g-3 align-items-center">

                    <div class="col-lg-5">
                        <input type="text" name="search" class="form-control form-control-lg border-0 shadow-sm"
                            placeholder="Search product..." value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-4">
                        <select name="category_id" class="form-select form-select-lg border-0 shadow-sm">
                            <option value="">All Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <button class="btn btn-success btn-lg w-100 shadow-sm rounded-3">
                            Filter Data
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card border-0 shadow-sm rounded-4 mx-2">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <!-- HEADER -->
                        <thead class="bg-light">
                            <tr class="text-muted small">
                                <th class="ps-4">Kode</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($products as $product)
                                <tr class="border-top">

                                    <!-- CODE -->
                                    <td class="ps-4">
                                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                            {{ $product->product_code }}
                                        </span>
                                    </td>

                                    <!-- NAME -->
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $product->product_name }}
                                        </div>
                                    </td>

                                    <!-- CATEGORY -->
                                    <td class="text-muted">
                                        {{ $product->category->category_name ?? '-' }}
                                    </td>

                                    <!-- PRICE -->
                                    <td>
                                        <span class="fw-semibold text-dark">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <!-- STOCK -->
                                    <td>
                                        <span class="text-muted">
                                            {{ $product->stock }}
                                        </span>
                                    </td>

                                    <!-- STATUS -->
                                    <td>
                                        @if ($product->stock <= 0)
                                            <span class="badge rounded-pill bg-danger px-3 py-2">
                                                Habis
                                            </span>
                                        @elseif($product->stock <= 10)
                                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                                Menipis
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-success px-3 py-2">
                                                Tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <!-- ACTION -->
                                    <td class="text-center pe-4">

                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary rounded-3 me-1">
                                            ✏️
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger rounded-3"
                                                onclick="return confirm('Delete product?')">
                                                🗑
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="py-4">
                                            <h6 class="mb-1 text-muted">No products found</h6>
                                            <small class="text-muted">
                                                Coba ubah filter atau tambahkan produk baru
                                            </small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-end mt-3 px-2">
            {{ $products->links() }}
        </div>

    </div>
@endsection
