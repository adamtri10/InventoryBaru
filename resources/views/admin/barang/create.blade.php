@extends('layout')

@section('content')
    <section class="panel">
        <span class="eyebrow">Admin</span>
        <h1>Tambah Barang</h1>
        <form method="post" action="{{ route('admin.barang.store') }}" enctype="multipart/form-data">
            @include('admin.barang._form')
        </form>
    </section>
@endsection
