<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'images' => config('assets.images'),
            'statusStats' => [
                'barang_masuk_menunggu' => BarangMasuk::query()->where('status', BarangMasuk::STATUS_MENUNGGU)->count(),
                'barang_masuk_diterima' => BarangMasuk::query()->where('status', BarangMasuk::STATUS_DITERIMA)->count(),
                'barang_keluar_menunggu_persetujuan' => BarangKeluar::query()->where('status', BarangKeluar::STATUS_MENUNGGU_PERSETUJUAN)->count(),
                'barang_keluar_selesai' => BarangKeluar::query()->where('status', BarangKeluar::STATUS_SELESAI)->count(),
            ],
        ]);
    }
}
