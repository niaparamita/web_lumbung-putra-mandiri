@extends('layouts.admin')
@section('title', 'Layanan')

@section('content')
<div class="toolbar">
    <p class="muted">Layanan yang tampil di halaman Beranda dan Produk/Layanan.</p>
    <a href="{{ route('admin.services.create') }}" class="btn primary">+ Tambah Layanan</a>
</div>
<div class="panel no-pad">
<table class="table">
    <thead><tr><th>#</th><th>Layanan</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($services as $s)
        <tr @class(['inactive' => !$s->is_active])>
            <td>{{ $s->sort_order }}</td>
            <td>{{ $s->icon }} <b>{{ $s->title }}</b><br><small class="muted">{{ $s->summary }}</small></td>
            <td><span @class(['badge', 'on' => $s->is_active])>{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="actions">
                <a href="{{ route('admin.services.edit', $s) }}" class="btn sm">Ubah</a>
                <form method="POST" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn sm danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="muted">Belum ada layanan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
