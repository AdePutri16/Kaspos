@extends('admin.layout_admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_admin/KelKategori.css') }}">
@endsection

@section('content')
<!-- <h2>Kelola Kategori</h2> -->

<!-- Form tambah kategori -->
<form action="{{ route('kategori.store') }}" method="POST" class="form-kategori">
    @csrf
    <input type="text" name="nama_kategori" placeholder="Masukkan Kategori" required>

    <div class="radio-group">
        <label>
            <input type="radio" name="jenis" value="Pemasukan" checked> Pemasukan
        </label>
        <label>
            <input type="radio" name="jenis" value="Pengeluaran"> Pengeluaran
        </label>
    </div>

    <button type="submit">SIMPAN</button>
</form>

<!-- Tabel data kategori -->
<h3>Daftar Kategori</h3>
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Jenis</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori as $index => $k)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $k->nama_kategori }}</td>
                <td>{{ $k->jenis }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
