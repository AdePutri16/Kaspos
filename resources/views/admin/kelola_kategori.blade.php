@extends('admin.layout_admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_admin/kelola_kategori.css') }}">
<!-- Font Awesome untuk ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* === ALERT === */
.alert {
    padding: 10px 15px;
    margin-bottom: 15px;
    border-radius: 5px;
}
.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* === FORM TAMBAH KATEGORI === */
.form-kategori input[type="text"] {
    padding: 5px;
    border-radius: 3px;
    border: 1px solid #ccc;
    margin-right: 10px;
}
.form-kategori button {
    padding: 6px 12px;
    border-radius: 4px;
    border: none;
    background-color: #FF7A00;
    color: white;
    cursor: pointer;
}
.radio-group label {
    margin-right: 10px;
}

/* === TABEL === */
.table-wrapper table {
    width: 100%;
    border-collapse: collapse;
    background-color: #f4f4f4;
    border-radius: 6px;
    overflow: hidden;
}
.table-wrapper th, .table-wrapper td {
    border: 1px solid #ccc;
    padding: 10px 12px;
    text-align: center;
    font-size: 14px;
}
.table-wrapper th {
    background-color: #2c3e59;
    color: white;
}
.table-wrapper tbody tr:hover {
    background-color: #e5e5e5;
    transition: 0.2s;
}

/* === BUTTON HAPUS KOTAK KECIL === */
.btn-hapus {
    background-color: #d9534f;
    border: none;
    width: 28px;      
    height: 28px;     
    border-radius: 4px;
    cursor: pointer;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;      
    transition: 0.2s;
}

.btn-hapus i {
    font-size: 14px;
}

.btn-hapus:hover {
    background-color: #c9302c;
}
</style>
@endsection

@section('content')

<!-- Alert sukses -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Alert error validasi -->
@if ($errors->any())
    <div class="alert alert-error">
        <ul style="margin:0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Form tambah kategori -->
<form action="{{ route('kategori.store') }}" method="POST" class="form-kategori">
    @csrf
    <input type="text" name="nama_kategori" placeholder="Masukkan Kategori" value="{{ old('nama_kategori') }}" required>

    <div class="radio-group">
        <label>
            <input type="radio" name="jenis" value="Pemasukan" {{ old('jenis') == 'Pemasukan' ? 'checked' : '' }}> Pemasukan
        </label>
        <label>
            <input type="radio" name="jenis" value="Pengeluaran" {{ old('jenis') == 'Pengeluaran' ? 'checked' : '' }}> Pengeluaran
        </label>
    </div>

    <button type="submit">SIMPAN</button>
</form>

<!-- Tabel data kategori -->
<h3>Daftar Kategori</h3>
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Jenis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>{{ $k->jenis }}</td>
                    <td>
                        <div style="display: flex; justify-content: center; align-items: center; height: 100%;">
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: gray;">Belum ada data kategori</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
