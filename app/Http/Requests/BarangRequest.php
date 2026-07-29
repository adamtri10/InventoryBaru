<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $itemId = $this->route('barang')?->id;

        return [
            'kode_barang' => [
                'required',
                'string',
                'max:80',
                Rule::unique('items', 'sku')->ignore($itemId),
            ],
            'nama_barang' => ['required', 'string', 'max:160'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => ['nullable', 'string', 'max:120'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}
