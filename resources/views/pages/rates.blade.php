@extends('layouts.app')
@section('title', 'Kurs Mata Uang')
@php($s = \App\Models\Setting::allValues())

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Kurs Mata Uang</h1>
        <p>Nilai tukar mata uang asing terhadap Rupiah di {{ $s['company_name'] ?? '' }}.</p>
    </div>
</section>

<section class="section">
    <div class="container rates-layout">
        <div>
            @include('partials.rates-table')
            <div class="note">
                <strong>Keterangan:</strong>
                <ul>
                    <li><b>Kami Beli</b>: kurs saat Anda menukar valas ke Rupiah.</li>
                    <li><b>Kami Jual</b>: kurs saat Anda membeli valas dengan Rupiah.</li>
                </ul>
                <p>{{ $s['rate_note'] ?? '' }}</p>
            </div>
        </div>

        <div class="card calc" id="calc">
            <h3>Kalkulator Estimasi</h3>
            <label>Saya ingin
                <select id="calc-mode">
                    <option value="sell">Menukar valas ke Rupiah</option>
                    <option value="buy">Membeli valas dengan Rupiah</option>
                </select>
            </label>
            <label>Mata uang
                <select id="calc-currency">
                    @foreach ($currencies as $c)
                        <option value="{{ $c->code }}" data-buy="{{ $c->buy_rate }}" data-sell="{{ $c->sell_rate }}" data-unit="{{ $c->unit }}">{{ $c->flag }} {{ $c->code }} – {{ $c->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Jumlah valas
                <input type="number" id="calc-amount" min="0" step="any" value="100">
            </label>
            <div class="calc-result">
                <span>Estimasi</span>
                <strong id="calc-output">-</strong>
            </div>
            <p class="muted small">Hanya estimasi. Nilai final mengikuti kurs saat transaksi.</p>
        </div>
    </div>
</section>

<script>
(function () {
    const mode = document.getElementById('calc-mode');
    const cur = document.getElementById('calc-currency');
    const amt = document.getElementById('calc-amount');
    const out = document.getElementById('calc-output');
    const fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
    function calc() {
        const o = cur.selectedOptions[0];
        if (!o) { out.textContent = '-'; return; }
        // "sell" = pelanggan menjual valas -> pakai kurs beli kami; "buy" = pelanggan membeli -> kurs jual kami
        const rate = parseFloat(mode.value === 'sell' ? o.dataset.buy : o.dataset.sell);
        const unit = parseFloat(o.dataset.unit) || 1;
        const qty = parseFloat(amt.value) || 0;
        out.textContent = fmt.format(qty * rate / unit);
    }
    [mode, cur, amt].forEach(el => el.addEventListener('input', calc));
    calc();
})();
</script>
@endsection
