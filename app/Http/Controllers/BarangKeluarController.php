<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Communication;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BarangKeluarController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $barangKeluar = BarangKeluar::query()
            ->with(['item', 'order'])
            ->when(in_array($status, BarangKeluar::statuses(), true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('barang-keluar.index', [
            'barangKeluar' => $barangKeluar,
            'items' => Item::query()->orderBy('name')->get(),
            'statuses' => BarangKeluar::statuses(),
            'selectedStatus' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'requester' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $barangKeluar = BarangKeluar::query()->create([
            ...$validated,
            'status' => BarangKeluar::STATUS_MENUNGGU_PERSETUJUAN,
            'status_changed_at' => now(),
            'created_by' => $request->user()?->name,
        ]);

        $this->logStatusChange($barangKeluar, null, BarangKeluar::STATUS_MENUNGGU_PERSETUJUAN, $request);

        return redirect()->route('barang-keluar.index')->with('status', 'Barang Keluar dibuat dengan status Menunggu Persetujuan.');
    }

    public function show(BarangKeluar $barangKeluar): View
    {
        return view('barang-keluar.show', [
            'barangKeluar' => $barangKeluar->load(['item', 'order', 'activityLogs.user']),
            'statuses' => BarangKeluar::statuses(),
        ]);
    }

    public function updateStatus(Request $request, BarangKeluar $barangKeluar): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(BarangKeluar::statuses())],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $barangKeluar->status;

        if ($oldStatus === $newStatus) {
            return back()->with('status', 'Status Barang Keluar tidak berubah.');
        }

        if ($oldStatus === BarangKeluar::STATUS_SELESAI) {
            return back()->withErrors('Barang Keluar yang sudah selesai tidak dapat diubah statusnya.');
        }

        if ($newStatus === BarangKeluar::STATUS_SELESAI && $oldStatus !== BarangKeluar::STATUS_DISETUJUI) {
            return back()->withErrors('Barang Keluar harus disetujui sebelum diselesaikan.');
        }

        DB::transaction(function () use ($barangKeluar, $oldStatus, $newStatus, $request) {
            $barangKeluar = BarangKeluar::query()->with('item')->lockForUpdate()->findOrFail($barangKeluar->id);

            if ($newStatus === BarangKeluar::STATUS_SELESAI) {
                $item = Item::query()->lockForUpdate()->findOrFail($barangKeluar->item_id);

                if ($item->stock < $barangKeluar->quantity) {
                    throw ValidationException::withMessages([
                        'status' => 'Stok tidak cukup untuk menyelesaikan Barang Keluar ini.',
                    ]);
                }

                $item->decrement('stock', $barangKeluar->quantity);

                StockMovement::query()->create([
                    'item_id' => $barangKeluar->item_id,
                    'type' => 'out',
                    'quantity' => $barangKeluar->quantity,
                    'description' => 'Barang Keluar #'.$barangKeluar->id.' selesai.',
                    'created_by' => $request->user()?->name,
                ]);

                $freshItem = $item->fresh();
                if ($freshItem->isLowStock()) {
                    Communication::query()->create([
                        'item_id' => $freshItem->id,
                        'type' => 'notification',
                        'subject' => 'Stok menipis: '.$freshItem->name,
                        'body' => 'Stok '.$freshItem->sku.' saat ini '.$freshItem->stock.' '.$freshItem->unit.', minimum '.$freshItem->minimum_stock.'.',
                        'recipient' => 'Tim Gudang',
                    ]);
                }
            }

            $barangKeluar->update([
                'status' => $newStatus,
                'status_changed_at' => now(),
            ]);

            $this->logStatusChange($barangKeluar, $oldStatus, $newStatus, $request);
        });

        return back()->with('status', "Status Barang Keluar berubah dari {$oldStatus} menjadi {$newStatus}.");
    }

    private function logStatusChange(BarangKeluar $barangKeluar, ?string $oldStatus, string $newStatus, Request $request): void
    {
        $description = $oldStatus
            ? "Status Barang Keluar berubah dari {$oldStatus} menjadi {$newStatus}"
            : "Status Barang Keluar dibuat dengan status {$newStatus}";

        $barangKeluar->activityLogs()->create([
            'event' => 'status_changed',
            'description' => $description,
            'properties' => [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ],
            'user_id' => $request->user()?->id,
        ]);
    }
}
