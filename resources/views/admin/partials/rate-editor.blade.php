{{-- Tabel ubah kurs massal. Variabel: $currencies, $withActions (bool) --}}
@php use App\Models\Currency; @endphp
<form method="POST" action="{{ route('admin.rates.update') }}" id="rates-form">@csrf @method('PUT')</form>
<div class="panel no-pad">
    <div class="panel-head">
        <h2>Perbarui kurs</h2>
        <p class="muted small" style="margin:4px 0 0">Ubah angka langsung di tabel. Baris yang diubah ditandai kuning.
            <b>Kurs jual boleh dikosongkan</b>: jika kosong atau sama dengan kurs beli, website menampilkan satu kolom "Kurs".
            Mata uang dengan kurs 0 tidak tampil di website.</p>
    </div>
    <div class="scroll">
    <table class="table" id="rate-table">
        <thead><tr>
            <th>Mata uang</th><th class="r">Kurs beli (Rp)</th><th class="r">Kurs jual (Rp)</th><th>Tampil</th><th>Diperbarui</th>
            @if ($withActions)<th></th>@endif
        </tr></thead>
        <tbody>
        @forelse ($currencies as $c)
            @php($sell = $c->hasSpread() ? (float) $c->sell_rate : '')
            <tr @class(['inactive' => ! $c->is_active])>
                <td><div class="cur"><span class="flag">{{ $c->badge() }}</span><div><b>{{ $c->code }}</b><span class="muted small">{{ $c->name }}@if ($c->unit > 1) · per {{ Currency::number($c->unit) }}@endif</span></div></div>
                    @if ($c->is_active && (float) $c->buy_rate <= 0)<span class="badge warn">Kurs belum diisi</span>@endif</td>
                <td><input form="rates-form" type="number" step="0.01" min="0" inputmode="decimal" name="rates[{{ $c->id }}][buy_rate]" value="{{ old("rates.$c->id.buy_rate", (float) $c->buy_rate) }}" aria-label="Kurs beli {{ $c->code }}" data-k="buy"></td>
                <td><input form="rates-form" type="number" step="0.01" min="0" inputmode="decimal" name="rates[{{ $c->id }}][sell_rate]" value="{{ old("rates.$c->id.sell_rate", $sell) }}" placeholder="sama" aria-label="Kurs jual {{ $c->code }}" data-k="sell"><div class="rowerr" hidden></div></td>
                <td>
                    <input form="rates-form" type="hidden" name="rates[{{ $c->id }}][is_active]" value="0">
                    <label class="switch"><input form="rates-form" type="checkbox" name="rates[{{ $c->id }}][is_active]" value="1" @checked(old("rates.$c->id.is_active", $c->is_active)) aria-label="Tampilkan {{ $c->code }} di website"></label>
                </td>
                <td class="small muted num">{{ $c->updated_at?->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
                @if ($withActions)
                    <td><div class="actions">
                        <a href="{{ route('admin.currencies.edit', $c) }}" class="btn sm"><svg class="ic"><use href="#i-edit"/></svg>Ubah</a>
                        <form method="POST" action="{{ route('admin.currencies.destroy', $c) }}" onsubmit="return confirm('Hapus mata uang {{ $c->code }}? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf @method('DELETE')
                            <button class="btn sm danger" aria-label="Hapus {{ $c->code }}"><svg class="ic"><use href="#i-trash"/></svg></button>
                        </form>
                    </div></td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada mata uang.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    @if ($currencies->isNotEmpty())
        <div class="savebar">
            <span class="small muted" id="dirty">Belum ada perubahan.</span>
            <button type="reset" form="rates-form" class="btn" id="reset">Batalkan</button>
            <button type="submit" form="rates-form" class="btn gold" id="save">Simpan Semua Kurs</button>
        </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const rows = [...document.querySelectorAll('#rate-table tbody tr')];
    const form = document.getElementById('rates-form'), save = document.getElementById('save'), dirty = document.getElementById('dirty');
    if (!save) return;
    rows.forEach(tr => tr.querySelectorAll('input[form]').forEach(i => i.dataset.orig = i.type === 'checkbox' ? i.checked : i.value));
    function check() {
        let n = 0, bad = 0;
        rows.forEach(tr => {
            const inputs = [...tr.querySelectorAll('input[form]:not([type=hidden])')];
            if (!inputs.length) return;
            const changed = inputs.some(i => String(i.type === 'checkbox' ? i.checked : i.value) !== i.dataset.orig);
            tr.classList.toggle('changed', changed); if (changed) n++;
            const buy = parseFloat(tr.querySelector('[data-k=buy]').value), sellRaw = tr.querySelector('[data-k=sell]').value;
            const err = tr.querySelector('.rowerr'); let msg = '';
            if (isNaN(buy) || buy < 0) msg = 'Isi kurs beli (angka ≥ 0).';
            else if (sellRaw !== '' && parseFloat(sellRaw) < buy) msg = 'Kurs jual tidak boleh lebih kecil dari kurs beli.';
            err.hidden = !msg; err.textContent = msg; if (msg) bad++;
        });
        save.disabled = !n || bad > 0;
        dirty.textContent = bad ? bad + ' baris perlu diperbaiki.' : n ? n + ' baris diubah, belum disimpan.' : 'Belum ada perubahan.';
        dirty.style.color = bad ? 'var(--down)' : '';
    }
    document.getElementById('rate-table').addEventListener('input', check);
    form.addEventListener('reset', () => setTimeout(check));
    // "Simpan" tetap boleh tanpa perubahan bila ingin menandai kurs hari ini sudah dicek
    check(); save.disabled = false; if (!rows.length) save.disabled = true;
    save.title = 'Menyimpan juga memperbarui tanggal "Update" kurs di website';
})();
</script>
@endpush
