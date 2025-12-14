@extends('spv.layout_spv')

@section('head')
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }

.content { flex:1; background-color:#f0f2f5; padding:50px; display:flex; flex-direction:column; gap:30px; align-items:center; }

.alert { padding:12px 18px; border-radius:6px; margin-bottom:18px; font-size:14px; font-weight:500; position:relative; animation:fadeSlide 0.3s ease; }
.alert-success { background:#d4f7df; color:#1e7c3c; border-left:5px solid #1e7c3c; }
.alert-danger { background:#ffe3e3; color:#b12222; border-left:5px solid #b12222; }
.alert::after { content:"×"; font-size:20px; position:absolute; top:50%; right:15px; transform:translateY(-50%); cursor:pointer; font-weight:bold; }
@keyframes fadeSlide { from{opacity:0;transform:translateY(-10px);} to{opacity:1;transform:translateY(0);} }

.card-verifikasi { background-color:#fff; padding:25px 30px; border-radius:8px; width:100%; max-width:1000px; box-shadow:0 4px 12px rgba(0,0,0,0.05); }
.card-verifikasi h2 { font-size:20px; font-weight:600; margin-bottom:20px; color:#2c3e59; text-align:center; }

.table-wrapper { width:100%; overflow-x:auto; }
.table-verifikasi { width:100%; border-collapse:collapse; background-color:#f9f9f9; table-layout:fixed; min-width:400px; }
.table-verifikasi th { background-color:#1D3557; color:#fff; padding:12px; font-size:14px; font-weight:600; text-align:center; }
.table-verifikasi td { border:1px solid #ddd; padding:10px 12px; font-size:14px; text-align:center; word-wrap:break-word; }
.status-text { font-size:14px; font-weight:500; color:#2c3e59; }

.btn-setuju, .btn-tolak { padding:7px 14px; border:none; border-radius:5px; color:#fff; cursor:pointer; font-size:13px; font-weight:500; transition:0.2s; }
.btn-setuju { background:#1f80e0; } .btn-setuju:hover { background:#1666b0; }
.btn-tolak { background:#f88b2b; } .btn-tolak:hover { background:#d06a1e; }
.action-buttons { display:flex; justify-content:center; gap:10px; }

.toggle-buttons { display:flex; gap:10px; margin-bottom:10px; }
.toggle-buttons button { padding:8px 18px; border:none; border-radius:5px; cursor:pointer; background:#1f80e0; color:#fff; font-weight:500; transition:0.2s; }
.toggle-buttons button:hover { background:#1666b0; }
.toggle-buttons button.active { background:#145a8a; }

.filter-tanggal { margin-bottom:20px; }
.filter-tanggal form { display:flex; gap:10px; align-items:center; }
.filter-tanggal input[type="date"] { padding:7px 10px; border-radius:5px; border:1px solid #ccc; }
.filter-tanggal button { padding:7px 14px; border:none; border-radius:5px; background:#1f80e0; color:#fff; cursor:pointer; }
</style>
@endsection

@section('content')

@if(session('success')) <div class="alert alert-success" id="alertBox">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert alert-danger" id="alertBox">{{ session('error') }}</div> @endif

<div class="toggle-buttons">
    <button id="btnKCP" class="active">KCP Transfer</button>
    <button id="btnTransaksi">Transaksi KCP</button>
</div>

{{-- Filter Tanggal --}}
<div class="filter-tanggal">
    <form method="GET" action="{{ route('spv.verifikasi') }}">
        <input type="date" name="tanggal" value="{{ request('tanggal', date('Y-m-d')) }}"/>
        <button type="submit">Filter</button>
    </form>
</div>

{{-- Tabel KCP Transfer --}}
<div class="card-verifikasi" id="tableKCP">
    <h2>Verifikasi KCP Transfer</h2>
    <div class="table-wrapper">
        <table class="table-verifikasi">
            <thead>
                <tr>
                    <th>No</th><th>Nama KCP</th><th>Jumlah Transfer</th><th>Tanggal Transfer</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no=1; @endphp
                @foreach($transfers as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->nama_kcp ?? '-' }}</td>
                    <td>Rp {{ number_format(preg_replace('/[^0-9]/','',$item->nominal_transfer ?? 0),0,',','.') }}</td>
                    <td>{{ $item->tanggal_transfer }}</td>
                    <td><span class="status-text">{{ $item->status }}</span></td>
                    <td>
                        @if(strtolower($item->status)=='pending')
                        <div class="action-buttons">
                            <form action="{{ route('transfer.setuju',$item->id) }}" method="POST">@csrf
                                <button class="btn-setuju">Setuju</button>
                            </form>
                            <form action="{{ route('transfer.tolak',$item->id) }}" method="POST">@csrf
                                <button class="btn-tolak">Tolak</button>
                            </form>
                        </div>
                        @else <span class="text-muted">Selesai</span> @endif
                    </td>
                </tr>
                @endforeach
                @if($transfers->isEmpty()) <tr><td colspan="6" style="text-align:center;">Tidak ada data transfer</td></tr> @endif
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Transaksi KCP --}}
<div class="card-verifikasi" id="tableTransaksi" style="display:none">
    <h2>Verifikasi Transaksi KCP</h2>
    <div class="table-wrapper">
        <table class="table-verifikasi">
            <thead>
                <tr><th>No</th><th>Nama KCP</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @php $no=1; @endphp
                @forelse($kcpData as $kcp => $items)
                    @foreach($items as $i)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $kcp }}</td>
                        <td><span class="status-text">{{ $i['request'] }}</span></td>
                        <td>
                            @if(in_array(strtolower($i['request']), ['pending','waiting']))
                            <div class="action-buttons">
                                <form action="{{ route('spv.setuju_transaksi', $i['id']) }}" method="POST">@csrf
                                    <button class="btn-setuju">Setuju</button>
                                </form>
                                <!-- <form action="{{ route('spv.tolak_transaksi', $i['id']) }}" method="POST">@csrf
                                    <button class="btn-tolak">Tolak</button> -->
                                </form>
                            </div>
                            @else <span class="text-muted">Selesai</span> @endif
                        </td>
                    </tr>
                    @endforeach
                @empty
                    <tr><td colspan="4" style="text-align:center;">Tidak ada transaksi hari ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
// Auto close alert
const alertBox = document.getElementById("alertBox");
if(alertBox){
    setTimeout(()=>{ alertBox.style.opacity="0"; setTimeout(()=>alertBox.remove(),300); },3000);
    alertBox.addEventListener("click",()=>alertBox.remove());
}

// Toggle tabel
const btnKCP = document.getElementById('btnKCP');
const btnTransaksi = document.getElementById('btnTransaksi');
const tableKCP = document.getElementById('tableKCP');
const tableTransaksi = document.getElementById('tableTransaksi');

btnKCP.addEventListener('click', ()=>{
    tableKCP.style.display = 'block';
    tableTransaksi.style.display = 'none';
    btnKCP.classList.add('active');
    btnTransaksi.classList.remove('active');
});
btnTransaksi.addEventListener('click', ()=>{
    tableKCP.style.display = 'none';
    tableTransaksi.style.display = 'block';
    btnTransaksi.classList.add('active');
    btnKCP.classList.remove('active');
});
</script>

@endsection
