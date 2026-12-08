@extends('layouts.app')
@php($s = \App\Models\Setting::allValues())

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">{{ $s['tagline'] ?? '' }}</p>
            <h1>{{ $s['hero_title'] ?? '' }}</h1>
            <p class="lead">{{ $s['hero_subtitle'] ?? '' }}</p>
            <div class="actions">
                <a href="{{ route('rates') }}" class="btn btn-gold">Lihat Kurs Hari Ini</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Hubungi Kami</a>
            </div>
        </div>
        <div class="card hero-card">
            <h3>Kurs Hari Ini</h3>
            @include('partials.rates-table')
            <a href="{{ route('rates') }}" class="link-arrow">Semua kurs &rarr;</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="trust-grid">
            <div class="trust"><span>🛡️</span><h4>Aman</h4><p>Transaksi di kantor resmi dengan pemeriksaan keaslian uang.</p></div>
            <div class="trust"><span>⚡</span><h4>Cepat</h4><p>Proses penukaran ringkas dengan bukti transaksi.</p></div>
            <div class="trust"><span>📊</span><h4>Transparan</h4><p>Kurs beli dan jual ditampilkan terbuka setiap hari.</p></div>
            <div class="trust"><span>🤝</span><h4>Terpercaya</h4><p>Pelayanan profesional untuk masyarakat, wisatawan, dan usaha.</p></div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <h2>Layanan Kami</h2>
            <a href="{{ route('services') }}" class="link-arrow">Selengkapnya &rarr;</a>
        </div>
        <div class="card-grid">
            @foreach ($services as $service)
                <div class="card service">
                    <span class="icon">{{ $service->icon }}</span>
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->summary }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container about-split">
        <div>
            <h2>Tentang Kami</h2>
            <p>{{ $s['about_short'] ?? '' }}</p>
            <a href="{{ route('about') }}" class="btn btn-navy">Profil Perusahaan</a>
        </div>
        <div class="card cta">
            <h3>Butuh valas dalam jumlah besar?</h3>
            <p>Hubungi kami lebih dulu agar stok mata uang dapat disiapkan.</p>
            @if (!empty($s['whatsapp']))
                <a class="btn btn-gold" href="https://wa.me/{{ $s['whatsapp'] }}" target="_blank" rel="noopener">Chat WhatsApp</a>
            @endif
        </div>
    </div>
</section>
@endsection
