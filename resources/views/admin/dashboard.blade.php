@extends('layouts.admin')
@section('title', 'Dashboard')
@section('eyebrow', 'Selamat datang, '.auth()->user()->name)
@section('actions')
    <a class="btn out" href="{{ route('rates') }}" target="_blank" rel="noopener">Lihat halaman kurs<svg class="ic"><use href="#i-external"/></svg></a>
@endsection

@section('content')
<div class="stats">
    <div class="stat hero"><span>Kurs terakhir diperbarui</span>
        <strong class="sm">{{ $ratesUpdatedAt ? \Illuminate\Support\Carbon::parse($ratesUpdatedAt)->timezone(config('app.timezone'))->locale('id')->translatedFormat('l, d/m/Y H:i') : '-' }}</strong></div>
    <div class="stat"><span>Mata uang tampil di website</span><strong>{{ $visibleCurrencyCount }} / {{ $currencyCount }}</strong></div>
    <div class="stat"><span>Layanan aktif</span><strong>{{ $serviceCount }}</strong></div>
    <div class="stat"><span>Izin BI (KUPVA BB)</span><strong class="sm">{{ $licenseNumber ?: 'Belum diisi' }}</strong></div>
</div>

@if ($missing)
    <div class="alert info"><svg class="ic"><use href="#i-alert"/></svg>
        <div><strong>Data yang belum diisi:</strong> {{ implode(', ', $missing) }}. Bagian ini disembunyikan di website sampai diisi di <a href="{{ route('admin.settings.edit') }}">Konten Website</a>.</div>
    </div>
@endif

@include('admin.partials.rate-editor', ['withActions' => false])
@endsection
