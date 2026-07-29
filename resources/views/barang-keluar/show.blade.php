@extends('layout')

@section('content')
    @php
        $badge = [
            'Menunggu Persetujuan' => 'bg-warning',
            'Disetujui' => 'bg-primary',
            'Ditolak' => 'bg-danger',
            'Selesai' => 'bg-success',
        ];
    @endphp

    <section class="panel">
        <div class="toolbar">
            <div>
                <span class="eyebrow">Detail Barang Keluar</span>
                <h1>#{{ $barangKeluar->id }} - {{ $barangKeluar->item->name }}</h1>
            </div>
            <a class="button" href="{{ route('barang-keluar.index') }}">Kembali</a>
        </div>

        <div class="detail-list">
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value"><span class="badge {{ $badge[$barangKeluar->status] ?? 'bg-primary' }}">{{ $barangKeluar->status }}</span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status Berubah</div>
                <div class="detail-value">{{ $barangKeluar->status_changed_at?->format('d/m/Y H:i') ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jumlah</div>
                <div class="detail-value">{{ $barangKeluar->quantity }} {{ $barangKeluar->item->unit }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Pemohon</div>
                <div class="detail-value">{{ $barangKeluar->requester ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Order</div>
                <div class="detail-value">
                    @if ($barangKeluar->order)
                        <a href="{{ route('admin.orders.show', $barangKeluar->order) }}">{{ $barangKeluar->order->invoice_number }}</a>
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dibuat Oleh</div>
                <div class="detail-value">{{ $barangKeluar->created_by ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Catatan</div>
                <div class="detail-value">{{ $barangKeluar->description ?: '-' }}</div>
            </div>
        </div>

        <form class="inline" method="post" action="{{ route('barang-keluar.status', $barangKeluar) }}" style="margin-top:16px">
            @csrf
            @method('patch')
            <select name="status" aria-label="Ubah status">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($barangKeluar->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="button primary" type="submit">Ubah Status</button>
        </form>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Riwayat Perubahan Status</h2>
        <div class="log-list">
            @forelse ($barangKeluar->activityLogs as $log)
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
