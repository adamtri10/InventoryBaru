@extends('layout')

@section('content')
    @php
        $moduleFallback = asset(config('assets.fallbacks.notifikasi'));
        $moduleImage = filled(config('assets.images.notifikasi')) ? config('assets.images.notifikasi') : $moduleFallback;
    @endphp

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Notifikasi</span>
            <h1>Notif & Komunikasi</h1>
            <p>Kirim pesan, email koordinasi, dan pantau notifikasi stok menipis antar pengguna dalam satu kanal kerja.</p>
        </div>
        <div class="module-visual">
            <img src="{{ $moduleImage }}" alt="Ilustrasi notifikasi dan komunikasi" onerror="this.onerror=null;this.src='{{ $moduleFallback }}';">
        </div>
    </section>

    <section class="grid">
        <div class="panel">
            <h2>Kirim Pesan</h2>
            <form method="post" action="{{ route('komunikasi.store') }}">
                @csrf
                <label>Jenis
                    <select name="type">
                        <option value="message">Pesan</option>
                        <option value="notification">Notifikasi</option>
                    </select>
                </label>
                <label>Barang Terkait
                    <select name="item_id">
                        <option value="">Tidak terkait barang</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->sku }} - {{ $item->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Subjek <input name="subject" required></label>
                <label>Penerima <input name="recipient" placeholder="Tim Gudang, Purchasing, Supervisor"></label>
                <label>Isi <textarea name="body" required></textarea></label>
                <button class="button primary" type="submit">Kirim</button>
            </form>
        </div>

        <div class="message-list">
            @forelse ($messages as $message)
                <article class="card message {{ $message->read_at ? '' : 'unread' }}">
                    <div class="pill">{{ $message->type === 'notification' ? 'Notifikasi' : 'Pesan' }}</div>
                    <h2 style="margin-top:10px">{{ $message->subject }}</h2>
                    <p>{{ $message->body }}</p>
                    <p class="muted">
                        {{ $message->recipient ?: 'Semua tim' }}
                        @if ($message->item)
                            / {{ $message->item->sku }} - {{ $message->item->name }}
                        @endif
                        / {{ $message->created_at->format('d/m/Y H:i') }}
                    </p>
                    @unless ($message->read_at)
                        <form method="post" action="{{ route('komunikasi.read', $message) }}">
                            @csrf
                            @method('patch')
                            <button class="button" type="submit">Tandai Dibaca</button>
                        </form>
                    @endunless
                </article>
            @empty
                <div class="panel">Belum ada pesan atau notifikasi.</div>
            @endforelse

            {{ $messages->links() }}
        </div>
    </section>
@endsection
