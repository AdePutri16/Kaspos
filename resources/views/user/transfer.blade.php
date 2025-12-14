@extends('user.layout_user')

@section('title', 'Input Transfer')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/nominal.css') }}">
@endsection

@section('content')
<div class="transfer-form-container">
  <h2>Input Nominal Transfer</h2>

  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
  @endif

  <form action="{{ route('transfer.store') }}" method="POST">
    @csrf

    <!-- Nominal Transfer -->
    <div class="form-group nominal-group">
      <input type="text" name="nominal_transfer" id="nominal" 
             value="{{ old('nominal_transfer') }}" placeholder=" " required>
      <span class="rp-label">Rp</span>
      <label class="label-nominal">Nominal Transfer</label>
    </div>

    <!-- Tanggal Transfer -->
    <div class="form-group">
      <input type="date" name="tanggal_transfer"
             value="{{ old('tanggal_transfer') ?? date('Y-m-d') }}" placeholder=" " required>
      <label>Tanggal Transfer</label>
    </div>

    <button type="submit">Kirim</button>
  </form>
</div>

<script>
const nominal = document.getElementById("nominal");

function formatRibuan(angka) {
    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

nominal.addEventListener("input", function () {
    let value = this.value.replace(/[^0-9]/g, "");
    this.value = formatRibuan(value);
});

document.querySelector("form").addEventListener("submit", function () {
    nominal.value = nominal.value.replace(/\./g, "");
});

document.querySelectorAll('.alert').forEach(alert => {
  alert.addEventListener('click', () => alert.remove());
});
</script>
@endsection
