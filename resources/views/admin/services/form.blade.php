@extends('layouts.admin')
@section('title', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')
@section('eyebrow', 'Layanan')

@section('content')
@php($currentIcon = old('icon', $service->icon ?: 'exchange'))
<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="panel form" style="max-width:860px">
    @csrf
    @if ($service->exists) @method('PUT') @endif
    <label>Judul* <input name="title" value="{{ old('title', $service->title) }}" required @class(['is-invalid' => $errors->has('title')])></label>
    <fieldset style="border:0;padding:0;margin:0 0 16px">
        <legend style="font-weight:600">Ikon</legend>
        <div class="icon-pick">
            @foreach (\App\Models\Service::ICONS as $key => $label)
                <label><input type="radio" name="icon" value="{{ $key }}" @checked($currentIcon === $key)><span class="bx"><svg class="ic"><use href="#i-{{ $key }}"/></svg></span>{{ $label }}</label>
            @endforeach
        </div>
    </fieldset>
    <label>Ringkasan* (maks. 255 karakter) <input name="summary" maxlength="255" value="{{ old('summary', $service->summary) }}" required @class(['is-invalid' => $errors->has('summary')])></label>
    <label>Deskripsi lengkap <textarea name="description" rows="6">{{ old('description', $service->description) }}</textarea>
        <small>Pisahkan paragraf dengan baris kosong.</small></label>
    <div class="grid-3">
        <label>Urutan tampil <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $service->sort_order) }}"></label>
    </div>
    <label class="inline"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> Tampilkan di website</label>
    <div class="form-actions">
        <button class="btn primary">Simpan</button>
        <a href="{{ route('admin.services.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
