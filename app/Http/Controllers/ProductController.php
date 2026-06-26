<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('product_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'title'      => 'Data Produk',
            'products'   => $products,
            'categories' => Category::all(),
        ]);
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return view('admin.products.create', [
            'title'      => 'Tambah Produk',
            'categories' => Category::all(),
        ]);
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            Product::create([
                'category_id'  => $request->category_id,
                'product_code' => $this->generateProductCode(),
                'product_name' => $request->product_name,
                'price'        => $request->price,
                'stock'        => $request->stock,
                'description'  => $request->description,
                'status'       => 'active',
            ]);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // =========================
    // SHOW (OK UNTUK RESOURCE)
    // =========================
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('admin.products.show', [
            'title'   => 'Detail Produk',
            'product' => $product
        ]);
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        return view('admin.products.edit', [
            'title'      => 'Edit Produk',
            'product'    => Product::findOrFail($id),
            'categories' => Category::all(),
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
        ]);

        $product->update($request->only([
            'category_id',
            'product_name',
            'price',
            'stock',
            'description'
        ]));

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return back()->with('success', 'Produk berhasil dihapus');
    }

    // =========================
    // CODE GENERATOR
    // =========================
    private function generateProductCode()
    {
        return DB::transaction(function () {

            $last = Product::lockForUpdate()->orderBy('id', 'desc')->first();

            if (!$last) {
                return 'PRD-000001';
            }

            $number = (int) str_replace('PRD-', '', $last->product_code ?? 'PRD-000000');
            $next   = $number + 1;

            return 'PRD-' . str_pad($next, 6, '0', STR_PAD_LEFT);
        });
    }

    // =========================
    // REPORT
    // =========================
    public function report(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('product_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->get();

        return view('admin.products.report', [
            'title'       => 'Report Produk',
            'products'    => $products,
            'categories'  => Category::all(),
            'totalProduk' => $products->count(),
            'totalStock'  => $products->sum('stock'),
            'totalValue'  => $products->sum(fn ($p) => $p->price * $p->stock),
        ]);
    }
}