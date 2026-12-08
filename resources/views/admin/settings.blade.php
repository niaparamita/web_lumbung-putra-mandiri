@extends('layouts.admin')
@section('title', 'Konten Website')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="form">
    @csrf @method('PUT')
    @foreach ($groups as $group => $fields)
        <div class="panel">
            <h2>{{ $group }}</h2>
            @foreach ($fields as $key => [$label, $type])
                <label>{{ $label }}
                    @if ($type === 'textarea')
                        <textarea name="{{ $key }}" rows="{{ in_array($key, ['about_long']) ? 7 : 3 }}">{{ old($key, $values[$key] ?? '') }}</textarea>
                    @else
                        <input name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
                    @endif
                    @if ($key === 'maps_embed_url')
                        <small class="muted">Google Maps → Bagikan → Sematkan peta → salin isi atribut <code>src</code>.</small>
                    @endif
                </label>
            @endforeach
        </div>
    @endforeach
    <button class="btn primary">💾 Simpan Konten</button>
</form>
@endsection
