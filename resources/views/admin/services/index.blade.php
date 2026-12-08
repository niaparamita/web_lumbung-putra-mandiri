@extends('layouts.admin')
@section('title', 'Layanan')
@section('actions')
    <a href="{{ route('admin.services.create') }}" class="btn primary"><svg class="ic"><use href="#i-plus"/></svg>Tambah Layanan</a>
@endsection

@section('content')
<p class="muted" style="margin-top:-8px">Layanan tampil di Beranda (4 teratas), Produk/Layanan, dan Tentang Kami.</p>
<div class="panel no-pad">
<div class="scroll">
<table class="table">
    <thead><tr><th>#</th><th>Layanan</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($services as $service)
        <tr @class(['inactive' => ! $service->is_active])>
            <td>{{ $service->sort_order }}</td>
            <td><div class="cur"><span class="bx">@include('partials.service-icon')</span><div><b>{{ $service->title }}</b><span class="muted small">{{ $service->summary }}</span></div></div></td>
            <td><span @class(['badge', 'on' => $service->is_active])>{{ $service->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
            <td><div class="actions">
                <a href="{{ route('admin.services.edit', $service) }}" class="btn sm"><svg class="ic"><use href="#i-edit"/></svg>Ubah</a>
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini? Tindakan ini tidak bisa dibatalkan.')">
                    @csrf @method('DELETE')
                    <button class="btn sm danger" aria-label="Hapus {{ $service->title }}"><svg class="ic"><use href="#i-trash"/></svg></button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="4" class="muted">Belum ada layanan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
</div>
@endsection
