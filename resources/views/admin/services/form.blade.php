@extends('layouts.admin')
@section('title', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')

@section('content')
<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="panel form">
    @csrf
    @if ($service->exists) @method('PUT') @endif
    <div class="grid-3">
        <label>Ikon (emoji) <input name="icon" value="{{ old('icon', $service->icon) }}" placeholder="💱"></label>
        <label class="span-2">Judul* <input name="title" value="{{ old('title', $service->title) }}" required></label>
    </div>
    <label>Ringkasan* (maks. 255 karakter) <input name="summary" maxlength="255" value="{{ old('summary', $service->summary) }}" required></label>
    <label>Deskripsi lengkap <textarea name="description" rows="6">{{ old('description', $service->description) }}</textarea></label>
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
