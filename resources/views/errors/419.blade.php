@extends('errors.layout')

@section('title', 'Sesi Kedaluwarsa')

@section('icon')
<div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shadow-inner">
    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
</div>
@endsection

@section('code', '419')
@section('code-gradient', 'from-amber-500 to-orange-600')
@section('headline', 'Sesi Keamanan Kedaluwarsa')
@section('message', 'Halaman telah dibuka terlalu lama dan token sesi keamanan telah kedaluwarsa. Silakan muat ulang halaman ini atau masuk kembali ke akun Anda.')
