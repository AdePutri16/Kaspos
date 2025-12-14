@extends('user.layout_user')

@section('title', 'Transaksi')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/transaksi.css') }}?v={{ time() }}">
<style>
/* ---- CSS asli kamu tetap dipertahankan (tidak dipotong) ---- */
.hapus-baris-btn { background-color:#e74c3c;color:#fff;border:none;padding:4px 8px;border-radius:4px;cursor:pointer; }
.hapus-baris-btn:hover{background-color:#c0392b;}
.btn-tambah-kategori{margin-top:10px;padding:6px 12px;background:#3498db;color:#fff;border:none;border-radius:4px;cursor:pointer;}
.btn-tambah-kategori:hover{background:#2980b9;}
.btn-simpan{margin-top:15px;padding:8px 16px;background:#27ae60;color:#fff;border:none;border-radius:4px;cursor:pointer;}
.btn-simpan:hover{background:#1e8449;}
.transaksi-container{padding:20px;}
.transaksi-form table{width:100%;border-collapse:collapse;margin-top:15px;}
.transaksi-form table th,.transaksi-form table td{border:1px solid #ccc;padding:8px;text-align:left;}
.total-row{font-weight:bold;background-color:#f2f2f2;}
.popup{position:fixed;top:0;left:0;width:100%;height:100%;background: rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:9999;}
.popup-content{background:#fff;padding:20px 40px;border-radius:10px;text-align:center;font-size:18px;color:#27ae60;}
.popup-check{font-size:50px;display:block;margin-bottom:10px;}
</style>
@endsection

@section('content')
<div class="transaksi-container">
<h2>Transaksi</h2>

@if ($errors->any())
<div style="color:red;margin-bottom:15px;">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('success'))
<div id="popup" class="popup">
    <div class="popup-content">
        <span class="popup-check">&#10004;</span>
        <p>{{ session('success') }}</p>
    </div>
</div>
<script>setTimeout(()=>{ document.getElementById('popup').style.display='none'; },2500);</script>
@endif

{{-- ================================
     STATUS TRANSAKSI HARI INI
     ================================ --}}

@php
    $statusHariIni = $transaksiHariIni->first()->request ?? null;
@endphp

{{-- 🔥 BAGIAN PENTING — Logika Tampilkan Form / Tombol SPV --}}
@if($sudahTransaksi)

    <div style="padding:15px;background:#e8ffe6;border-left:6px solid #27ae60;margin-bottom:20px;">
        <b>Anda sudah melakukan transaksi hari ini.</b><br>
        Silahkan ajukan persetujuan ke SPV.
    </div>

    <form action="{{ route('user.transaksi.request') }}" method="POST">
        @csrf
        <button class="btn-simpan" style="background:#f39c12;">Minta Persetujuan SPV</button>
    </form>

{{-- Tampilkan Kas --}}
    <div style="margin-top:15px;padding:10px;border:1px solid #ccc;border-radius:6px;background:#f9f9f9;">
        <p><b>Kas Sisa Kemarin:</b> {{ 'Rp '.number_format($kasKemarin,0,',','.') }}</p>
        <p><b>Kas Hari Ini:</b> {{ 'Rp '.number_format($kasHariIni,0,',','.') }}</p>
    </div>

@else

<form action="{{ route('user.transaksi.store') }}" method="POST" class="transaksi-form">
@csrf
<div style="margin-bottom:15px;">
    <label style="font-weight:600;">Tanggal Transaksi</label>
    <input type="date" name="tanggal" id="tanggalTransaksi" required style="padding:8px;border:1px solid #ccc;border-radius:6px;width:100%;" value="{{ date('Y-m-d') }}">
</div>

<table>
<thead>
<tr>
<th>Kategori</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th><th>Pemasukan</th><th>Pengeluaran</th><th>Aksi</th>
</tr>
</thead>

<tbody id="transaksiBody">

<tr class="transaksi-item">
<td><select name="kategori[]" class="kategori-select" required><option value="">-- Pilih Kategori --</option></select></td>
<td><select name="jenis[]" class="jenis-select"><option value="Pemasukan">Pemasukan</option><option value="Pengeluaran">Pengeluaran</option></select></td>
<td><input type="text" name="keterangan[]" ></td>
<td><input type="number" name="jumlah[]" ></td>
<td><input type="text" name="pemasukan[]" class="rupiah-input" value="Rp "></td>
<td><input type="text" name="pengeluaran[]" class="rupiah-input" value="Rp "></td>
<td><button type="button" class="hapus-baris-btn">Hapus</button></td>
</tr>

{{-- Template Row --}}
<tr class="transaksi-item template-row" style="display:none;">
<td><select name="kategori[]" class="kategori-select" required><option value="">-- Pilih Kategori --</option></select></td>
<td><select name="jenis[]" class="jenis-select"><option value="Pemasukan">Pemasukan</option><option value="Pengeluaran">Pengeluaran</option></select></td>
<td><input type="text" name="keterangan[]" ></td>
<td><input type="number" name="jumlah[]" ></td>
<td><input type="text" name="pemasukan[]" class="rupiah-input" value="Rp "></td>
<td><input type="text" name="pengeluaran[]" class="rupiah-input" value="Rp "></td>
<td><button type="button" class="hapus-baris-btn">Hapus</button></td>
</tr>

</tbody>

<tfoot>
<tr class="total-row"><td colspan="4">Total</td><td id="totalPemasukan">Rp </td><td id="totalPengeluaran">Rp </td><td></td></tr>
</tfoot>
</table>

<button type="button" id="addRowBtn" class="btn-tambah-kategori">+ Tambah Baris</button><br>
<button type="submit" class="btn-simpan">SIMPAN</button>
</form>

<div style="margin-top:15px;padding:10px;border:1px solid #ccc;border-radius:6px;background:#f9f9f9;">
    <p><b>Kas Sisa Kemarin:</b> <span id="kasKemarin">{{ 'Rp '.number_format($kasKemarin,0,',','.') }}</span></p>
    <p><b>Kas Hari Ini:</b> <span id="kasHariIni">{{ 'Rp '.number_format($kasHariIni,0,',','.') }}</span></p>
</div>


@endif
</div>

<script>
const kategoriDB = @json($kategori->map(fn($k)=>['nama'=>$k->nama_kategori,'jenis'=>$k->jenis]));
// 🔥 Ambil kas hari ini dari controller sebagai dasar
let kasDasar = parseInt("{{ $kasHariIni }}") || 0;

// FORMAT RUPIAH
function formatRupiah(value){
    let numberString=value.replace(/[^,\d]/g,'');
    let split=numberString.split(',');
    let sisa=split[0].length % 3;
    let rupiah=split[0].substr(0,sisa);
    let ribuan=split[0].substr(sisa).match(/\d{3}/gi);
    if(ribuan){
        let separator=sisa?'.':'';
        rupiah += separator + ribuan.join('.');
    }
    rupiah = split[1] !== undefined ? rupiah+','+split[1] : rupiah;
    return rupiah ? 'Rp ' + rupiah : 'Rp ';
}
function parseRupiah(value){ return Number(value.replace(/[^0-9]/g,'')) || 0; }

// ====================
// TOTAL + KAS REALTIME
function updateTotals(){
    let totalPemasukan = 0, totalPengeluaran = 0;

    document.querySelectorAll('.transaksi-item:not(.template-row)').forEach(row=>{
        totalPemasukan += parseRupiah(row.querySelector('input[name="pemasukan[]"]').value);
        totalPengeluaran += parseRupiah(row.querySelector('input[name="pengeluaran[]"]').value);
    });

    document.getElementById('totalPemasukan').textContent = formatRupiah(totalPemasukan.toString());
    document.getElementById('totalPengeluaran').textContent = formatRupiah(totalPengeluaran.toString());

    // 🔥 kas hari ini realtime = kas dasar + total transaksi
    let kasHariIni = kasDasar + totalPemasukan - totalPengeluaran;
    document.getElementById('kasHariIni').textContent = formatRupiah(kasHariIni.toString());
}

// ====================
// KATEGORI / JENIS
function updateKategoriSelect(row){
    const jenis = row.querySelector('.jenis-select').value;
    const kategoriSelect = row.querySelector('.kategori-select');

    kategoriSelect.innerHTML="";
    let empty = document.createElement('option');
    empty.value = "";
    empty.textContent = "-- Pilih Kategori --";
    kategoriSelect.appendChild(empty);

    kategoriDB.filter(k=>k.jenis===jenis).forEach(k=>{
        let opt=document.createElement('option');
        opt.value=k.nama;
        opt.textContent=k.nama;
        kategoriSelect.appendChild(opt);
    });

    if(kategoriSelect.options.length>1) kategoriSelect.selectedIndex=1;
}

function toggleInputByJenis(row){
    const jenis=row.querySelector('.jenis-select').value;
    const pemasukan=row.querySelector('input[name="pemasukan[]"]');
    const pengeluaran=row.querySelector('input[name="pengeluaran[]"]');

    if(jenis==='Pemasukan'){
        pemasukan.readOnly=false;
        pengeluaran.readOnly=true;
        pengeluaran.value="Rp ";
    } else {
        pemasukan.readOnly=true;
        pengeluaran.readOnly=false;
        pemasukan.value="Rp ";
    }
}

// ====================
// INIT INPUTS
function initJenisSelects(){
    document.querySelectorAll('.jenis-select').forEach(select=>{
        const row = select.closest('.transaksi-item');
        updateKategoriSelect(row);
        toggleInputByJenis(row);

        select.addEventListener('change',()=>{
            updateKategoriSelect(row);
            toggleInputByJenis(row);
            updateTotals();
        });
    });
}

function initHapusButtons(){
    document.querySelectorAll('.hapus-baris-btn').forEach(btn=>{
        btn.addEventListener('click', function(){
            this.closest('.transaksi-item').remove();
            updateTotals();
        });
    });
}

function initRupiahInputs(){
    document.querySelectorAll('.rupiah-input').forEach(input=>{
        input.addEventListener('input', function(){
            let numeric = this.value.replace(/[^0-9]/g,'');
            this.value = formatRupiah(numeric);
            let pos = this.value.length;
            this.setSelectionRange(pos,pos);
            updateTotals();
        });
    });
}

// ====================
// ADD NEW ROW
function addNewRow(){
    const template=document.querySelector('.template-row');
    const clone=template.cloneNode(true);
    clone.style.display="";
    clone.classList.remove('template-row');

    clone.querySelectorAll('input').forEach(i=>{
        if(i.classList.contains('rupiah-input')) i.value="Rp ";
        else i.value="";
    });

    clone.querySelector('.jenis-select').value="Pemasukan";
    updateKategoriSelect(clone);
    toggleInputByJenis(clone);

    document.getElementById('transaksiBody').appendChild(clone);
    initRupiahInputs();

    clone.querySelector('.jenis-select').addEventListener('change', ()=>{
        updateKategoriSelect(clone);
        toggleInputByJenis(clone);
        updateTotals();
    });
    clone.querySelector('.hapus-baris-btn').addEventListener('click', ()=>{
        clone.remove();
        updateTotals();
    });
}

document.addEventListener('DOMContentLoaded',()=>{
    initRupiahInputs();
    initJenisSelects();
    initHapusButtons();
    updateTotals();
});

document.getElementById('addRowBtn').addEventListener('click', addNewRow);


const tanggalInput = document.getElementById('tanggalTransaksi');
tanggalInput.addEventListener('change', async function(){
    const tgl = this.value;
    if(!tgl) return;

    // ambil data kas via AJAX
    try {
        const res = await fetch(`{{ route('user.transaksi.kas') }}?tanggal=${tgl}`);
        const data = await res.json();

        // update kas di UI
        document.getElementById('kasKemarin').textContent = formatRupiah(data.kasKemarin.toString());
        kasDasar = data.kasHariIni || 0;
        updateTotals();

        // jika belum transaksi hari ini, kosongkan semua input
        if(!data.sudahTransaksi){
            document.querySelectorAll('.transaksi-item:not(.template-row)').forEach(row=>{
                row.querySelectorAll('input').forEach(i=>{
                    if(i.classList.contains('rupiah-input')) i.value="Rp ";
                    else i.value="";
                });
            });
        }
    } catch(err){
        console.error(err);
    }
});

</script>




@endsection
