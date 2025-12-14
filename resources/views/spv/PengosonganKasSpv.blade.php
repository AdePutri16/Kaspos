@extends('spv.layout_spv')

@section('title', 'Data Pengosongan Kas')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_spv/PengosonganKasSpv.css') }}?v={{ time() }}">
@endsection

@section('content')
<div class="pk-container">

    <header class="pk-header">
        <h1>Data Pengosongan Kas</h1>
        <p class="muted">
            Menampilkan seluruh entri pengosongan kas. Total:
            <strong>{{ number_format($pengosonganKas->count()) }}</strong>
        </p>
    </header>

    <!-- ===================== -->
    <!-- FILTER TANGGAL        -->
    <!-- ===================== -->
    <form action="{{ route('spv.pengosongan_kas') }}" method="GET" class="filter-form" style="margin-bottom:20px; display:flex; gap:10px; align-items:center;">
        <label for="tanggal"><strong>Filter Tanggal:</strong></label>
        <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal ?? date('Y-m-d') }}" style="padding:6px 10px;">
        <button type="submit" style="padding:7px 12px; cursor:pointer;">Filter</button>
    </form>

    <div class="pk-table-wrap">
        <table class="pk-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>User</th>
                    <th>Kas Hari Ini</th>
                    <th>Kas Setor</th>
                    <th>Panjar BPM</th>
                    <th>Amprah Hari Ini</th>
                    <th>Total BPM</th>
                    <th>Tunai</th>
                    <th>Pecahan</th>
                    <th>Selisih Kas</th>
                    <th>Selisih BPM</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengosonganKas as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ optional($item->created_at)->format('Y-m-d') }}</td>
                    <td>{{ optional($item->user)->kantor_cabang ?? '—' }}</td>
                    <td>Rp {{ number_format($item->kas_hari_ini ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->kas_setor ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->panjar_bpm ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->amprah_hari_ini ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_bpm ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->tunai ?? 0, 0, ',', '.') }}</td>
                    <td>
                        <div class="pecahan-list">
                            <small>100k: {{ $item->pecahan_100000 ?? 0 }}</small>
                            <small>75k: {{ $item->pecahan_75000 ?? 0 }}</small>
                            <small>50k: {{ $item->pecahan_50000 ?? 0 }}</small>
                            <small>20k: {{ $item->pecahan_20000 ?? 0 }}</small>
                            <small>10k: {{ $item->pecahan_10000 ?? 0 }}</small>
                            <small>5k: {{ $item->pecahan_5000 ?? 0 }}</small>
                            <small>2k: {{ $item->pecahan_2000 ?? 0 }}</small>
                            <small>1k: {{ $item->pecahan_1000 ?? 0 }}</small>
                        </div>
                    </td>
                    <td>Rp {{ number_format($item->selisih_kas ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->selisih_bpm ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan_selisih ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="14" class="empty">Belum ada data pengosongan kas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <footer class="pk-footer">
        <div class="summary">
            <strong>Ringkasan:</strong>
            <span>Total Kas Hari Ini (sum): Rp {{ number_format($pengosonganKas->sum('kas_hari_ini'), 0, ',', '.') }}</span>
            <span>Total Selisih Kas: Rp {{ number_format($pengosonganKas->sum('selisih_kas'), 0, ',', '.') }}</span>
        </div>
    </footer>

</div>
@endsection
