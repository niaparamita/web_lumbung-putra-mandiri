@extends('layouts.app')
@section('title', 'Lokasi Kantor')
@php
    use App\Models\Setting;
    $s = Setting::allValues();
@endphp

@section('content')
<section class="phead">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / Lokasi</p>
        <h1>Lokasi Kantor</h1>
        <p>Kunjungi kantor kami di kawasan Sanur, Denpasar.</p>
    </div>
</section>

<section class="band">
    <div class="wrap grid2" style="align-items:start">
        <div style="display:grid;gap:16px">
            <div class="card card-grad" style="padding:24px 28px">
                <div class="citem" style="border:0;padding:0">
                    <span class="bx"><svg class="ic"><use href="#i-pin"/></svg></span>
                    <div>
                        <h3 style="margin-bottom:6px">Alamat</h3>
                        <p style="color:var(--ink);font-size:18px">{!! nl2br(e($s['address'] ?? '')) !!}</p>
                    </div>
                </div>
                @if (filled($s['maps_url'] ?? null))
                    <a class="btn btn-navy" style="margin-top:20px;width:100%" href="{{ $s['maps_url'] }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-nav"/></svg>Buka Petunjuk Arah di Google Maps</a>
                @endif
            </div>
            @include('partials.hours-card')
        </div>
        <div class="map">
            @if (filled($s['maps_embed_url'] ?? null))
                <iframe src="{{ $s['maps_embed_url'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi {{ $s['company_name'] ?? '' }}" allowfullscreen></iframe>
            @else
                <div class="empty">Peta belum diatur.</div>
            @endif
        </div>
    </div>
</section>
@endsection
