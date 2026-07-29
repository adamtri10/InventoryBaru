<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangMasukController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $barangMasuk = BarangMasuk::query()
            ->with('item')
            ->when(in_array($status, BarangMasuk::statuses(), true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('barang-masuk.index', [
            'barangMasuk' => $barangMasuk,
            'items' => Item::query()->orderBy('name')->get(),
            'statuses' => BarangMasuk::statuses(),
            'selectedStatus' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'supplier' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $barangMasuk = BarangMasuk::query()->create([
            ...$validated,
            'status' => BarangMasuk::STATUS_MENUNGGU,
            'status_changed_at' => now(),
            'created_by' => $request->user()?->name,
        ]);

        $this->logStatusChange($barangMasuk, null, BarangMasuk::STATUS_MENUNGGU, $request);

        return redirect()->route('barang-masuk.index')->with('status', 'Barang Masuk dibuat dengan status Menunggu.');
    }

    public function show(BarangMasuk $barangMasuk): View
    {
        return view('barang-masuk.show', [
            'barangMasuk' => $barangMasuk->load(['item', 'activityLogs.user']),
            'statuses' => BarangMasuk::statuses(),
        ]);
    }

    public function updateStatus(Request $request, BarangMasuk $barangMasuk): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(BarangMasuk::statuses())],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $barangMasuk->status;

        if ($oldStatus === $newStatus) {
            return back()->with('status', 'Status Barang Masuk tidak berubah.');
        }

        if ($oldStatus === BarangMasuk::STATUS_DITERIMA) {
            return back()->withErrors('Barang Masuk yang sudah diterima tidak dapat diubah statusnya.');
        }

        DB::transaction(function () use ($barangMasuk, $oldStatus, $newStatus, $request) {
            $barangMasuk = BarangMasuk::query()->lockForUpdate()->findOrFail($barangMasuk->id);

            if ($newStatus === BarangMasuk::STATUS_DITERIMA) {
                $barangMasuk->item()->lockForUpdate()->firstOrFail()->increment('stock', $barangMasuk->quantity);

                StockMovement::query()->create([
                    'item_id' => $barangMasuk->item_id,
                    'type' => 'in',
                    'quantity' => $barangMasuk->quantity,
                    'description' => 'Barang Masuk #'.$barangMasuk->id.' diterima.',
                    'created_by' => $request->user()?->name,
                ]);
            }

            $barangMasuk->update([
                'status' => $newStatus,
                'status_changed_at' => now(),
            ]);

            $this->logStatusChange($barangMasuk, $oldStatus, $newStatus, $request);
        });

        return back()->with('status', "Status Barang Masuk berubah dari {$oldStatus} menjadi {$newStatus}.");
    }

    private function logStatusChange(BarangMasuk $barangMasuk, ?string $oldStatus, string $newStatus, Request $request): void
    {
        $description = $oldStatus
            ? "Status Barang Masuk berubah dari {$oldStatus} menjadi {$newStatus}"
            : "Status Barang Masuk dibuat dengan status {$newStatus}";

        $barangMasuk->activityLogs()->create([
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
