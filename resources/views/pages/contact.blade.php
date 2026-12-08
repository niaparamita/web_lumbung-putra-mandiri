@extends('layouts.app')
@section('title', 'Kontak')
@php($s = \App\Models\Setting::allValues())

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Kontak &amp; Lokasi</h1>
        <p>Kunjungi kantor kami atau hubungi kami untuk informasi penukaran.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="card">
            <div class="contact-item"><span>📍</span><div><h4>Alamat</h4><p>{!! nl2br(e($s['address'] ?? '')) !!}</p></div></div>
            <div class="contact-item"><span>📞</span><div><h4>Telepon</h4><p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $s['phone'] ?? '') }}">{{ $s['phone'] ?? '' }}</a></p></div></div>
            @if (!empty($s['whatsapp']))
                <div class="contact-item"><span>💬</span><div><h4>WhatsApp</h4><p><a href="https://wa.me/{{ $s['whatsapp'] }}" target="_blank" rel="noopener">+{{ $s['whatsapp'] }}</a></p></div></div>
            @endif
            <div class="contact-item"><span>✉️</span><div><h4>Email</h4><p><a href="mailto:{{ $s['email'] ?? '' }}">{{ $s['email'] ?? '' }}</a></p></div></div>
            <div class="contact-item"><span>🕘</span><div><h4>Jam Operasional</h4><p>{!! nl2br(e($s['hours'] ?? '')) !!}</p></div></div>
        </div>
        <div class="map">
            @if (!empty($s['maps_embed_url']))
                <iframe src="{{ $s['maps_embed_url'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi kantor"></iframe>
            @else
                <div class="card muted">Peta belum diatur.</div>
            @endif
        </div>
    </div>
</section>
@endsection
