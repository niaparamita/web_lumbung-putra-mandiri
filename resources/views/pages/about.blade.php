@extends('layouts.app')
@section('title', 'Tentang Kami')
@php
    use App\Models\Setting;
    $s = Setting::allValues();
    $paragraphs = fn ($text) => array_filter(preg_split('/\R{2,}/', (string) $text));
    $missions = array_filter(array_map('trim', preg_split('/\R/', $s['mission'] ?? '')));
@endphp

@section('content')
<section class="phead">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / Tentang Kami</p>
        <h1>Tentang Kami</h1>
        <p>{{ $s['tagline'] ?? '' }} — profesional, aman, dan terpercaya.</p>
    </div>
</section>

<section class="band">
    <div class="wrap split" style="align-items:start">
        <div class="prose">
            <p class="eyebrow">Profil perusahaan</p>
            <h2 style="margin-bottom:16px">{{ $s['company_name'] ?? '' }}</h2>
            @foreach ($paragraphs($s['about_long'] ?? '') as $p)<p>{!! nl2br(e($p)) !!}</p>@endforeach
        </div>
        <div class="card card-grad" style="padding:28px">
            <h3>Identitas Perusahaan</h3>
            <dl class="facts">
                <dt>Nama</dt><dd>{{ $s['company_name'] ?? '' }}</dd>
                <dt>Bidang usaha</dt><dd>Jasa pertukaran mata uang (money changer)</dd>
                <dt>Jenis usaha</dt><dd>Jasa keuangan dan penukaran valuta asing</dd>
                <dt>Alamat</dt><dd>{{ str_replace("\n", ', ', $s['address'] ?? '') }}</dd>
            </dl>
        </div>
    </div>
</section>

@if (filled($s['license_number'] ?? null))
<section class="band alt" id="izin">
    <div class="wrap">
        <div class="card license">
            <span class="seal"><svg class="ic"><use href="#i-award"/></svg></span>
            <div>
                <h3>Berizin Bank Indonesia (KUPVA BB)</h3>
                <p>Izin usaha sebagai Penyelenggara Kegiatan Usaha Penukaran Valuta Asing Bukan Bank, Kantor Pusat.</p>
                <p style="margin-top:8px">Nomor izin: <b>{{ $s['license_number'] }}</b>
                    @if (filled($s['license_date'] ?? null)) · Tanggal: <b>{{ $s['license_date'] }}</b>@endif
                    @if (filled($s['license_valid_until'] ?? null)) · Berlaku sampai: <b>{{ $s['license_valid_until'] }}</b>@endif
                </p>
            </div>
        </div>
    </div>
</section>
@endif

<section class="band">
    <div class="wrap">
        <div class="shead"><div><p class="eyebrow">Kegiatan usaha</p><h2>Apa yang kami layani</h2></div></div>
        <div class="grid2">
            @foreach ($services as $service)
                <div class="card citem" style="padding:20px 24px;border-bottom:1px solid var(--line)">
                    <span class="bx">@include('partials.service-icon')</span>
                    <div><h4>{{ $service->title }}</h4><p>{{ $service->summary }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if (filled($s['history'] ?? null))
<section class="band alt">
    <div class="wrap prose" style="max-width:820px">
        <p class="eyebrow">Sejarah</p>
        <h2 style="margin-bottom:16px">Perjalanan kami</h2>
        @foreach ($paragraphs($s['history']) as $p)<p>{!! nl2br(e($p)) !!}</p>@endforeach
    </div>
</section>
@endif

@if (filled($s['vision'] ?? null) || $missions)
<section class="band alt">
    <div class="wrap grid2">
        @if (filled($s['vision'] ?? null))
            <div class="card card-grad" style="padding:28px"><p class="eyebrow">Visi</p><h3 style="font-size:22px;line-height:1.35">{{ $s['vision'] }}</h3></div>
        @endif
        @if ($missions)
            <div class="card card-grad" style="padding:28px"><p class="eyebrow">Misi</p>
                <ul class="check">@foreach ($missions as $m)<li><svg class="ic"><use href="#i-check"/></svg><span>{{ $m }}</span></li>@endforeach</ul>
            </div>
        @endif
    </div>
</section>
@endif
@endsection
