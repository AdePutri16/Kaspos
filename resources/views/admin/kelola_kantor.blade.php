@extends('admin.layout_admin')

@section('title', 'Kelola Kantor')
@section('page_title', 'Kelola Kantor')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_admin/kelola_kantor.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Form tambah kantor -->
<form action="{{ route('kantor.store') }}" method="POST" class="form-kategori">
    @csrf
    <label>Nama Kantor Cabang</label>
    <input type="text" name="nama_kantor" placeholder="Masukkan Nama Kantor Cabang" value="{{ old('nama_kantor') }}" required>

    <label>NOPEN</label>
    <input type="text" name="nopen" placeholder="Masukkan NOPEN" value="{{ old('nopen') }}" required>

    <button type="submit">SIMPAN</button>
</form>

<h3>Daftar Kantor</h3>
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kantor</th>
                <th>NOPEN</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kantor as $index => $k)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $k->nama_kantor_cabang }}</td>
                <td>{{ $k->nopen }}</td>
                <td>
                    <div class="aksi-wrapper">
                        <form action="{{ route('kantor.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kantor ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
