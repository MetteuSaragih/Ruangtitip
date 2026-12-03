{{-- Halaman "Segera hadir". Tampil untuk umum selama COMING_SOON=true (lihat App\Http\Middleware\ComingSoon). --}}
@extends('errors.layout')

@section('title', 'Segera hadir')
@section('badge', 'Segera hadir')
@section('pose', 'halo')

@section('head')
    <meta name="description" content="RuangTitip, tempat titip barang dan Toko Preloved di Kota Malang. Segera hadir.">
    <meta property="og:title" content="RuangTitip segera hadir">
    <meta property="og:description" content="Tempat titip barang dan Toko Preloved di Kota Malang. Sebentar lagi buka!">
    <meta property="og:image" content="{{ asset('assets/logo/icon-512.png') }}">
    <meta property="og:type" content="website">
@endsection

@section('style')
    <style>
        .top { display: none; }
        main { padding-top: 40px; }
    </style>
@endsection

@section('heading')
    RuangTitip <em>segera hadir</em>
@endsection

@section('lead', 'Ruru lagi menyiapkan gudang dan raknya. Sebentar lagi kamu bisa titip barang dengan aman dan belanja barang preloved di sini. Tunggu kabar dari kami, ya!')

@section('actions')
    <a class="btn btn-primary" href="https://wa.me/6285121091134?text={{ rawurlencode('Halo RuangTitip, kabari saya kalau sudah buka, ya!') }}" target="_blank" rel="noopener">Kabari saya lewat WhatsApp</a>
@endsection

@section('extra')
    <p class="links">
        <a href="{{ route('legal.terms') }}">Syarat &amp; Ketentuan</a>
        <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
    </p>
@endsection
