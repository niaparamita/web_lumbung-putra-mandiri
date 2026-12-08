@extends('layouts.app')
@section('title', 'Produk & Layanan')

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Produk &amp; Layanan</h1>
        <p>Layanan penukaran mata uang asing yang kami sediakan.</p>
    </div>
</section>

<section class="section">
    <div class="container service-list">
        @forelse ($services as $service)
            <article class="card service-row">
                <span class="icon">{{ $service->icon }}</span>
                <div>
                    <h2>{{ $service->title }}</h2>
                    <p class="lead-sm">{{ $service->summary }}</p>
                    @if ($service->description)
                        <div class="prose">{!! nl2br(e($service->description)) !!}</div>
                    @endif
                </div>
            </article>
        @empty
            <p class="muted">Belum ada layanan.</p>
        @endforelse

        <div class="card cta center">
            <h3>Ada pertanyaan tentang penukaran?</h3>
            <p>Konsultasikan kebutuhan Anda dengan tim kami.</p>
            <a href="{{ route('contact') }}" class="btn btn-gold">Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
