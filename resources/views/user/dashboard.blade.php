@extends('user.layout_user')

@section('title', 'Dashboard')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/dashboard.css') }}">
@endsection

@section('content')
<div class="dashboard-container">
    <div class="welcome-section">
        <h6>
            Halo, Selamat Datang di 
            <span class="highlight">KasPos {{ $user->kantor_cabang }}</span> 👋
        </h6>
        <p>Solusi cerdas untuk memantau kas, laporan, dan aktivitas keuangan harian Kantor Pos Anda.<br>
        Mari wujudkan pelayanan yang cepat, akurat, dan terpercaya.</p>
    </div>

    <div class="chart-section">
        <canvas id="kasChart"></canvas>

        <div class="date-box">
            <input type="date" id="filterTanggal" value="{{ $selectedDate }}">
        </div>

        <div class="summary-box">
            <div class="summary-item">
                <span>Pemasukan</span>
                <span>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span>Pengeluaran</span>
                <span>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span>Saldo Akhir</span>
                <span>Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<script>
    const totalPemasukan = {{ $totalPemasukan }};
    const totalPengeluaran = {{ $totalPengeluaran }};
    const saldoAkhir = {{ $saldoAkhir }};
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('kasChart');

if(totalPemasukan + totalPengeluaran > 0){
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
} else {
    ctx.parentNode.innerHTML = "<p class='no-data-msg'>Tidak ada pemasukan atau pengeluaran pada tanggal ini</p>";
}

document.getElementById("filterTanggal").addEventListener("change", function () {
    const tanggal = this.value;
    const url = new URL(window.location.href);
    url.searchParams.set('tanggal', tanggal);
    window.location.href = url.toString();
});
</script>
@endsection
