@extends('spv.layout_spv')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_spv/homespv.css') }}">
<style>
/* Reset dasar */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* Container utama */
.dashboard-container {
    padding: 30px;
    background-color: #EDEDED;
    min-height: 100vh;
}

/* Welcome Section */
.welcome-section {
    margin-bottom: 25px;
}

.welcome-section h2 {
    font-size: 1.8rem;
    color: #0B2447;
    margin-bottom: 8px;
}

.welcome-section p {
    color: #555;
    font-size: 0.95rem;
}

/* Filter Section */
.dropdown-filter {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.dropdown-filter label {
    font-weight: 600;
    color: #2c3e59;
}

.dropdown-filter select,
.dropdown-filter input[type="date"] {
    padding: 6px 12px;
    border-radius: 6px;
    border: 1px solid #999;
    background-color: #fff;
    font-size: 14px;
}

/* Chart Section */
.chart-section {
    text-align: center;
    background-color: #EAECEF;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    display: none; /* default hidden, muncul jika ada data */
}

.chart-section canvas {
    max-width: 300px;
    max-height: 300px;
}

/* Tabel Pemasukan & Pengeluaran */
.table-box {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.kcp-column {
    flex: 1;
    min-width: 250px;
    max-height: 400px;
    overflow-y: auto;
    background-color: #F9F9F9;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.kcp-column h3 {
    margin-bottom: 15px;
    font-size: 1.1rem;
    color: #37475A;
    border-bottom: 1px solid #ccc;
    padding-bottom: 5px;
}

/* Data per KCP */
.kcp-data {
    margin-bottom: 15px;
    padding: 12px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    transition: all 0.2s ease;
}

.kcp-data strong {
    display: block;
    margin-bottom: 8px;
    font-size: 0.95rem;
    color: #0B2447;
}

.kcp-data ul {
    list-style: none;
    padding-left: 10px;
}

.kcp-data li {
    font-size: 0.85rem;
    margin-bottom: 4px;
    padding-left: 6px;
    color: #333;
    border-left: 2px solid #FF7A00;
}

/* Scrollbar */
.kcp-column::-webkit-scrollbar {
    width: 6px;
}
.kcp-column::-webkit-scrollbar-thumb {
    background-color: rgba(0,0,0,0.2);
    border-radius: 3px;
}
.kcp-column::-webkit-scrollbar-track {
    background: transparent;
}

/* Empty state */
.empty-message {
    text-align: center;
    font-size: 0.95rem;
    color: #888;
    margin-top: 20px;
}
</style>
@endsection

@section('content')
<div class="dashboard-container">

    <!-- Welcome -->
    <div class="welcome-section">
        <h2>Halo, Supervisor {{ $user->nama_lengkap }}! ✌️</h2>
        <p>Selamat datang di Dashboard Monitoring KasPos {{ $user->kantor_cabang }}.</p>
    </div>

    <!-- Filter Tanggal & KCP -->
    <div class="dropdown-filter">
        <label for="filterTanggal">Tanggal:</label>
        <input type="date" id="filterTanggal" value="{{ $selectedDate }}">

        <label for="filterKcp">Pilih KCP:</label>
        <select id="filterKcp">
            <option value="all">Semua KCP</option>
            @foreach($kcpList as $kcp)
                <option value="{{ $kcp }}">{{ $kcp }}</option>
            @endforeach
        </select>
    </div>

    <!-- Chart -->
    <div class="chart-section" id="chartSection">
        <canvas id="kasChart"></canvas>
    </div>

    @if(count($kcpData) > 0)
    <!-- Table Pemasukan & Pengeluaran -->
    <div class="table-box">
        <div class="kcp-column">
            <h3>Pemasukan</h3>
            @foreach($kcpData as $kcp => $data)
            <div class="kcp-data" data-kcp="{{ $kcp }}">
                <strong>{{ $kcp }}</strong>
                <ul>
                    @foreach($data['transaksi'] ?? [] as $t)
                        @if($t['jenis'] === 'Pemasukan')
                        <li>{{ $t['kategori'] }}: Rp {{ number_format($t['jumlah'],0,',','.') }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>

        <div class="kcp-column">
            <h3>Pengeluaran</h3>
            @foreach($kcpData as $kcp => $data)
            <div class="kcp-data" data-kcp="{{ $kcp }}">
                <strong>{{ $kcp }}</strong>
                <ul>
                    @foreach($data['transaksi'] ?? [] as $t)
                        @if($t['jenis'] === 'Pengeluaran')
                        <li>{{ $t['kategori'] }}: Rp {{ number_format($t['jumlah'],0,',','.') }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="empty-message">
        Tidak ada data pemasukan atau pengeluaran pada tanggal ini.
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const kcpData = @json($kcpData);
const chartSection = document.getElementById('chartSection');

// Hitung total
const totalPemasukan = Object.values(kcpData).reduce((sum, item) => sum + item.pemasukan, 0);
const totalPengeluaran = Object.values(kcpData).reduce((sum, item) => sum + item.pengeluaran, 0);
const saldoAkhir = totalPemasukan - totalPengeluaran;

// Tampilkan chart hanya jika ada pemasukan atau pengeluaran
if(totalPemasukan > 0 || totalPengeluaran > 0){
    chartSection.style.display = 'block';
    const ctx = document.getElementById('kasChart');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Pemasukan', 'Pengeluaran', 'Saldo Akhir'],
            datasets: [{
                data: [totalPemasukan, totalPengeluaran, saldoAkhir],
                backgroundColor: [
                    'rgba(255, 122, 0, 0.85)',
                    'rgba(255, 122, 0, 0.55)',
                    'rgba(255, 122, 0, 0.35)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#0B2447' }
                }
            }
        }
    });
}

// Filter KCP
document.getElementById("filterKcp").addEventListener("change", function () {
    const selected = this.value;
    const boxes = document.querySelectorAll(".kcp-data");
    boxes.forEach(box => {
        box.style.display = (selected === "all" || box.dataset.kcp === selected) ? "block" : "none";
    });
});

// Filter Tanggal -> reload page
document.getElementById("filterTanggal").addEventListener("change", function () {
    const tanggal = this.value;
    const url = new URL(window.location.href);
    url.searchParams.set('tanggal', tanggal);
    window.location.href = url.toString();
});
</script>
@endsection
