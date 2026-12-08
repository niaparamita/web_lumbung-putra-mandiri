@extends('layouts.app')
@section('title', 'Produk & Layanan')

@section('content')
<section class="phead">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / Layanan</p>
        <h1>Produk &amp; Layanan</h1>
        <p>Layanan penukaran mata uang asing dan informasi nilai tukar yang kami sediakan.</p>
    </div>
</section>

<section class="band">
    <div class="wrap" style="display:grid;gap:16px">
        @forelse ($services as $service)
            <article class="card card-grad srow">
                <span class="bx">@include('partials.service-icon')</span>
                <div>
                    <h2 style="font-size:22px">{{ $service->title }}</h2>
                    <p class="lead">{{ $service->summary }}</p>
                    @if ($service->description)
                        <div class="prose">@foreach (preg_split('/\R{2,}/', $service->description) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach</div>
                    @endif
                </div>
            </article>
        @empty
            <p class="muted">Belum ada layanan.</p>
        @endforelse
    </div>
</section>

<section class="band alt">
    <div class="wrap">
        <div class="shead"><div><p class="eyebrow">Cara menukar</p><h2>Tiga langkah mudah</h2></div></div>
        <ol class="steps">
            <li><h3>Cek kurs</h3><p>Lihat kurs terbaru di website atau tanyakan best rate lewat WhatsApp.</p></li>
            <li><h3>Datang ke kantor</h3><p>Kunjungi kantor kami di Jln. By Pass Ngurah Rai 208, Sanur. Bawa kartu identitas (KTP/paspor).</p></li>
            <li><h3>Transaksi</h3><p>Petugas memeriksa dan menghitung uang Anda sesuai kurs saat transaksi.</p></li>
        </ol>
        <div class="cta cta-row" style="margin-top:32px">
            <div><h2>Ada pertanyaan tentang penukaran?</h2><p>Hubungi tim kami untuk info kurs dan ketersediaan mata uang.</p></div>
            <a class="btn btn-gold" href="{{ route('contact') }}">Hubungi Kami<svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>
    </div>
</section>
@endsection
