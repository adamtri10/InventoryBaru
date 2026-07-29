@extends('layout')

@section('content')
    @php
        $badge = [
            'Menunggu' => 'bg-warning',
            'Diproses' => 'bg-primary',
            'Diterima' => 'bg-success',
            'Dibatalkan' => 'bg-danger',
        ];
    @endphp

    <section class="panel">
        <div class="toolbar">
            <div>
                <span class="eyebrow">Detail Barang Masuk</span>
                <h1>#{{ $barangMasuk->id }} - {{ $barangMasuk->item->name }}</h1>
            </div>
            <a class="button" href="{{ route('barang-masuk.index') }}">Kembali</a>
        </div>

        <div class="detail-list">
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value"><span class="badge {{ $badge[$barangMasuk->status] ?? 'bg-primary' }}">{{ $barangMasuk->status }}</span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status Berubah</div>
                <div class="detail-value">{{ $barangMasuk->status_changed_at?->format('d/m/Y H:i') ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jumlah</div>
                <div class="detail-value">{{ $barangMasuk->quantity }} {{ $barangMasuk->item->unit }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Supplier</div>
                <div class="detail-value">{{ $barangMasuk->supplier ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dibuat Oleh</div>
                <div class="detail-value">{{ $barangMasuk->created_by ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Catatan</div>
                <div class="detail-value">{{ $barangMasuk->description ?: '-' }}</div>
            </div>
        </div>

        <form class="inline" method="post" action="{{ route('barang-masuk.status', $barangMasuk) }}" style="margin-top:16px">
            @csrf
            @method('patch')
            <select name="status" aria-label="Ubah status">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($barangMasuk->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="button primary" type="submit">Ubah Status</button>
        </form>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Riwayat Perubahan Status</h2>
        <div class="log-list">
            @forelse ($barangMasuk->activityLogs as $log)
                <div class="log-item">
                    <strong>{{ $log->description }}</strong><br>
                    <span class="muted">{{ $log->created_at->format('d/m/Y H:i') }} oleh {{ $log->user?->name ?: 'Sistem' }}</span>
                </div>
            @empty
                <p>Belum ada riwayat perubahan status.</p>
            @endforelse
        </div>
    </section>
@endsection
