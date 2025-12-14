@extends('spv.layout_spv')

@section('title', 'Ampra SPV')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_spv/ampra_spv.css') }}">
@endsection

@section('content')
<div class="ampra-spv-container">

  <!-- 🔹 Header judul + tombol kembali sejajar -->
  <div class="header-section">
    <h2 class="page-title">
      <a href="{{ route('ampra') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i>
      </a>
      Ampra SPV
    </h2>
  </div>

  <table class="ampra-table">
    <thead>
      <tr>
        <th>Kategori</th>
        <th>Keping</th>
        <th>Harga</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Materai Rp10.000</td><td>2</td><td>Rp 20.000</td></tr>
      <tr><td>Perangko Rp5.000</td><td>2</td><td>Rp 10.000</td></tr>
      <tr><td>Perangko Rp3.000</td><td>1</td><td>Rp 3.000</td></tr>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="2" class="total-label">Total</td>
        <td class="total-value">Rp 33.000</td>
      </tr>
    </tfoot>
  </table>
</div>
@endsection
