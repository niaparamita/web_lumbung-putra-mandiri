@extends('layouts.admin')
@section('title', 'Konten Website')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="form" style="max-width:900px">
    @csrf @method('PUT')
    @foreach ($groups as $group => $fields)
        <div class="panel">
            <h2>{{ $group }}</h2>
            @foreach ($fields as $key => [$label, $type, $g, $help])
                <label for="f-{{ $key }}">{{ $label }}
                    @if ($type === 'textarea')
                        <textarea id="f-{{ $key }}" name="{{ $key }}" rows="{{ $key === 'about_long' ? 7 : 3 }}" @class(['is-invalid' => $errors->has($key)])>{{ old($key, $values[$key] ?? '') }}</textarea>
                    @else
                        <input id="f-{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" @class(['is-invalid' => $errors->has($key)])>
                    @endif
                    @error($key)<span class="err">{{ $message }}</span>@enderror
                    @if ($help)<small>{{ $help }}</small>@endif
                </label>
            @endforeach
        </div>
    @endforeach
    <div class="savebar" style="border-radius:14px;border:1px solid var(--line)">
        <button class="btn gold">Simpan Konten</button>
    </div>
</form>
@endsection
