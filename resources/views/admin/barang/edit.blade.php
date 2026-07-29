@extends('layout')

@section('content')
    <section class="panel">
        <span class="eyebrow">Admin</span>
        <h1>Edit Barang</h1>
        <form method="post" action="{{ route('admin.barang.update', $item) }}" enctype="multipart/form-data">
            @method('put')
            @include('admin.barang._form')
        </form>
    </section>
@endsection
