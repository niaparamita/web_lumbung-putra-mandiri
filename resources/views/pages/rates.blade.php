@extends('layouts.app')
@section('title', 'Kurs Mata Uang')
@php
    use App\Models\Setting;
    $s = Setting::allValues();
    $waMain = Setting::whatsappNumbers()[0] ?? null;
@endphp

@section('content')
<section class="phead">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / Kurs Mata Uang</p>
        <h1>Kurs Mata Uang</h1>
        <p>Nilai tukar mata uang asing terhadap Rupiah di {{ $s['company_name'] ?? '' }}. <b style="color:#fff">@include('partials.rates-date')</b></p>
    </div>
</section>

<section class="band">
    <div class="wrap rl">
        <div>
            <div class="tools">
                <div class="search">
                    <svg class="ic"><use href="#i-search"/></svg>
                    <input id="q" type="search" placeholder="Cari mata uang, mis. USD atau Yen" aria-label="Cari mata uang">
                </div>
                @if ($waMain)
                    <a class="more" href="https://wa.me/{{ $waMain }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Tanya best rate</a>
                @endif
            </div>
            <div class="card tcard">
                @include('partials.rates-table', ['tableId' => 'rates'])
                <div class="empty" id="noRes" hidden>Tidak ada mata uang yang cocok.</div>
                <div class="legend">
                    @if ($showBuySell)
                        <span><b>Kami beli</b>: kurs saat Anda menukar valas ke Rupiah.</span>
                        <span><b>Kami jual</b>: kurs saat Anda membeli valas dengan Rupiah.</span>
                    @else
                        <span><b>Kurs</b>: nilai Rupiah untuk 1 unit mata uang asing.</span>
                    @endif
                    @if (filled($s['rate_note'] ?? null))<span>{{ $s['rate_note'] }}</span>@endif
                </div>
            </div>
        </div>

        <aside class="card card-grad calc" aria-labelledby="calcT">
            <h3 id="calcT"><svg class="ic"><use href="#i-calc"/></svg>Kalkulator Estimasi</h3>
            @if ($showBuySell)
                <span style="font-weight:600;font-size:15px">Saya ingin</span>
                <div class="seg" role="radiogroup" aria-label="Jenis transaksi">
                    <label><input type="radio" name="mode" value="sell" checked><span>Jual valas</span></label>
                    <label><input type="radio" name="mode" value="buy"><span>Beli valas</span></label>
                </div>
            @endif
            <label for="cCur">Mata uang
                <select id="cCur">
                    @foreach ($currencies as $c)
                        <option value="{{ $c->code }}" data-buy="{{ (float) $c->buy_rate }}" data-sell="{{ (float) ($c->hasSpread() ? $c->sell_rate : $c->buy_rate) }}" data-unit="{{ $c->unit }}">{{ $c->code }} · {{ $c->name }}</option>
                    @endforeach
                </select>
            </label>
            <label for="cAmt">Jumlah valas<input id="cAmt" type="number" inputmode="decimal" min="0" step="any" value="100"></label>
            <div class="result" aria-live="polite">
                <small id="cLbl">Estimasi dalam Rupiah</small>
                <strong id="cOut">-</strong>
                <small id="cRate"></small>
            </div>
            <p class="cap muted" style="margin-top:12px">Hanya estimasi. Nilai final mengikuti kurs saat transaksi di kantor.</p>
        </aside>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const fmt = n => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(n);
    const sel = document.getElementById('cCur'), amt = document.getElementById('cAmt');
    const out = document.getElementById('cOut'), lbl = document.getElementById('cLbl'), info = document.getElementById('cRate');
    const modes = document.querySelectorAll('input[name=mode]');
    function calc() {
        const o = sel.selectedOptions[0];
        if (!o) { out.textContent = '-'; return; }
        const m = document.querySelector('input[name=mode]:checked');
        const mode = m ? m.value : 'single';
        // "sell" = pelanggan menjual valas -> kurs beli kami; "buy" = pelanggan membeli valas -> kurs jual kami
        const rate = parseFloat(mode === 'buy' ? o.dataset.sell : o.dataset.buy);
        const unit = parseFloat(o.dataset.unit) || 1, qty = parseFloat(amt.value) || 0;
        lbl.textContent = mode === 'sell' ? 'Anda menerima (estimasi)' : mode === 'buy' ? 'Anda membayar (estimasi)' : 'Estimasi dalam Rupiah';
        out.textContent = 'Rp ' + fmt(Math.round(qty * rate / unit));
        info.textContent = fmt(qty) + ' ' + o.value + ' × kurs Rp ' + fmt(rate) + (unit > 1 ? ' per ' + fmt(unit) : '');
    }
    [sel, amt, ...modes].forEach(el => el.addEventListener('input', calc));
    calc();

    // Pencarian di tabel kurs
    const q = document.getElementById('q'), rows = document.querySelectorAll('#rates tbody tr[data-search]'), none = document.getElementById('noRes');
    q.addEventListener('input', () => {
        const v = q.value.trim().toLowerCase(); let shown = 0;
        rows.forEach(r => { const ok = !v || r.dataset.search.includes(v); r.hidden = !ok; if (ok) shown++; });
        none.hidden = shown > 0;
    });
})();
</script>
@endpush
