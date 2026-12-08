@extends('layouts.app')
@section('title', 'Kontak')
@php
    use App\Models\Setting;
    $s = Setting::allValues();
    $waNumbers = Setting::whatsappNumbers();
    $waText = urlencode('Halo '.($s['company_name'] ?? '').', saya ingin bertanya tentang kurs dan penukaran mata uang.');
@endphp

@section('content')
<section class="phead">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / Kontak</p>
        <h1>Kontak</h1>
        <p>Hubungi kami untuk info kurs terbaik dan ketersediaan mata uang.</p>
    </div>
</section>

<section class="band">
    <div class="wrap grid2" style="align-items:start">
        <div style="display:grid;gap:16px">
            <h2 style="font-size:22px">Telepon &amp; WhatsApp</h2>
            <div class="wa-list">
                @foreach ($waNumbers as $wa)
                    <div class="card card-grad wa-card">
                        <div><span class="muted small">WhatsApp / Telepon</span><br><b>{{ Setting::formatPhone($wa) }}</b></div>
                        <div class="acts">
                            <a class="btn btn-wa" href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Chat</a>
                            <a class="btn btn-out" href="tel:+{{ $wa }}" aria-label="Telepon {{ Setting::formatPhone($wa) }}"><svg class="ic"><use href="#i-phone"/></svg>Telepon</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card" style="padding:8px 28px">
                @if (filled($s['phone'] ?? null))
                    <div class="citem"><span class="bx"><svg class="ic"><use href="#i-phone"/></svg></span><div><h4>Telepon kantor</h4><p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a></p></div></div>
                @endif
                @if (filled($s['email'] ?? null))
                    <div class="citem"><span class="bx"><svg class="ic"><use href="#i-mail"/></svg></span><div><h4>Email</h4><p><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p></div></div>
                @endif
                <div class="citem"><span class="bx"><svg class="ic"><use href="#i-pin"/></svg></span><div><h4>Alamat</h4><p>{!! nl2br(e($s['address'] ?? '')) !!}</p><a class="more" href="{{ route('location') }}">Lihat peta &amp; petunjuk arah<svg class="ic"><use href="#i-arrow"/></svg></a></div></div>
            </div>
        </div>
        @include('partials.hours-card')
    </div>
</section>
@endsection
