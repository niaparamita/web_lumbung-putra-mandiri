@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="stats">
    <div class="stat"><span>Mata uang aktif</span><strong>{{ $activeCurrencyCount }} / {{ $currencyCount }}</strong></div>
    <div class="stat"><span>Layanan</span><strong>{{ $serviceCount }}</strong></div>
    <div class="stat"><span>Kurs terakhir diperbarui</span>
        <strong class="sm">{{ $ratesUpdatedAt ? \Carbon\Carbon::parse($ratesUpdatedAt)->timezone(config('app.timezone'))->translatedFormat('d M Y H:i') : '-' }}</strong>
    </div>
</div>
<div class="panel">
    <h2>Pekerjaan rutin</h2>
    <ol>
        <li>Perbarui kurs harian di <a href="{{ route('admin.currencies.index') }}">Kurs &amp; Mata Uang</a> (isi kolom beli/jual lalu klik <em>Simpan Semua Kurs</em>).</li>
        <li>Tambah atau nonaktifkan mata uang sesuai stok.</li>
        <li>Ubah alamat, telepon, jam operasional, dan profil di <a href="{{ route('admin.settings.edit') }}">Konten Website</a>.</li>
    </ol>
</div>
@endsection
