@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">📊 Report Produk</h2>
                <p class="text-muted mb-0">Ringkasan inventory & performa produk</p>
            </div>
        </div>

        {{-- KPI CARDS --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Produk</div>
                            <div class="fs-3 fw-bold">{{ $totalProduk }}</div>
                        </div>
                        <div class="fs-1">📦</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Stock</div>
                            <div class="fs-3 fw-bold">{{ $totalStock }}</div>
                        </div>
                        <div class="fs-1">📊</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Value</div>
                            <div class="fs-5 fw-bold">
                                Rp {{ number_format($totalValue, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="fs-1">💰</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">

                <form method="GET" action="{{ url()->current() }}" class="row g-3 align-items-center">

                    {{-- SEARCH --}}
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-lg border-0 shadow-sm"
                            placeholder="🔍 Search product code / name">
                    </div>

                    {{-- CATEGORY --}}
                    <div class="col-md-4">
                        <select name="category_id" class="form-select form-select-lg border-0 shadow-sm">
                            <option value="">📁 All Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-2">
                        <select name="status" class="form-select form-select-lg border-0 shadow-sm">
                            <option value="">Status</option>
                            <option value="active" @selected(request('status') == 'active')>Active</option>
                            <option value="inactive" @selected(request('status') == 'inactive')>Inactive</option>
                        </select>
                    </div>

                    {{-- BUTTON --}}
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-lg w-100 shadow-sm">
                            Filter
                        </button>
                    </div>

                </form>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table align-middle table-hover">

                        <thead class="table-light">
                            <tr class="text-muted">
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stock</th>
                                <th>Nilai</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($products as $p)
                                <tr>

                                    <td class="fw-semibold">
                                        {{ $p->product_code }}
                                    </td>

                                    <td>
                                        {{ $p->product_name }}
                                    </td>

                                    {{-- FIX RELASI --}}
                                    <td>
                                        <span class="badge bg-secondary rounded-pill">
                                            {{ $p->category->category_name ?? 'No Category' }}
                                        </span>
                                    </td>

                                    <td>
                                        Rp {{ number_format($p->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="fw-bold">
                                            {{ $p->stock }}
                                        </span>
                                    </td>

                                    <td>
                                        Rp {{ number_format($p->price * $p->stock, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($p->status == 'active')
                                            <span class="badge bg-success rounded-pill">Active</span>
                                        @else
                                            <span class="badge bg-danger rounded-pill">Inactive</span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Tidak ada data produk
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>
@endsection
