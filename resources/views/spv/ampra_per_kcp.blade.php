@extends('spv.layout_spv')

@section('title', 'Ampra Per KCP')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_spv/amprakcp.css') }}">
@endsection

@section('content')
<div class="ampra-container">
    <h2>Ampra Per KCP</h2>

    {{-- FILTER TANGGAL --}}
    <form method="GET" action="{{ route('spv.ampra_per_kcp') }}">
        <label for="tanggal">Tanggal:</label>
        <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal }}">
        <button type="submit">Filter</button>
    </form>

    <div class="table-wrapper">
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th rowspan="2">Tanggal</th>
                    <th rowspan="2">Nama Petugas</th>
                    <th rowspan="2">KCP</th>
                    <th colspan="2">Materai</th>
                    <th colspan="2">Perangko</th>
                    <th colspan="3">Sampul</th>
                    <th rowspan="2">Kartu Pos</th>
                    <th rowspan="2">Subtotal</th>
                    <th rowspan="2">Code</th>
                    <th rowspan="2">Deal</th>
                    <th rowspan="2">Aksi</th>
                </tr>
                <tr>
                    <th>10.000</th>
                    <th>5.000</th>
                    <th>5.000</th>
                    <th>3.000</th>
                    <th>5.000</th>
                    <th>3.000</th>
                    <th>2.000</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->nama_kcp }}</td>
                    <td>{{ $item->materai10000 }}</td>
                    <td>{{ $item->materai5000 }}</td>
                    <td>{{ $item->perangko5000 }}</td>
                    <td>{{ $item->perangko3000 }}</td>
                    <td>{{ $item->sampul5000 }}</td>
                    <td>{{ $item->sampul3000 }}</td>
                    <td>{{ $item->sampul2000 }}</td>
                    <td>{{ $item->kartuPos600 }}</td>
                    <td>Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                    <td>{{ $item->code ?? '-' }}</td>
                    <td>{{ $item->deal ?? '-' }}</td>
                    <td>
                        <span class="edit-icon"
                            onclick="openModal('{{ $item->id }}','{{ $item->code }}','{{ $item->deal }}')">✏️</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="15" align="center">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL --}}
<div class="modal-bg" id="modalEdit" style="display:none;">
    <div class="modal-box">
        <h3>Edit Code & Deal</h3>

        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')

            <label for="editCode">Code</label>
            <input type="text" name="code" id="editCode">

            <label for="editDeal">Deal</label>
            <input type="text" name="deal" id="editDeal">

            <div class="modal-buttons">
                <button type="submit" class="btn-update">Update</button>
                <button type="button" onclick="closeModal()" class="btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, code, deal) {
    document.getElementById('editCode').value = code ?? '';
    document.getElementById('editDeal').value = deal ?? '';
    document.getElementById('editForm').action = `/spv/update-code-deal/${id}`;
    document.getElementById('modalEdit').style.display = 'flex';
}

function closeModal() {
    document.getElementById('modalEdit').style.display = 'none';
}
</script>

@endsection
