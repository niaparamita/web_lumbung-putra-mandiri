@extends('layouts.admin')
@section('title', $currency->exists ? 'Ubah Mata Uang '.$currency->code : 'Tambah Mata Uang')
@section('eyebrow', 'Kurs & Mata Uang')

@section('content')
@php($sell = $currency->exists && $currency->hasSpread() ? (float) $currency->sell_rate : '')
<form method="POST" action="{{ $currency->exists ? route('admin.currencies.update', $currency) : route('admin.currencies.store') }}" class="panel form" style="max-width:860px">
    @csrf
    @if ($currency->exists) @method('PUT') @endif
    <div class="grid-3">
        <label>Kode (ISO, 3 huruf)* <input name="code" maxlength="3" value="{{ old('code', $currency->code) }}" required placeholder="USD" @class(['is-invalid' => $errors->has('code')])></label>
        <label class="span-2">Nama mata uang* <input name="name" value="{{ old('name', $currency->name) }}" required placeholder="Dolar Amerika Serikat" @class(['is-invalid' => $errors->has('name')])></label>
    </div>
    <div class="grid-2">
        <label>Negara <input name="country" value="{{ old('country', $currency->country) }}"></label>
        <label>Urutan tampil <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $currency->sort_order) }}"></label>
    </div>
    <div class="grid-3">
        <label>Unit kurs* <input type="number" name="unit" min="1" value="{{ old('unit', $currency->unit) }}" required>
            <small>Kurs untuk berapa unit. Biasanya 1; mis. KRW per 1000.</small></label>
        <label>Kurs beli (Rp)* <input type="number" step="0.01" min="0" name="buy_rate" value="{{ old('buy_rate', $currency->exists ? (float) $currency->buy_rate : '') }}" required @class(['is-invalid' => $errors->has('buy_rate')])>
            <small>Jika hanya punya satu angka kurs, isi di sini.</small></label>
        <label>Kurs jual (Rp) <input type="number" step="0.01" min="0" name="sell_rate" value="{{ old('sell_rate', $sell) }}" placeholder="kosong = sama" @class(['is-invalid' => $errors->has('sell_rate')])>
            <small>Opsional. Harus ≥ kurs beli.</small></label>
    </div>
    <label>Keterangan (internal) <textarea name="description" rows="3">{{ old('description', $currency->description) }}</textarea></label>
    <label class="inline"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $currency->is_active))> Tampilkan di website (kurs harus lebih dari 0)</label>
    <div class="form-actions">
        <button class="btn primary">Simpan</button>
        <a href="{{ route('admin.currencies.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
