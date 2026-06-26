<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    /**
     * Menampilkan daftar penjualan
     */
    public function index(Request $request)
    {
        $title = 'Data Penjualan';
        $search = $request->input('search');

        $sales = Sale::with(['customer', 'user'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_no', 'LIKE', '%' . $search . '%')
                        ->orWhere('sale_date', 'LIKE', '%' . $search . '%')
                        ->orWhere('total', 'LIKE', '%' . $search . '%')
                        ->orWhereHas('customer', function ($customer) use ($search) {
                            $customer->where('customer_name', 'LIKE', '%' . $search . '%')
                                ->orWhere('phone', 'LIKE', '%' . $search . '%');
                        })
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'LIKE', '%' . $search . '%');
                        });
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();

        return view('admin.sales.index', compact('title', 'sales', 'search'));
    }

    /**
     * Menampilkan form tambah penjualan
     */
    public function create()
    {
        $title = 'Tambah Penjualan';

        $customers = Customer::orderBy('customer_name', 'ASC')->get();

        return view('admin.sales.create', compact('title', 'customers'));
    }

    /**
     * Menyimpan data penjualan
     */
    public function store(Request $request)
    {
        $request->validate([
            'invoice_no'  => 'nullable|string|max:100|unique:sales,invoice_no',
            'customer_id' => 'required|exists:customers,id',
            'sale_date'   => 'required|date',
            'total'       => 'required|numeric|min:0',
        ], [
            'invoice_no.unique'   => 'Nomor invoice sudah digunakan.',
            'invoice_no.max'      => 'Nomor invoice maksimal 100 karakter.',
            'customer_id.required'=> 'Customer wajib dipilih.',
            'customer_id.exists'  => 'Customer tidak ditemukan.',
            'sale_date.required'  => 'Tanggal penjualan wajib diisi.',
            'sale_date.date'      => 'Format tanggal penjualan tidak valid.',
            'total.required'      => 'Total penjualan wajib diisi.',
            'total.numeric'       => 'Total penjualan harus berupa angka.',
            'total.min'           => 'Total penjualan tidak boleh kurang dari 0.',
        ]);

        Sale::create([
            'invoice_no'  => $request->invoice_no ?? $this->generateInvoiceNo(),
            'customer_id' => $request->customer_id,
            'user_id'     => Auth::id(),
            'sale_date'   => $request->sale_date,
            'total'       => $request->total,
        ]);

        return redirect()
            ->route('admin.sales.index')
            ->with('success', 'Data penjualan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail penjualan
     */
    public function show($id)
    {
        $title = 'Detail Penjualan';

        $sale = Sale::with(['customer', 'user'])->findOrFail($id);

        return view('admin.sales.show', compact('title', 'sale'));
    }

    /**
     * Menampilkan form edit penjualan
     */
    public function edit($id)
    {
        $title = 'Edit Penjualan';

        $sale = Sale::findOrFail($id);
        $customers = Customer::orderBy('customer_name', 'ASC')->get();

        return view('admin.sales.edit', compact('title', 'sale', 'customers'));
    }

    /**
     * Memperbarui data penjualan
     */
    public function update(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);

        $request->validate([
            'invoice_no' => [
                'required',
                'string',
                'max:100',
                Rule::unique('sales', 'invoice_no')->ignore($sale->id),
            ],
            'customer_id' => 'required|exists:customers,id',
            'sale_date'   => 'required|date',
            'total'       => 'required|numeric|min:0',
        ], [
            'invoice_no.required' => 'Nomor invoice wajib diisi.',
            'invoice_no.unique'   => 'Nomor invoice sudah digunakan.',
            'invoice_no.max'      => 'Nomor invoice maksimal 100 karakter.',
            'customer_id.required'=> 'Customer wajib dipilih.',
            'customer_id.exists'  => 'Customer tidak ditemukan.',
            'sale_date.required'  => 'Tanggal penjualan wajib diisi.',
            'sale_date.date'      => 'Format tanggal penjualan tidak valid.',
            'total.required'      => 'Total penjualan wajib diisi.',
            'total.numeric'       => 'Total penjualan harus berupa angka.',
            'total.min'           => 'Total penjualan tidak boleh kurang dari 0.',
        ]);

        $sale->update([
            'invoice_no'  => $request->invoice_no,
            'customer_id' => $request->customer_id,
            'sale_date'   => $request->sale_date,
            'total'       => $request->total,
        ]);

        return redirect()
            ->route('admin.sales.index')
            ->with('success', 'Data penjualan berhasil diperbarui.');
    }

    /**
     * Menghapus data penjualan
     */
    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);

        $sale->delete();

        return redirect()
            ->route('admin.sales.index')
            ->with('success', 'Data penjualan berhasil dihapus.');
    }

    /**
     * Generate nomor invoice otomatis
     */
    private function generateInvoiceNo()
    {
        $today = date('Ymd');

        $lastSale = Sale::whereDate('created_at', date('Y-m-d'))
            ->orderBy('id', 'DESC')
            ->first();

        $lastNumber = 0;

        if ($lastSale) {
            $lastInvoice = $lastSale->invoice_no;
            $lastNumber = (int) substr($lastInvoice, -4);
        }

        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return 'INV-' . $today . '-' . $newNumber;
    }
    public function report(Request $request)
{
    $title = 'Laporan Penjualan';

    $dateFrom = $request->input('date_from');
    $dateTo = $request->input('date_to');
    $search = $request->input('search');

    $query = Sale::with(['customer', 'user'])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('customer', function ($customer) use ($search) {
                        $customer->where('customer_name', 'LIKE', '%' . $search . '%');
                    })
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'LIKE', '%' . $search . '%');
                    });
            });
        })
        ->when($dateFrom, function ($query) use ($dateFrom) {
            $query->whereDate('sale_date', '>=', $dateFrom);
        })
        ->when($dateTo, function ($query) use ($dateTo) {
            $query->whereDate('sale_date', '<=', $dateTo);
        });

    $totalReport = (clone $query)->sum('total');

    $sales = $query->orderBy('sale_date', 'DESC')
        ->orderBy('id', 'DESC')
        ->paginate(10)
        ->withQueryString();

    return view('admin.sales.report', compact(
        'title',
        'sales',
        'search',
        'dateFrom',
        'dateTo',
        'totalReport'
    ));
}
}