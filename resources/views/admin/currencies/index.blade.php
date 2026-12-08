@extends('layouts.admin')
@section('title', 'Kurs & Mata Uang')

@section('content')
<div class="toolbar">
    <p class="muted">Ubah kurs langsung di tabel lalu klik <b>Simpan Semua Kurs</b>. Kurs jual harus ≥ kurs beli.</p>
    <a href="{{ route('admin.currencies.create') }}" class="btn primary">+ Tambah Mata Uang</a>
</div>

<form method="POST" action="{{ route('admin.rates.update') }}" id="rates-form">
    @csrf @method('PUT')
</form>

<div class="panel no-pad">
<table class="table">
    <thead>
    <tr>
        <th>#</th><th>Mata Uang</th><th>Unit</th><th>Kurs Beli (Rp)</th><th>Kurs Jual (Rp)</th><th>Status</th><th>Diperbarui</th><th></th>
    </tr>
    </thead>
    <tbody>
    @forelse ($currencies as $c)
        <tr @class(['inactive' => !$c->is_active])>
            <td>{{ $c->sort_order }}</td>
            <td>{{ $c->flag }} <b>{{ $c->code }}</b><br><small class="muted">{{ $c->name }}</small></td>
            <td>{{ $c->unit }}</td>
            <td><input form="rates-form" type="number" step="0.01" min="0" name="rates[{{ $c->id }}][buy_rate]" value="{{ old("rates.$c->id.buy_rate", $c->buy_rate) }}" class="rate-input"></td>
            <td><input form="rates-form" type="number" step="0.01" min="0" name="rates[{{ $c->id }}][sell_rate]" value="{{ old("rates.$c->id.sell_rate", $c->sell_rate) }}" class="rate-input"></td>
            <td><span @class(['badge', 'on' => $c->is_active])>{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td><small>{{ $c->updated_at?->translatedFormat('d M H:i') }}</small></td>
            <td class="actions">
                <a href="{{ route('admin.currencies.edit', $c) }}" class="btn sm">Ubah</a>
                <form method="POST" action="{{ route('admin.currencies.destroy', $c) }}" onsubmit="return confirm('Hapus {{ $c->code }}?')">
                    @csrf @method('DELETE')
                    <button class="btn sm danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="muted">Belum ada mata uang.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@if ($currencies->isNotEmpty())
    <button type="submit" form="rates-form" class="btn primary">💾 Simpan Semua Kurs</button>
@endif
@endsection
