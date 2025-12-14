@extends('user.layout_user')

@section('title', 'Pengosongan Kas')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/pengosongan_kas.css') }}">
<style>
.alert-success, .alert-danger {
    padding: 10px 15px;
    border-radius: 4px;
    margin-bottom: 15px;
}
.alert-success { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
.alert-danger { background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }

.main { display: flex; justify-content: center; padding: 20px 0; }
.form-container { width: 100%; max-width: 700px; background: white; padding: 25px; border-radius: 12px; box-shadow: 0px 5px 15px rgba(0,0,0,0.08); }
.form-container h2 { text-align: center; margin-bottom: 20px; color: #f5821f; font-weight: 700; }
.form-group { margin-bottom: 15px; }
.form-group label { font-weight: 600; display: block; margin-bottom: 6px; }
.form-group input, select { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #bbb; font-size: 14px; box-sizing: border-box; }
.inline-input { display: flex; align-items: center; gap: 6px; }
.inline-input span { font-weight: bold; }
.divider { width: 100%; height: 1px; background: #ddd; margin: 20px 0; }
.fisik-row { display: flex; gap: 8px; margin-bottom: 10px; align-items: center; }
.fisik-row label { width: 120px; font-weight: 600; }
.fisik-row input { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #bbb; }
.remove-fisik { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; }
.remove-fisik:hover { background: #c0392b; }
.total-row, .total-pecahan-row { display: flex; align-items: center; gap: 6px; font-weight: 600; margin-top: 10px; }
.total-row input, .total-pecahan-row input { padding: 8px; width: 150px; border-radius: 6px; border: 1px solid #bbb; }
.pecahan-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-top: 10px; }
.pecahan-grid div label { font-weight: 600; }
.pecahan-input { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #bbb; box-sizing: border-box; }
.selisih-row { display: flex; gap: 20px; margin-top: 20px; }
.selisih-row div { width: 100%; }
.keterangan-selisih {
    margin-bottom: 20px;
}
.keterangan-selisih label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

/* Wrapper untuk input dan error supaya error muncul di bawah input */
.input-error-wrapper {
    display: block;
    width: 100%;
    position: relative;
}

/* Input keterangan */
#keterangan_selisih {
    width: 100%;
    box-sizing: border-box;
}

/* Style untuk pesan error di bawah input */
#error_keterangan {
    display: block;
    color: #a94442;            /* merah gelap */
    background-color: #f2dede; /* merah muda lembut */
    border: 1px solid #ebccd1; /* border merah */
    padding: 8px 12px;
    margin-top: 6px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    width: 100%;
    box-sizing: border-box;
}

/* Button simpan */
.btn-simpan {
    width: 100%;
    padding: 12px;
    margin-top: 25px;
    background-color: #f5821f;
    color: white;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    letter-spacing: .5px;
    transition: background-color 0.3s ease;
}
.btn-simpan:hover {
    background-color: #d57017;
}
</style>
@endsection

@section('content')
<div class="main">
    <div class="form-container">
        <h2>Pengosongan Kas</h2>

        {{-- Alert Success/Error --}}
        @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert-danger">{{ session('error') }}</div>
        @endif

        <form id="form-kas" action="{{ route('user.pengosongan_kas.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kas Hari ini :</label>
                <input type="text" name="kas_hari_ini" class="rupiah-input" value="{{ old('kas_hari_ini') }}">
            </div>

            <div class="form-group">
                <label>Kas Yang di Setor :</label>
                <input type="text" name="kas_setor" class="rupiah-input" value="{{ old('kas_setor') }}">
            </div>

            <div class="form-group">
                <label>Panjar BPM :</label>
                <input type="text" name="panjar_bpm" class="rupiah-input" value="{{ old('panjar_bpm') }}">
            </div>

            <div class="divider"></div>

            <div class="form-group">
                <label>Amprah Hari ini :</label>
                <div class="inline-input">
                    <span>Rp.</span>
                    <input type="text" name="amprah_hari_ini" id="amphrah" value="{{ old('amprah_hari_ini') }}">
                </div>
            </div>

            <h3>Fisik BPM :</h3>
            <div class="fisik-row">
                <label>Pilih Fisik BPM:</label>
                <select id="fisik-select">
                    <option value="">-- Pilih --</option>
                    <option value="materai">Materai</option>
                    <option value="prangko">Prangko</option>
                    <option value="kartu_pos">Kartu Pos</option>
                    <option value="sampul">Sampul</option>
                </select>
            </div>
            <div id="fisik-input-container"></div>

            <div class="total-row">
                <label>Total BPM :</label>
                <span>Rp.</span>
                <input type="text" id="total_rupiah" name="total_bpm" readonly value="{{ old('total_bpm', 0) }}">
            </div>

            <div class="divider"></div>

            <div class="total-pecahan-row">
                <label>Total Pecahan :</label>
                <span>Rp.</span>
                <input type="text" id="total_pecahan" readonly value="{{ old('total_pecahan', 0) }}">
            </div>

            <h3>Pecahan :</h3>
            <div class="pecahan-grid">
                @php
                $pecahans = [100000, 75000, 50000, 20000, 10000, 5000, 2000, 1000, 'lainnya'];
                @endphp
                @foreach($pecahans as $p)
                <div>
                    <label>Rp.{{ is_numeric($p) ? number_format($p, 0, ',', '.') : $p }}</label>
                    <input type="text" class="pecahan-input" name="pecahan_{{ $p }}" value="{{ old('pecahan_'.$p) }}">
                </div>
                @endforeach
            </div>

            <div class="selisih-row">
                <div>
                    <label>Selisih Kas :</label>
                    <span id="selisih_kas">{{ old('selisih_kas', 0) }}</span>
                    <input type="hidden" name="selisih_kas" id="selisih_kas_hidden" value="{{ old('selisih_kas', 0) }}">
                </div>
                <div>
                    <label>Selisih BPM :</label>
                    <span id="selisih_bpm">{{ old('selisih_bpm', 0) }}</span>
                    <input type="hidden" name="selisih_bpm" id="selisih_bpm_hidden" value="{{ old('selisih_bpm', 0) }}">
                </div>
            </div>

            <div class="form-group keterangan-selisih">
                <label for="keterangan_selisih">Keterangan Selisih :</label>
                <div class="input-error-wrapper">
                    <input type="text" name="keterangan_selisih" id="keterangan_selisih" placeholder="Masukkan Keterangan Selisih" value="{{ old('keterangan_selisih') }}">
                    {{-- Pesan error akan ditambahkan di sini --}}
                </div>
            </div>

            <button class="btn-simpan" type="submit">Simpan</button>
        </form>
    </div>
</div>

<script>
function formatRupiahInput(angka){ return angka.replace(/\B(?=(\d{3})+(?!\d))/g, "."); }
function parseRupiah(angka){ return parseInt(angka.replace(/\./g,"")) || 0; }
function formatRupiah(angka){ return angka.toLocaleString('id-ID'); }

const form = document.getElementById('form-kas');
const kasHariIniInput = form.querySelector('input[name="kas_hari_ini"]');
const kasSetorInput = form.querySelector('input[name="kas_setor"]');
const panjarInput = form.querySelector('input[name="panjar_bpm"]');
const amprahInput = document.getElementById('amphrah');
const selisihKasSpan = document.getElementById('selisih_kas');
const selisihKasHidden = document.getElementById('selisih_kas_hidden');
const selisihBpmSpan = document.getElementById('selisih_bpm');
const selisihBpmHidden = document.getElementById('selisih_bpm_hidden');
const keteranganInput = document.getElementById('keterangan_selisih');
const totalRupiah = document.getElementById('total_rupiah');
const totalPecahanInput = document.getElementById('total_pecahan');

// ===== FUNGSI =====
function hitungSelisihKas(){
    const selisih = parseRupiah(kasHariIniInput.value) - parseRupiah(kasSetorInput.value);
    selisihKasSpan.textContent = formatRupiah(selisih);
    selisihKasHidden.value = selisih;
}

function hitungTotalBPM(){
    let totalFisik = 0;
    document.querySelectorAll('.bpm-rp').forEach(i => totalFisik += parseRupiah(i.value));
    totalFisik += parseRupiah(amprahInput.value);
    totalRupiah.value = formatRupiah(totalFisik);
    hitungSelisihBPM();
}

function hitungSelisihBPM(){
    const totalPecahan = parseRupiah(totalPecahanInput.value); 
    const selisih = parseRupiah(panjarInput.value) - (parseRupiah(totalRupiah.value) + totalPecahan);
    selisihBpmSpan.textContent = formatRupiah(selisih);
    selisihBpmHidden.value = selisih;
}

// ===== EVENT INPUT =====
[kasHariIniInput, kasSetorInput].forEach(input=>{
    input.addEventListener('input', function(){
        this.value = formatRupiahInput(this.value.replace(/\D/g,""));
        hitungSelisihKas();
    });
});

[amprahInput, panjarInput].forEach(input=>{
    input.addEventListener('input', function(){
        this.value = formatRupiahInput(this.value.replace(/\D/g,""));
        hitungTotalBPM();
    });
});

document.querySelectorAll('.pecahan-input').forEach(input=>{
    input.addEventListener('input', function(){
        this.value = formatRupiahInput(this.value.replace(/\D/g,""));
        let totalPecahan = 0;
        document.querySelectorAll('.pecahan-input').forEach(i=> totalPecahan += parseRupiah(i.value));
        totalPecahanInput.value = formatRupiah(totalPecahan);
        hitungSelisihBPM();
    });
});

// ===== FISIK DINAMIS =====
const fisikSelect = document.getElementById('fisik-select');
const fisikContainer = document.getElementById('fisik-input-container');
const fisikData = { materai:'Materai', prangko:'Prangko', kartu_pos:'Kartu Pos', sampul:'Sampul' };

fisikSelect.addEventListener('change', ()=>{
    const key = fisikSelect.value;
    if(!key) return;

    const div = document.createElement('div');
    div.classList.add('fisik-row');
    div.innerHTML = `
        <label>${fisikData[key]}</label>
        <input type="text" class="fisik-keping" placeholder="Keping/Lembar">
        <input type="text" class="fisik-harga" placeholder="Harga per Keping">
        <input type="text" class="bpm-rp" placeholder="Total Rp." readonly>
        <button type="button" class="remove-fisik">Hapus</button>
    `;
    fisikContainer.appendChild(div);

    const keping = div.querySelector('.fisik-keping');
    const harga = div.querySelector('.fisik-harga');
    const total = div.querySelector('.bpm-rp');
    const removeBtn = div.querySelector('.remove-fisik');

    function hitungFisik(){
        total.value = formatRupiah(parseRupiah(keping.value)*parseRupiah(harga.value));
        hitungTotalBPM();
    }

    [keping,harga].forEach(input=>{
        input.addEventListener('input', function(){
            this.value = formatRupiahInput(this.value.replace(/\D/g,''));
            hitungFisik();
        });
    });

    removeBtn.addEventListener('click', ()=>{
        div.remove();
        hitungTotalBPM();
    });

    fisikSelect.value = '';
});

// ===== VALIDASI TANPA HILANGKAN DATA =====
form.addEventListener('submit', function(e){
    e.preventDefault();
    hitungSelisihKas();
    hitungTotalBPM();

    const selKas = parseRupiah(selisihKasHidden.value);
    const selBpm = parseRupiah(selisihBpmHidden.value);
    const ket = keteranganInput.value.trim();

    // hapus error lama jika ada
    const err = document.getElementById('error_keterangan');
    if(err) err.remove();
    keteranganInput.style.border = '';

    const wrapper = keteranganInput.parentNode; // input-error-wrapper

    if((selKas !== 0 || selBpm !== 0) && ket === ''){
        const span = document.createElement('span');
        span.id = 'error_keterangan';
        span.textContent = 'Ada selisih! Harap isi Keterangan Selisih terlebih dahulu.';
        span.style.color = '#a94442';
        span.style.backgroundColor = '#f2dede';
        span.style.border = '1px solid #ebccd1';
        span.style.padding = '8px 12px';
        span.style.marginTop = '6px';
        span.style.borderRadius = '6px';
        span.style.fontSize = '13px';
        span.style.fontWeight = '500';
        span.style.display = 'block';
        span.style.width = '100%';
        span.style.boxSizing = 'border-box';

        keteranganInput.style.border = '2px solid #a94442';
        wrapper.appendChild(span);
        keteranganInput.focus();
        return; // stop submit supaya data tidak hilang
    }

    // submit jika valid
    this.submit();
});
</script>
@endsection
