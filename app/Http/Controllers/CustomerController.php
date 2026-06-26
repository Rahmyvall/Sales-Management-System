<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar customer
     */
    public function index(Request $request)
    {
        $title = 'Data Customer';
        $search = $request->input('search');

        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'LIKE', '%' . $search . '%')
                      ->orWhere('phone', 'LIKE', '%' . $search . '%')
                      ->orWhere('address', 'LIKE', '%' . $search . '%');
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('title', 'customers', 'search'));
    }

    /**
     * Menampilkan form tambah customer
     */
    public function create()
    {
        $title = 'Tambah Customer';

        return view('admin.customers.create', compact('title'));
    }

    /**
     * Menyimpan data customer
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string',
        ], [
            'customer_name.required' => 'Nama customer wajib diisi.',
            'customer_name.max'      => 'Nama customer maksimal 150 karakter.',
            'phone.max'              => 'Nomor telepon maksimal 20 karakter.',
        ]);

        Customer::create([
            'customer_name' => $request->customer_name,
            'phone'         => $request->phone,
            'address'       => $request->address,
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data customer berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail customer
     */
    public function show($id)
    {
        $title = 'Detail Customer';
        $customer = Customer::findOrFail($id);

        return view('admin.customers.show', compact('title', 'customer'));
    }

    /**
     * Menampilkan form edit customer
     */
    public function edit($id)
    {
        $title = 'Edit Customer';
        $customer = Customer::findOrFail($id);

        return view('admin.customers.edit', compact('title', 'customer'));
    }

    /**
     * Memperbarui data customer
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string',
        ], [
            'customer_name.required' => 'Nama customer wajib diisi.',
            'customer_name.max'      => 'Nama customer maksimal 150 karakter.',
            'phone.max'              => 'Nomor telepon maksimal 20 karakter.',
        ]);

        $customer = Customer::findOrFail($id);

        $customer->update([
            'customer_name' => $request->customer_name,
            'phone'         => $request->phone,
            'address'       => $request->address,
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    /**
     * Menghapus data customer
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data customer berhasil dihapus.');
    }

    
}