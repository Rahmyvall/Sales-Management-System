<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Sale;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | DATA PENJUALAN
        |--------------------------------------------------------------------------
        */

        $totalPenjualan = Sale::sum('total');

        $totalPenjualanBulanIni = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total');

        $bulanLalu = now()->subMonthNoOverflow();

        $totalPenjualanBulanLalu = Sale::whereMonth('sale_date', $bulanLalu->month)
            ->whereYear('sale_date', $bulanLalu->year)
            ->sum('total');

        $persentasePenjualan = 0;

        if ($totalPenjualanBulanLalu > 0) {
            $persentasePenjualan = (($totalPenjualanBulanIni - $totalPenjualanBulanLalu) / $totalPenjualanBulanLalu) * 100;
        }

        $totalPesanan = Sale::count();

        $totalPesananHariIni = Sale::whereDate('sale_date', now()->toDateString())
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DATA CUSTOMER DAN KATEGORI
        |--------------------------------------------------------------------------
        */

        $totalCategories = Category::count();

        $totalPelanggan = Customer::count();

        $pelangganBaruBulanIni = Customer::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | CARD DASHBOARD
        |--------------------------------------------------------------------------
        */

        $cards = [
            [
                'title' => 'Total Penjualan',
                'value' => 'Rp ' . number_format($totalPenjualan, 0, ',', '.'),
                'icon' => 'ri-wallet-3-line',
                'color' => 'primary',
                'desc' => ($persentasePenjualan >= 0 ? '+' : '') . number_format($persentasePenjualan, 1) . '% bulan ini',
            ],
            [
                'title' => 'Total Pesanan',
                'value' => number_format($totalPesanan, 0, ',', '.'),
                'icon' => 'ri-shopping-bag-3-line',
                'color' => 'success',
                'desc' => $totalPesananHariIni . ' hari ini',
            ],
            [
                'title' => 'Kategori Produk',
                'value' => number_format($totalCategories, 0, ',', '.'),
                'icon' => 'ri-stack-line',
                'color' => 'primary',
                'desc' => 'Total kategori di sistem',
            ],
            [
                'title' => 'Pelanggan',
                'value' => number_format($totalPelanggan, 0, ',', '.'),
                'icon' => 'ri-user-line',
                'color' => 'info',
                'desc' => $pelangganBaruBulanIni . ' baru bulan ini',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | DATA PENJUALAN TERBARU
        |--------------------------------------------------------------------------
        */

        $orders = Sale::with('customer')
            ->orderBy('id', 'DESC')
            ->limit(3)
            ->get()
            ->map(function ($sale) {
                return [
                    'invoice' => $sale->invoice_no,
                    'customer' => $sale->customer->customer_name ?? 'Customer tidak ditemukan',
                    'total' => 'Rp ' . number_format($sale->total, 0, ',', '.'),
                    'status' => 'Selesai',
                ];
            });

        return view('dashboard', [
            'title' => 'Sistem Penjualan',

            // data kategori
            'total_categories' => $totalCategories,

            // data dashboard
            'cards' => $cards,
            'orders' => $orders,

            // data tambahan kalau dibutuhkan di blade
            'total_penjualan' => $totalPenjualan,
            'total_pesanan' => $totalPesanan,
            'total_pelanggan' => $totalPelanggan,
        ]);
    }
}