@extends('layouts.app')
@php
    use App\Models\Setting;
    $s = Setting::allValues();
    $waMain = Setting::whatsappNumbers()[0] ?? null;
@endphp

@section('content')
<section class="hero band">
    <div class="wrap">
        <div>
            @include('partials.license-badge', ['variant' => 'pill'])
            <p class="eyebrow">{{ $s['tagline'] ?? '' }} · Sanur, Denpasar</p>
            <h1>{{ $s['hero_title'] ?? '' }}</h1>
            <p class="lead">{{ $s['hero_subtitle'] ?? '' }}</p>
            <div class="acts">
                <a href="{{ route('rates') }}" class="btn btn-gold">Lihat Kurs Hari Ini<svg class="ic"><use href="#i-arrow"/></svg></a>
                <a href="{{ route('location') }}" class="btn btn-inv"><svg class="ic"><use href="#i-pin"/></svg>Lokasi Kantor</a>
            </div>
            <ul class="ticks">
                <li><svg class="ic"><use href="#i-check"/></svg>Authorized Money Changer</li>
                <li><svg class="ic"><use href="#i-check"/></svg>Kantor di Jl. By Pass Ngurah Rai, Sanur</li>
                <li><svg class="ic"><use href="#i-check"/></svg>Info best rate via WhatsApp</li>
            </ul>
        </div>
        <div class="card rcard">
            <div class="top">
                <h3>Kurs Hari Ini</h3>
                <span class="chip live">@include('partials.rates-date')</span>
                <p>Nilai tukar terhadap Rupiah (Rp)</p>
            </div>
            @include('partials.rates-table', ['compact' => true])
            <a class="bot more" href="{{ route('rates') }}"><span>Lihat semua {{ $currencyCount }} mata uang &amp; kalkulator</span><svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>
    </div>
</section>

<section class="band">
    <div class="wrap grid4">
        @foreach ([
            ['award', 'Berizin', 'Penyelenggara Kegiatan Usaha Penukaran Valuta Asing Bukan Bank.'],
            ['shield', 'Aman', 'Transaksi langsung di kantor kami dengan petugas yang berpengalaman.'],
            ['eye', 'Transparan', 'Kurs ditampilkan terbuka di website dan bisa dicek kapan saja.'],
            ['users', 'Terpercaya', 'Melayani masyarakat, wisatawan, dan pelanggan bisnis.'],
        ] as [$icon, $title, $text])
            <div class="card trust">
                <span class="bub"><svg class="ic"><use href="#i-{{ $icon }}"/></svg></span>
                <h3>{{ $title }}</h3>
                <p>{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="band alt">
    <div class="wrap">
        <div class="shead">
            <div><p class="eyebrow">Layanan</p><h2>Layanan Kami</h2></div>
            <a class="more" href="{{ route('services') }}">Semua layanan<svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>
        <div class="grid4">
            @foreach ($services as $service)
                <div class="card card-grad svc">
                    <span class="bx">@include('partials.service-icon')</span>
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->summary }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="band">
    <div class="wrap split">
        <div>
            <p class="eyebrow">Tentang kami</p>
            <h2>Mitra penukaran valas yang profesional dan terpercaya</h2>
            <p>{{ $s['about_short'] ?? '' }}</p>
            <a href="{{ route('about') }}" class="btn btn-out">Profil Perusahaan<svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>
        <div class="cta">
            <p class="eyebrow">Info best rate</p>
            <h2>Tanya kurs terbaik sebelum datang</h2>
            <p>Hubungi kami lewat WhatsApp untuk info kurs dan ketersediaan mata uang, terutama untuk jumlah besar.</p>
            <div class="acts">
                @if ($waMain)
                    <a class="btn btn-wa" href="https://wa.me/{{ $waMain }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Chat WhatsApp</a>
                @endif
                <a class="btn btn-inv" href="{{ route('location') }}">Lihat Lokasi</a>
            </div>
        </div>
    </div>
</section>
@endsection
