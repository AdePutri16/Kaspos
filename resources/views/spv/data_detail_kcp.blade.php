@extends('spv.layout_spv')

@section('title', 'Data ' . $namaKcp)

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_spv/data_detail_kcp.css') }}">
@endsection

@section('content')
<div class="detail-container">
    <div class="header-detail">
        <a href="{{ route('spv.data') }}" class="back-btn">←</a>
        <h2>Data KCP {{ $namaKcp }}</h2>
    </div>

    <!-- 🔹 Form Filter Tanggal -->
    <form method="GET" action="{{ route('spv.DataPerKcp', ['nama' => strtolower($namaKcp)]) }}" class="filter-form">
        <label for="tanggal">Pilih Tanggal:</label>
        <input type="date" id="tanggal" name="tanggal" value="{{ $selectedDate }}">
        <button type="submit" class="btn-tampilkan">Tampilkan</button>
    </form>

    <!-- 🔹 Info Tanggal -->
    <p class="tanggal-info">Tanggal {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</p>

    <!-- 🔹 Tabel Data -->
    @if(!empty($dataKcp))
        <table class="table-detail">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Pemasukan</th>
                    <th>Pengeluaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataKcp as $row)
                <tr>
                    <td>{{ $row['kategori'] }}</td>
                    <td>{{ $row['jenis'] === 'Pemasukan' ? 'Rp. ' . number_format($row['jumlah'], 0, ',', '.') : '-' }}</td>
                    <td>{{ $row['jenis'] === 'Pengeluaran' ? 'Rp. ' . number_format($row['jumlah'], 0, ',', '.') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>Rp. {{ number_format($totalPemasukan, 0, ',', '.') }}</th>
                    <th>Rp. {{ number_format($totalPengeluaran, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    @else
        <p class="no-data">Tidak ada data untuk tanggal ini.</p>
    @endif
</div>
@endsection
