@extends('user.layout_user')

@section('title', 'KasPos | Transfer')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/status.css') }}">

<style>
/* ALERT STYLE */
.alert {
    padding: 12px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    position: relative;
    animation: fadeSlide 0.3s ease;
}

.alert-success {
    background-color: #e0f8e9;
    color: #2d7a2d;
    border: 1px solid #8ad48a;
}

/* Tombol close */
.alert::after {
    content: "×";
    position: absolute;
    top: 50%;
    right: 15px;
    transform: translateY(-50%);
    cursor: pointer;
    font-weight: bold;
    font-size: 18px;
}

@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@endsection

@section('content')
<div class="transfer-container">
  <div class="transfer-header">
    <h2>Transfer</h2>
    <a href="{{ route('transfer.create') }}" class="btn-input">Input Nominal Transfer</a>
  </div>

  {{-- ALERT BERHASIL --}}
  @if(session('success'))
    <div class="alert alert-success" id="alertSuccess">
      {{ session('success') }}
    </div>
  @endif

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Nominal Transfer</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($transfers as $index => $transfer)
        <tr>
          <td>{{ $index + 1 }}.</td>

          <td>{{ \Carbon\Carbon::parse($transfer->tanggal_transfer)->translatedFormat('d F Y') }}</td>

          <!-- FORMAT Rp 1.000.000 -->
          <td>Rp {{ number_format($transfer->nominal_transfer, 0, ',', '.') }}</td>

          <td>
            @if($transfer->status == 'pending')
              <span class="status pending">Pending</span>
            @elseif($transfer->status == 'disetujui')
              <span class="status disetujui">Disetujui</span>
            @elseif($transfer->status == 'ditolak')
              <span class="status ditolak">Ditolak</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" style="text-align:center;">Belum ada data transfer.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<script>
  // Agar alert bisa ditutup manual
  const alertBox = document.getElementById("alertSuccess");
  if (alertBox) {
      alertBox.addEventListener("click", function () {
          alertBox.remove();
      });

      // AUTO CLOSE setelah 3 detik
      setTimeout(() => {
          if (alertBox) alertBox.remove();
      }, 3000);
  }
</script>

@endsection
