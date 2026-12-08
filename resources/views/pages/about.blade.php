@extends('layouts.app')
@section('title', 'Tentang Kami')
@php($s = \App\Models\Setting::allValues())

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Tentang Kami</h1>
        <p>{{ $s['tagline'] ?? '' }}</p>
    </div>
</section>

<section class="section">
    <div class="container about-grid">
        <div class="prose">
            <h2>{{ $s['company_name'] ?? '' }}</h2>
            {!! nl2br(e($s['about_long'] ?? '')) !!}
        </div>
        <div class="card">
            <h3>Identitas Perusahaan</h3>
            <dl class="facts">
                <dt>Nama Perusahaan</dt><dd>{{ $s['company_name'] ?? '' }}</dd>
                <dt>Bidang Usaha</dt><dd>Jasa Pertukaran Mata Uang (Money Changer)</dd>
                <dt>Jenis Usaha</dt><dd>Jasa Keuangan dan Penukaran Valuta Asing</dd>
            </dl>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container vm-grid">
        <div class="card">
            <h3>Visi</h3>
            <p>{{ $s['vision'] ?? '' }}</p>
        </div>
        <div class="card">
            <h3>Misi</h3>
            <ul class="check">
                @foreach (array_filter(preg_split('/\r?\n/', $s['mission'] ?? '')) as $m)
                    <li>{{ $m }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endsection
