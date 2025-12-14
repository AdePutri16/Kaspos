@extends('user.layout_user')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/amprauser.css') }}">
@endsection

@section('content')
<div class="content-box">
    <h3>Ampra BPM</h3>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert-success" id="alert-success">Data berhasil disimpan</div>
    @endif

    <form action="{{ route('items.store') }}" method="POST" id="ampra-form">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="tanggal">Tanggal:</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal }}">
        </div>

        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Nama Item</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>
                        {{ $item['name'] }}
                        <input type="hidden" name="name[{{ $item['id'] }}]" value="{{ $item['name'] }}">
                        <input type="hidden" name="price[{{ $item['id'] }}]" value="{{ $item['price'] }}">
                    </td>
                    <td>
                        <input type="number" min="0" data-harga="{{ $item['price'] }}" name="quantity[{{ $item['id'] }}]" class="quantity-input">
                    </td>
                    <td><input type="text" class="subtotal" readonly></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td></td>
                    <td><input type="text" id="total" readonly></td>
                </tr>
            </tfoot>
        </table>

        <button type="submit">Simpan</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const subtotalInputs = document.querySelectorAll('.subtotal');
    const totalInput = document.getElementById('total');

    // Fungsi update subtotal & total
    function updateTotal() {
        let total = 0;
        quantityInputs.forEach((input, index) => {
            const qty = parseInt(input.value) || 0;
            const harga = parseInt(input.dataset.harga);
            const subtotal = qty * harga;
            subtotalInputs[index].value = subtotal.toLocaleString('id-ID');
            total += subtotal;
        });
        totalInput.value = total.toLocaleString('id-ID');
    }

    // Event input quantity
    quantityInputs.forEach(input => input.addEventListener('input', updateTotal));

    // Alert sukses hilang otomatis
    const alertBox = document.getElementById('alert-success');
    if(alertBox){
        setTimeout(() => {
            alertBox.style.display = 'none';
        }, 3000);
    }

    // ========================================================
    // Pindah ke input quantity berikutnya saat Enter / Tab
    // ========================================================
    quantityInputs.forEach((input, index) => {
        input.addEventListener('keydown', function(e) {
            if(e.key === 'Enter' || e.key === 'Tab') {
                e.preventDefault(); // cegah form submit / tab default
                let nextInput = quantityInputs[index + 1];
                if(nextInput) {
                    nextInput.focus();
                }
            }
        });
    });
});
</script>
@endsection
