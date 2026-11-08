@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')

@section('icon')
<div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shadow-inner">
    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
</div>
@endsection

@section('code', '404')
@section('code-gradient', 'from-indigo-600 via-purple-600 to-indigo-600')
@section('headline', 'Halaman Tidak Ditemukan')
@section('message', 'Tautan yang Anda tuju mungkin sudah dipindahkan, dihapus, atau alamat URL yang Anda masukkan kurang tepat.')
