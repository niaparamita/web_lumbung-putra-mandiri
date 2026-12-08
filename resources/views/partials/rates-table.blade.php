{{-- Variabel: $currencies, $showBuySell, $compact (opsional) --}}
@php use App\Models\Currency; @endphp
<table @class(['tbl', 'compact' => $compact ?? false]) id="{{ $tableId ?? '' }}">
    <thead>
    <tr>
        <th scope="col">Mata uang</th>
        @if ($showBuySell)
            <th scope="col">Kami beli</th>
            <th scope="col" class="sell">Kami jual</th>
        @else
            <th scope="col" class="rate">Kurs (Rp)</th>
        @endif
    </tr>
    </thead>
    <tbody>
    @forelse ($currencies as $c)
        <tr data-search="{{ strtolower($c->code.' '.$c->name.' '.$c->country) }}">
            <td>
                <div class="cur">
                    <span class="flag" aria-hidden="true">{{ $c->badge() }}</span>
                    <div><b>{{ $c->code }}</b><span class="nm">{{ $c->name }}@if ($c->unit > 1) · per {{ Currency::number($c->unit) }}@endif</span></div>
                </div>
            </td>
            <td class="num">{{ Currency::number($c->buy_rate) }}</td>
            @if ($showBuySell)
                <td class="num sell">{{ Currency::number($c->hasSpread() ? $c->sell_rate : $c->buy_rate) }}</td>
            @endif
        </tr>
    @empty
        <tr><td colspan="3" class="muted" style="text-align:center">Belum ada data kurs.</td></tr>
    @endforelse
    </tbody>
</table>
