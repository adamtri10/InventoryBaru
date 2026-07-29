<?php

namespace App\Http\Controllers;

use App\Models\Communication;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        return view('pencatatan', [
            'items' => Item::query()->latest()->paginate(12),
            'movements' => StockMovement::query()->with('item')->latest()->limit(8)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Item::query()->create($request->validate([
            'sku' => ['required', 'string', 'max:80', 'unique:items,sku'],
            'name' => ['required', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:40'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'location' => ['nullable', 'string', 'max:160'],
        ]));

        return back()->with('status', 'Barang berhasil dicatat.');
    }

    public function movement(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
            'created_by' => ['nullable', 'string', 'max:120'],
        ]);

        DB::transaction(function () use ($item, $validated) {
            $delta = $validated['type'] === 'in' ? $validated['quantity'] : -$validated['quantity'];
            $newStock = max(0, $item->stock + $delta);

            $item->update(['stock' => $newStock]);
            $item->movements()->create($validated);

            if ($item->fresh()->isLowStock()) {
                Communication::query()->create([
                    'item_id' => $item->id,
                    'type' => 'notification',
                    'subject' => 'Stok menipis: '.$item->name,
                    'body' => 'Stok '.$item->sku.' saat ini '.$newStock.' '.$item->unit.', minimum '.$item->minimum_stock.'.',
                    'recipient' => 'Tim Gudang',
                ]);
            }
        });

        return back()->with('status', 'Mutasi stok berhasil disimpan.');
    }
}
