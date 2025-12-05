@extends('layouts.app')

@section('content')
<div class="page-content">
    <h1>Edit Barang</h1>

    <form action="{{ route('table.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="{{ $barang->nama }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Kategori</label>
            <input type="number" name="id_kategori" value="{{ $barang->id_kategori }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" value="{{ $barang->qty }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" value="{{ $barang->harga_beli }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" value="{{ $barang->harga_jual }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('table.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection