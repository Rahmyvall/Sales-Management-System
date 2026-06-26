<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleDetailController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $title = 'Data Detail Penjualan';

        $details = SaleDetail::with([
                'sale.customer',
                'sale.user',
                'product'
            ])
            ->orderBy('id', 'DESC')
            ->get();

        return view('admin.sale_details.index', compact('title', 'details'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $title = 'Tambah Detail Penjualan';

        $sales = Sale::orderBy('id', 'DESC')->get();

        // FIX PENTING: product_name (BUKAN name)
        $products = Product::orderBy('product_name', 'ASC')->get();

        return view('admin.sale_details.create', compact('title', 'sales', 'products'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'sale_id'    => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $qty = (int) $request->qty;
        $price = (float) $request->price;

        $subtotal = $qty * $price;

        SaleDetail::create([
            'sale_id'    => $request->sale_id,
            'product_id' => $request->product_id,
            'qty'        => $qty,
            'price'      => $price,
            'subtotal'   => $subtotal,
        ]);

        $this->updateSaleTotal($request->sale_id);

        return redirect()
            ->route('admin.sale-details.index')
            ->with('success', 'Detail penjualan berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $title = 'Edit Detail Penjualan';

        $detail = SaleDetail::with(['sale', 'product'])->findOrFail($id);

        $sales = Sale::orderBy('id', 'DESC')->get();

        // FIX PENTING
        $products = Product::orderBy('product_name', 'ASC')->get();

        return view('admin.sale_details.edit', compact('title', 'detail', 'sales', 'products'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'sale_id'    => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $detail = SaleDetail::findOrFail($id);

        $oldSaleId = $detail->sale_id;

        $qty = (int) $request->qty;
        $price = (float) $request->price;

        $subtotal = $qty * $price;

        $detail->update([
            'sale_id'    => $request->sale_id,
            'product_id' => $request->product_id,
            'qty'        => $qty,
            'price'      => $price,
            'subtotal'   => $subtotal,
        ]);

        // update 2 sisi jika pindah invoice
        $this->updateSaleTotal($oldSaleId);
        $this->updateSaleTotal($request->sale_id);

        return redirect()
            ->route('admin.sale-details.index')
            ->with('success', 'Detail penjualan berhasil diupdate.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $detail = SaleDetail::findOrFail($id);

        $saleId = $detail->sale_id;

        $detail->delete();

        $this->updateSaleTotal($saleId);

        return redirect()
            ->route('admin.sale-details.index')
            ->with('success', 'Detail penjualan berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TOTAL SALES
    |--------------------------------------------------------------------------
    */
    private function updateSaleTotal($saleId)
    {
        $sale = Sale::with('details')->find($saleId);

        if (!$sale) return;

        $total = $sale->details->sum(function ($item) {
            return $item->subtotal ?? 0;
        });

        $sale->update([
            'total' => $total
        ]);
    }
}