<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BarangRequest;
use App\Models\Item;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $items = Item::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = (string) $request->string('search');

                $query->where(function ($query) use ($search) {
                    $query->where('sku', 'like', '%'.$search.'%')
                        ->orWhere('name', 'like', '%'.$search.'%')
                        ->orWhere('category', 'like', '%'.$search.'%');
                });
            })
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', (string) $request->string('status')),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang.index', [
            'items' => $items,
            'statuses' => ['aktif', 'nonaktif'],
        ]);
    }

    public function create(): View
    {
        return view('admin.barang.create', [
            'item' => new Item(['status' => 'aktif', 'stock' => 0, 'price' => 0, 'weight' => 0]),
            'statuses' => ['aktif', 'nonaktif'],
        ]);
    }

    public function store(BarangRequest $request): RedirectResponse
    {
        Item::query()->create($this->payload($request));

        return redirect()->route('admin.barang.index')->with('status', 'Barang berhasil ditambahkan.');
    }

    public function show(Item $barang): View
    {
        return view('admin.barang.show', [
            'item' => $barang,
        ]);
    }

    public function edit(Item $barang): View
    {
        return view('admin.barang.edit', [
            'item' => $barang,
            'statuses' => ['aktif', 'nonaktif'],
        ]);
    }

    public function update(BarangRequest $request, Item $barang): RedirectResponse
    {
        $barang->update($this->payload($request, $barang));

        return redirect()->route('admin.barang.index')->with('status', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $barang): RedirectResponse
    {
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('status', 'Barang berhasil dihapus.');
    }

    private function payload(BarangRequest $request, ?Item $item = null): array
    {
        $validated = $request->validated();

        return [
            'sku' => $validated['kode_barang'],
            'name' => $validated['nama_barang'],
            'description' => $validated['deskripsi'] ?? null,
            'category' => $validated['kategori'] ?? null,
            'price' => $validated['harga'],
            'stock' => $validated['stok'],
            'weight' => $validated['berat'],
            'image' => $request->hasFile('gambar')
                ? $this->uploadImage($request)
                : $item?->image,
            'status' => $validated['status'],
            'unit' => $item?->unit ?: 'pcs',
            'minimum_stock' => $item?->minimum_stock ?: 5,
            'location' => $item?->location,
        ];
    }

    private function uploadImage(BarangRequest $request): ?string
    {
        if (! $this->cloudinaryConfigured()) {
            return $this->uploadImageLocally($request);
        }

        try {
            $uploaded = Cloudinary::uploadApi()->upload(
                $request->file('gambar')->getRealPath(),
                ['folder' => 'inventory/barang'],
            );

            return $uploaded['secure_url'] ?? null;
        } catch (Throwable $exception) {
            Log::warning('Cloudinary upload failed, falling back to local storage.', [
                'message' => $exception->getMessage(),
            ]);

            return $this->uploadImageLocally($request);
        }
    }

    private function uploadImageLocally(BarangRequest $request): string
    {
        $file = $request->file('gambar');
        $directory = public_path('uploads/barang');
        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();

        File::ensureDirectoryExists($directory);
        $file->move($directory, $filename);

        return asset('uploads/barang/'.$filename);
    }

    private function cloudinaryConfigured(): bool
    {
        return filled(config('cloudinary.cloud_url'))
            || (
                filled(config('assets.cloudinary.cloud_name'))
                && filled(config('assets.cloudinary.api_key'))
                && filled(config('assets.cloudinary.api_secret'))
            );
    }
}
