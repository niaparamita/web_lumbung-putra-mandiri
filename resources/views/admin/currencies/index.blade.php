@extends('layouts.admin')
@section('title', 'Kurs & Mata Uang')
@section('actions')
    <a href="{{ route('admin.currencies.create') }}" class="btn primary"><svg class="ic"><use href="#i-plus"/></svg>Tambah Mata Uang</a>
@endsection

@section('content')
@include('admin.partials.rate-editor', ['withActions' => true])
@endsection
