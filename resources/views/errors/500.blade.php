@extends('errors.layout')

@section('title', 'Kendala Server')

@section('icon')
<div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center shadow-inner">
    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
</div>
@endsection

@section('code', '500')
@section('code-gradient', 'from-rose-600 to-red-600')
@section('headline', 'Terjadi Kendala pada Sistem')
@section('message', 'Sistem sedang mengalami gangguan sementara saat memproses permintaan ini. Silakan coba kembali beberapa saat lagi atau hubungi Administrator.')
