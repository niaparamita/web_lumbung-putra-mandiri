@extends('layouts.admin')
@section('title', $currency->exists ? 'Ubah Mata Uang '.$currency->code : 'Tambah Mata Uang')

@section('content')
<form method="POST" action="{{ $currency->exists ? route('admin.currencies.update', $currency) : route('admin.currencies.store') }}" class="panel form">
    @csrf
    @if ($currency->exists) @method('PUT') @endif
    <div class="grid-3">
        <label>Kode (ISO, 3 huruf)* <input name="code" maxlength="3" value="{{ old('code', $currency->code) }}" required placeholder="USD"></label>
        <label>Bendera (emoji) <input name="flag" value="{{ old('flag', $currency->flag) }}" placeholder="🇺🇸"></label>
        <label>Urutan tampil <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $currency->sort_order) }}"></label>
    </div>
    <div class="grid-2">
        <label>Nama mata uang* <input name="name" value="{{ old('name', $currency->name) }}" required placeholder="Dolar Amerika Serikat"></label>
        <label>Negara <input name="country" value="{{ old('country', $currency->country) }}"></label>
    </div>
    <div class="grid-3">
        <label>Unit kurs* <input type="number" name="unit" min="1" value="{{ old('unit', $currency->unit) }}" required>
            <small class="muted">Mis. JPY per 100, KRW per 1000</small></label>
        <label>Kurs beli (Rp)* <input type="number" step="0.01" min="0" name="buy_rate" value="{{ old('buy_rate', $currency->buy_rate) }}" required></label>
        <label>Kurs jual (Rp)* <input type="number" step="0.01" min="0" name="sell_rate" value="{{ old('sell_rate', $currency->sell_rate) }}" required></label>
    </div>
    <label>Keterangan <textarea name="description" rows="3">{{ old('description', $currency->description) }}</textarea></label>
    <label class="inline"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $currency->is_active))> Tampilkan di website</label>
    <div class="form-actions">
        <button class="btn primary">Simpan</button>
        <a href="{{ route('admin.currencies.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
