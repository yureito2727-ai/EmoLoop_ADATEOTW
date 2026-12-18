@extends('layouts.app')

@section('title', 'Emo Loop')
@section('body_class', 'page-home')

@section('content')
<section class="hero" style="background-image: linear-gradient(rgba(0,0,0,.28), rgba(0,0,0,.38)), url('{{ asset('images/home-bg.jpg') }}');">
    <div class="hero-content">
        <h1 class="hero-title">Emo Loop</h1>
        <p class="hero-tagline">Chơi game, nhận mã giảm giá cho đồ lưu niệm của chính bạn.</p>
        <div class="hero-actions">
            <a href="{{ route('game.nhan-vat') }}" class="btn-play">Play</a>
            <a href="{{ url('/shop') }}" class="btn-shop"><i class="bi bi-shop"></i> Xem shop</a>
        </div>
    </div>
</section>
@endsection
