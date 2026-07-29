<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $items = Item::query()->orderBy('name')->get();

        return view('laporan', [
            'items' => $items,
            'totalItems' => $items->count(),
            'totalStock' => $items->sum('stock'),
            'lowStockCount' => $items->filter->isLowStock()->count(),
            'movements' => StockMovement::query()->with('item')->latest()->limit(15)->get(),
        ]);
    }

    public function csv(): Response
    {
        $rows = Item::query()->orderBy('name')->get();
        $csv = "SKU,Nama,Kategori,Stok,Minimum,Satuan,Lokasi\n";

        foreach ($rows as $item) {
            $csv .= sprintf(
                "%s,%s,%s,%d,%d,%s,%s\n",
                $item->sku,
                $item->name,
                $item->category,
                $item->stock,
                $item->minimum_stock,
                $item->unit,
                $item->location,
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-inventory.csv"',
        ]);
    }
}
