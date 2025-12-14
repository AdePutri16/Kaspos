@extends('user.layout_user')

@section('title', 'Rekapitulasi')
@section('page_title', 'Rekapitulasi')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/rekap.css') }}">
<style>
.switch-buttons button {
    margin-right: 10px;
    padding: 6px 12px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    background-color: #FF7A00;
    color: white;
}
.switch-buttons button:hover { background-color: #FF7A00; }
.hidden { display: none; }
.filter-tipe { margin-bottom: 10px; }
</style>
@endsection

@section('content')
<div class="rekap-container">
    <h2 class="mb-3">Rekapitulasi Transaksi & Transfer</h2>

    <!-- Tombol Switch Filter -->
    <div class="switch-buttons mb-3">
        <button id="btnModeBulan">Filter Bulan</button>
        <button id="btnModeTanggal">Filter Tanggal</button>
        <button id="resetBtn">Reset</button>
    </div>

    <!-- FILTER BULAN -->
    <div class="filter-section" id="filterBulanSection">
        <label>Bulan</label>
        <select id="bulan">
            <option value="">-- Pilih Bulan --</option>
            @php 
            $bulanList = ["Januari","Februari","Maret","April","Mei","Juni",
                          "Juli","Agustus","September","Oktober","November","Desember"];
            @endphp
            @foreach ($bulanList as $b)
                <option value="{{ $b }}">{{ $b }}</option>
            @endforeach
        </select>

        <label>Tahun</label>
        <select id="tahun">
            <option value="">-- Pilih Tahun --</option>
            @for ($i = date('Y'); $i >= 2020; $i--)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>

        <button id="filterBulanBtn" style="margin-top:10px;">Filter Bulan</button>
    </div>

    <!-- FILTER TANGGAL -->
    <div class="filter-section hidden" id="filterTanggalSection">
        <label>Tanggal Awal</label>
        <input type="date" id="tanggalAwal">

        <label>Tanggal Akhir</label>
        <input type="date" id="tanggalAkhir">

        <button id="filterTanggalBtn" style="margin-top:10px;">Filter Tanggal</button>
    </div>

    <!-- FILTER TIPE -->
    <div class="filter-tipe">
        <label>Filter Tipe:</label>
        <select id="filterTipe">
            <option value="">-- Semua --</option>
            <option value="Transaksi">Transaksi</option>
            <option value="Ampra">Ampra</option>
            <option value="Transfer">Transfer</option>
        </select>
    </div>

    <!-- TABEL DATA -->
    <table class="data-table" id="rekapTable">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori / KCP</th>
                <th>Jenis</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
                <th>Tipe</th>
            </tr>
        </thead>
        <tbody id="rekapBody">
            @foreach ($rekap as $item)
            <tr>
                <td>{{ $item->tanggal ?? $item->tanggal_transfer }}</td>
                <td>{{ $item->kategori ?? '-' }}</td>
                <td>{{ $item->jenis ?? '-' }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td>{{ number_format($item->jumlah ?? 0, 0, ',', '.') }}</td>
                <td>{{ number_format($item->pemasukan ?? 0, 0, ',', '.') }}</td>
                <td>{{ number_format($item->pengeluaran ?? 0, 0, ',', '.') }}</td>
                <td>{{ $item->tipe }}</td>
            </tr>
            @endforeach
            @if(count($rekap) === 0)
            <tr><td colspan="8">Tidak ada data</td></tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">TOTAL</th>
                <th id="totalJumlah">0</th>
                <th id="totalPemasukan">0</th>
                <th id="totalPengeluaran">0</th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>

<script>
const semuaDataDefault = @json($rekap); // data awal

function hitungTotal() {
    let totalJumlah = 0, totalMasuk = 0, totalKeluar = 0;
    const rows = document.querySelectorAll('#rekapBody tr');

    // Cek jika tidak ada data
    if(rows.length === 1 && rows[0].children[0].colSpan === 8) {
        document.getElementById('totalJumlah').innerText = '-';
        document.getElementById('totalPemasukan').innerText = '-';
        document.getElementById('totalPengeluaran').innerText = '-';
        return;
    }

    rows.forEach(row => {
        totalJumlah  += parseInt(row.children[4].innerText.replace(/\./g,'')) || 0;
        totalMasuk   += parseInt(row.children[5].innerText.replace(/\./g,'')) || 0;
        totalKeluar  += parseInt(row.children[6].innerText.replace(/\./g,'')) || 0;
    });

    document.getElementById('totalJumlah').innerText = totalJumlah.toLocaleString('id-ID');
    document.getElementById('totalPemasukan').innerText = totalMasuk.toLocaleString('id-ID');
    document.getElementById('totalPengeluaran').innerText = totalKeluar.toLocaleString('id-ID');
}
hitungTotal();

// Mode tampilan
document.getElementById('btnModeBulan').onclick = function() {
    document.getElementById('filterBulanSection').classList.remove('hidden');
    document.getElementById('filterTanggalSection').classList.add('hidden');
};
document.getElementById('btnModeTanggal').onclick = function() {
    document.getElementById('filterTanggalSection').classList.remove('hidden');
    document.getElementById('filterBulanSection').classList.add('hidden');
};
document.getElementById("resetBtn").onclick = function () { window.location.reload(); };

// FILTER BULAN
document.getElementById("filterBulanBtn").onclick = function() {
    const bulan = document.getElementById("bulan").value;
    const tahun = document.getElementById("tahun").value;

    if (!bulan || !tahun) return alert("Pilih bulan dan tahun.");

    fetch("/rekap/filter-bulan", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ bulan, tahun })
    })
    .then(res => res.json())
    .then(data => applyClientFilter(data));
};

// FILTER TANGGAL
document.getElementById("filterTanggalBtn").onclick = function() {
    const tanggalAwal = document.getElementById("tanggalAwal").value;
    const tanggalAkhir = document.getElementById("tanggalAkhir").value;

    if (!tanggalAwal || !tanggalAkhir) return alert("Pilih tanggal awal & akhir.");

    fetch("/rekap/filter-tanggal", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ tanggalAwal, tanggalAkhir })
    })
    .then(res => res.json())
    .then(data => applyClientFilter(data));
};

// FILTER TIPE
document.getElementById("filterTipe").onchange = function() {
    applyClientFilter(window.currentData || semuaDataDefault);
};

function applyClientFilter(data) {
    const tipe = document.getElementById("filterTipe").value;
    let filtered = data;
    if (tipe) filtered = data.filter(d => d.tipe.toLowerCase() === tipe.toLowerCase());
    window.currentData = filtered; // simpan untuk filter tipe
    updateTable(filtered);
}

// Update tabel
function updateTable(data) {
    let html = '';
    if(data.length === 0) html = `<tr><td colspan="8">Tidak ada data</td></tr>`;
    else data.forEach(item => {
        html += `<tr>
            <td>${item.tanggal}</td>
            <td>${item.kategori ?? '-'}</td>
            <td>${item.jenis ?? '-'}</td>
            <td>${item.keterangan ?? '-'}</td>
            <td>${Number(item.jumlah ?? 0).toLocaleString('id-ID')}</td>
            <td>${Number(item.pemasukan ?? 0).toLocaleString('id-ID')}</td>
            <td>${Number(item.pengeluaran ?? 0).toLocaleString('id-ID')}</td>
            <td>${item.tipe}</td>
        </tr>`;
    });

    document.getElementById("rekapBody").innerHTML = html;
    hitungTotal();
}
</script>
@endsection
