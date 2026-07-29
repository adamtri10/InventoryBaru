<?php echo csrf_field(); ?>

<div class="row">
    <label>Kode Barang
        <input name="kode_barang" value="<?php echo e(old('kode_barang', $item->sku)); ?>" required>
    </label>
    <label>Nama Barang
        <input name="nama_barang" value="<?php echo e(old('nama_barang', $item->name)); ?>" required>
    </label>
</div>

<label>Deskripsi
    <textarea name="deskripsi"><?php echo e(old('deskripsi', $item->description)); ?></textarea>
</label>

<div class="row">
    <label>Kategori
        <input name="kategori" value="<?php echo e(old('kategori', $item->category)); ?>">
    </label>
    <label>Status
        <select name="status" required>
            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($status); ?>" <?php if(old('status', $item->status ?: 'aktif') === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </label>
</div>

<div class="row">
    <label>Harga
        <input type="number" min="0" name="harga" value="<?php echo e(old('harga', $item->price ?? 0)); ?>" required>
    </label>
    <label>Stok
        <input type="number" min="0" name="stok" value="<?php echo e(old('stok', $item->stock ?? 0)); ?>" required>
    </label>
</div>

<div class="row">
    <label>Berat (gram)
        <input type="number" min="0" name="berat" value="<?php echo e(old('berat', $item->weight ?? 0)); ?>" required>
    </label>
    <label>Gambar
        <input type="file" name="gambar" accept="image/*">
    </label>
</div>

<?php if($item->image): ?>
    <div class="thumb-row">
        <img class="thumb" src="<?php echo e($item->image); ?>" alt="<?php echo e($item->name); ?>">
        <span class="muted">Gambar saat ini</span>
    </div>
<?php endif; ?>

<div class="actions">
    <button class="button primary" type="submit">Simpan</button>
    <a class="button" href="<?php echo e(route('admin.barang.index')); ?>">Batal</a>
</div>
<?php /**PATH /var/www/html/resources/views/admin/barang/_form.blade.php ENDPATH**/ ?>