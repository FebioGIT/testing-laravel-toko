@extends('layouts.app')

@section('content')
<div class="page-content">
    <h1>Tambah Barang</h1>

    <form action="{{ route('table.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Kategori</label>
            <input type="number" name="id_kategori" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('table.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection