@extends('errors.layout')

@section('title', 'Akses Ditolak')

@section('icon')
<div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center shadow-inner">
    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
</div>
@endsection

@section('code', '403')
@section('code-gradient', 'from-rose-500 to-amber-600')
@section('headline', 'Akses Halaman Dibatasi')
@section('message', 'Akun Anda tidak memiliki hak akses untuk membuka halaman atau fitur ini. Silakan hubungi Administrator sistem jika Anda membutuhkan izin akses.')
