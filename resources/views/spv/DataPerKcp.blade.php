@extends('spv.layout_spv')

@section('title', 'Data Per KCP')
@section('page_title', 'Data Per KCP')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_spv/DataPerKcp.css') }}">
@endsection

@section('content')
<div class="data-container">
    <div class="search-bar">
        <input type="text" placeholder="Silahkan Mencari Nama KCP" id="searchInput">
    </div>

    <table class="data-table" id="kcpTable">
        <thead>
            <tr>
                <th>Nama Kantor Cabang Pembantu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kantorCabang as $kcp)
            <tr>
                <td>KCP {{ $kcp->kantor_cabang }}</td>
                <td>
                    <a href="{{ route('spv.DataPerKcp', strtolower($kcp->kantor_cabang)) }}" class="btn-lihat">Lihat</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#kcpTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
