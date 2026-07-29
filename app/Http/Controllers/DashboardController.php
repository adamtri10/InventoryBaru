<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'images' => config('assets.images'),
            'adminStats' => [
                'total_barang' => Item::query()->count(),
                'total_customer' => User::query()->where('role', 'customer')->count(),
                'total_order' => Order::query()->count(),
                'order_pending' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
            ],
            'statusStats' => [
                'barang_masuk_menunggu' => BarangMasuk::query()->where('status', BarangMasuk::STATUS_MENUNGGU)->count(),
                'barang_masuk_diterima' => BarangMasuk::query()->where('status', BarangMasuk::STATUS_DITERIMA)->count(),
                'barang_keluar_menunggu_persetujuan' => BarangKeluar::query()->where('status', BarangKeluar::STATUS_MENUNGGU_PERSETUJUAN)->count(),
                'barang_keluar_selesai' => BarangKeluar::query()->where('status', BarangKeluar::STATUS_SELESAI)->count(),
            ],
        ]);
    }
}
