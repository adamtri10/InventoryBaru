@csrf

<div class="row">
    <label>Kode Barang
        <input name="kode_barang" value="{{ old('kode_barang', $item->sku) }}" required>
    </label>
    <label>Nama Barang
        <input name="nama_barang" value="{{ old('nama_barang', $item->name) }}" required>
    </label>
</div>

<label>Deskripsi
    <textarea name="deskripsi">{{ old('deskripsi', $item->description) }}</textarea>
</label>

<div class="row">
    <label>Kategori
        <input name="kategori" value="{{ old('kategori', $item->category) }}">
    </label>
    <label>Status
        <select name="status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $item->status ?: 'aktif') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
</div>

<div class="row">
    <label>Harga
        <input type="number" min="0" name="harga" value="{{ old('harga', $item->price ?? 0) }}" required>
    </label>
    <label>Stok
        <input type="number" min="0" name="stok" value="{{ old('stok', $item->stock ?? 0) }}" required>
    </label>
</div>

<div class="row">
    <label>Berat (gram)
        <input type="number" min="0" name="berat" value="{{ old('berat', $item->weight ?? 0) }}" required>
    </label>
    <label>Gambar
        <input type="file" name="gambar" accept="image/*">
    </label>
</div>

@if ($item->image)
    <div class="thumb-row">
        <img class="thumb" src="{{ $item->image }}" alt="{{ $item->name }}">
        <span class="muted">Gambar saat ini</span>
    </div>
@endif

<div class="actions">
    <button class="button primary" type="submit">Simpan</button>
    <a class="button" href="{{ route('admin.barang.index') }}">Batal</a>
</div>
