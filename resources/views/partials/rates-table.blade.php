<div class="table-wrap">
    <table class="rates">
        <thead>
        <tr>
            <th>Mata Uang</th>
            <th class="num">Kami Beli</th>
            <th class="num">Kami Jual</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($currencies as $c)
            <tr>
                <td>
                    <span class="flag">{{ $c->flag }}</span>
                    <strong>{{ $c->code }}</strong>
                    <span class="muted">{{ $c->name }}@if($c->unit > 1) · per {{ number_format($c->unit, 0, ',', '.') }}@endif</span>
                </td>
                <td class="num">{{ \App\Models\Currency::rupiah($c->buy_rate) }}</td>
                <td class="num">{{ \App\Models\Currency::rupiah($c->sell_rate) }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">Belum ada data kurs.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@if ($ratesUpdatedAt)
    <p class="muted small">Diperbarui: {{ \Carbon\Carbon::parse($ratesUpdatedAt)->timezone(config('app.timezone'))->translatedFormat('l, d F Y H:i') }} WIB</p>
@endif
