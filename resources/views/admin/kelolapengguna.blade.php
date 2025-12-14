@extends('admin.layout_admin')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_admin/kelola_user.css') }}">
<!-- Font Awesome untuk ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<div class="card-kelola">
    <div class="card-header">
        <h2>Kelola User</h2>
        <a href="{{ route('user.create') }}" class="btn-tambah">+ Tambah User</a>
    </div>

    <table class="table-kelola">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>NIPPOS</th>
                <th>Kantor</th>
                <th>Hak Akses</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->nama_lengkap }}</td>
                    <td>{{ $user->nippos }}</td>
                    <td>{{ $user->kantor_cabang }}</td>
                    <td>{{ $user->hak_akses }}</td>

                    <td>
                        {{-- TOMBOL HAPUS --}}
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn-hapus" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: gray;">Belum ada data pengguna</td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>
@endsection
