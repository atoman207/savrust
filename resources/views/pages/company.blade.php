@extends('layouts.app')

@section('title', '会社概要 - 株式会社SAVRUST | Company')
@section('description', '株式会社SAVRUSTの会社概要。所在地・設立・役員・連絡先の基本情報とお問い合わせフォーム。')

@section('content')
<!-- Hero Section -->
<section class="hero company-hero" style="background: linear-gradient(135deg, rgba(0,123,255,0.12), rgba(118,75,162,0.12));">
    <div class="company-hero__bg bg-a"></div>
    <div class="company-hero__bg bg-b"></div>
    <div class="hero-content">
    <h2 class="fade-in" style="color: #ffffff; font-size: 4rem; line-height: 1.15; letter-spacing: 0.5px;">会社概要 </h2>
    <p class="fade-in" style="color: #ffffff; font-size: 2rem; line-height: 1.6; opacity: 0.95;">SAVAGE × TRUST = SAVRUST ― 挑戦する力と信頼を掛け合わせ、お客様へ確かな価値をお届けします。</p>
        <div class="hero-tiles">
            <div class="hero-card card-team fade-in" style="background-image: url('{{ asset('image/pro1.jpg') }}');"></div>
            <div class="hero-card card-call fade-in slide-right" style="background-image: url('{{ asset('image/pro2.jpg') }}');"></div>
            <div class="hero-card card-sns fade-in" style="background-image: url('{{ asset('image/pro3.jpg') }}');"></div>
            <div class="hero-card card-skyline fade-in fade-down" style="background-image: url('{{ asset('image/pro4.jpg') }}');"></div>
        </div>
    </div>
</section>

<!-- Company Information -->
<section class="section">
    <div class="container">
        <div class="section-title fade-in">
            
            <h2>会社情報</h2>
        </div>
        
        <div style="max-width: 900px; margin: 0 auto;">
            <div class="fade-in" style="text-align: left;">
                <table style="width: 100%; border-collapse: collapse; font-size: 1.1rem;">
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; width: 30%; font-size: 1.05rem;">社名</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">株式会社　SAVRUST</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; font-size: 1.05rem;">本社</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">〒062-0908 札幌市豊平区豊平8条9丁目１−8　オッジオ学園前２０１</td>
                    </tr>
                    {{-- <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; font-size: 1.05rem;">設立</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">2025年9月10日</td>
                    </tr> --}}
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; font-size: 1.05rem;">役員</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">代表取締役 綿谷翼</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; font-size: 1.05rem;">TEL</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">090-1930-2435</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; font-size: 1.05rem;">MAIL</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">savrust1026@gmail.com</td>
                    </tr>
                    <tr>
                        <td style="padding: 1.1rem; font-weight: 700; color: #2c3e50; font-size: 1.05rem;">法人番号</td>
                        <td style="padding: 1.1rem; color: #444; font-size: 1.15rem;">まだ決まっていません</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>アクセス</h2>
        </div>
        <div class="fade-in" style="max-width: 1100px; margin: 0 auto;">
            <div style="position:relative; width:100%; padding-top:56.25%; border-radius:12px; overflow:hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                <iframe
                    src="https://www.google.com/maps?q={{ urlencode('〒062-0908 札幌市豊平区豊平8条9丁目１−8 オッジオ学園前201') }}&output=embed"
                    style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
        <p class="fade-in" style="text-align:center; margin-top: 1rem; color:#666; font-size: 0.95rem;">
            〒062-0908 札幌市豊平区豊平8条9丁目１−8 オッジオ学園前201
            <br>
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('〒062-0908 札幌市豊平区豊平8条9丁目１−8 オッジオ学園前201') }}" target="_blank" rel="noopener" style="color:#007bff; text-decoration:underline;">Googleマップで開く</a>
        </p>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Company hero gallery */
    .company-hero {
        display: flex;
        align-items: center; /* vertical center */
        justify-content: center; /* horizontal center */
        min-height: 70vh;
        padding-top: 2rem;
        padding-bottom: 2rem;
        position: relative;
    }
    .company-hero .hero-content {
        display: flex;
        flex-direction: column;
        gap: 1.4rem;
        align-items: center;
        justify-content: center;
        text-align: center;
        z-index: 6; /* ensure text sits above backgrounds and tiles */
        max-width: 1100px;
        padding: 0 1rem;
        margin: 0 auto;
    }
    .company-hero .hero-content h1 { color: #ffffff; font-size: 4.4rem; line-height: 1.2; letter-spacing: .06em; margin: 0; font-weight: 700; font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', 'Yu Gothic', 'Meiryo', sans-serif; text-shadow: 0 2px 6px rgba(0,0,0,.08); }
    .company-hero .hero-content p { color: #ffffff; font-size: 2.2rem; line-height: 1.8; letter-spacing: .04em; word-spacing: .08em; margin: 0; opacity: .96; font-weight: 500; font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', 'Yu Gothic', 'Meiryo', sans-serif; }
    @media (max-width: 768px) {
        .company-hero .hero-content h1 { font-size: 3.2rem; letter-spacing: .03em; }
        .company-hero .hero-content p { font-size: 1.5rem; line-height: 1.7; letter-spacing: .02em; }
    }
    /* Background crossfade */
    .company-hero__bg { position:absolute; inset:0; background-size: cover; background-position: center 25%; opacity: 0; transition: opacity 1s ease, transform 6s ease; }
    .company-hero__bg.active { opacity: 1; transform: scale(1.06); }
    /* Hero tiles positioned bottom-left */
    .hero-tiles { position: absolute; left: 6%; bottom: 6%; display: grid; grid-template-columns: repeat(2, 180px); grid-auto-rows: 120px; gap: 10px; z-index: 4; }
    .hero-card { position: relative; height: 120px; width: 180px; background-size: cover; background-position: center; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.12); transition: transform .5s ease, filter .5s ease, box-shadow .5s ease; opacity: 0; transform: translateY(24px); }
    .hero-card.fade-in.visible { opacity: 1; transform: translateY(0); animation: gentleFloat 6s ease-in-out infinite; }
    .hero-card:nth-child(2).visible { animation-delay: .3s; }
    .hero-card:nth-child(3).visible { animation-delay: .6s; }
    .hero-card:nth-child(4).visible { animation-delay: .9s; }
    .hero-card:hover { transform: scale(1.05); box-shadow: 0 16px 46px rgba(0,0,0,0.18); }
    @keyframes gentleFloat { 0% { transform: translateY(0); } 50% { transform: translateY(-6px); } 100% { transform: translateY(0); } }

    /* 1) Team: soft glow on appear */
    .card-team::after { content:''; position:absolute; inset:0; background: radial-gradient(ellipse at 60% 40%, rgba(255,255,255,0.45), rgba(255,255,255,0) 60%); opacity: 0; transition: opacity 1s ease; }
    .card-team.fade-in.visible::after { opacity: 1; animation: softGlow 3s ease-in-out infinite alternate; }
    @keyframes softGlow { from { opacity: .35; } to { opacity: .55; } }

    /* 2) Call center: slide-in from right + subtle audio ripple */
    .slide-right.fade-in { transform: translateX(40px); }
    .slide-right.fade-in.visible { transform: translateX(0); }
    .card-call::after { content:''; position:absolute; inset:0; background: radial-gradient(circle at 80% 50%, rgba(0,123,255,0.20) 0%, rgba(0,123,255,0) 45%), radial-gradient(circle at 85% 55%, rgba(0,123,255,0.15) 0%, rgba(0,123,255,0) 35%); opacity: 0; }
    .card-call.fade-in.visible::after { opacity: 1; animation: rippleWaves 3.2s ease-out infinite; }
    .card-call:hover { filter: brightness(1.1); }
    @keyframes rippleWaves { 0%{ background-size: 0 0, 0 0; } 60%{ background-size: 140% 140%, 120% 120%; } 100%{ background-size: 160% 160%, 140% 140%; } }

    /* 3) SNS neon gradient + bounce */
    .card-sns::before { content:''; position:absolute; inset:0; background: linear-gradient(135deg, rgba(255,0,149,0.25), rgba(0,163,255,0.25), rgba(140,0,255,0.25)); background-size: 200% 200%; mix-blend-mode: screen; opacity: .6; animation: neonFlow 8s linear infinite; }
    .card-sns.fade-in.visible { animation: iconBounce 1s ease; }
    @keyframes neonFlow { 0%{ background-position: 0% 50%; } 50%{ background-position: 100% 50%; } 100%{ background-position: 0% 50%; } }
    @keyframes iconBounce { 0%{ transform: translateY(20px); } 100%{ transform: translateY(0); } }
    .card-sns:hover::before { filter: brightness(1.15); }

    /* 4) Skyline Ken Burns + spotlight */
    .card-skyline { overflow: hidden; }
    .card-skyline.fade-in.visible { animation: kenBurnsSky 14s ease-in-out infinite alternate; }
    .card-skyline::after { content:''; position:absolute; inset:0; background: radial-gradient(ellipse at 60% 70%, rgba(255,215,0,0.18), rgba(255,215,0,0) 60%); opacity: 0; transition: opacity 1.2s ease; }
    .card-skyline.fade-in.visible::after { opacity: 1; }
    @keyframes kenBurnsSky { from { transform: scale(1.05); } to { transform: scale(1.12); } }

    /* Small screens */
    @media (max-width: 992px) { .hero-tiles { left: 4%; bottom: 5%; grid-template-columns: repeat(2, 150px); grid-auto-rows: 100px; } .hero-card{ width:150px; height:100px; } }
    /* Hide hero tiles on small screens to avoid faces being visible */
    @media (max-width: 600px) { .hero-tiles { display: none; } }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const images = [
            "{{ asset('image/pro1.jpg') }}",
            "{{ asset('image/pro2.jpg') }}",
            "{{ asset('image/pro3.jpg') }}",
            "{{ asset('image/pro4.jpg') }}"
        ];
        const bgA = document.querySelector('.company-hero .bg-a');
        const bgB = document.querySelector('.company-hero .bg-b');
        if (!bgA || !bgB) return;

        let index = 0;
        let showingA = true;

        const setImage = (el, url) => { el.style.backgroundImage = `url('${url}')`; };

        setImage(bgA, images[0]);
        bgA.classList.add('active');
        setImage(bgB, images[1]);
        let nextIndex = 2;

        const swap = () => {
            if (showingA) {
                setImage(bgB, images[index = (index + 1) % images.length]);
                bgA.classList.remove('active');
                bgB.classList.add('active');
            } else {
                setImage(bgA, images[index = (index + 1) % images.length]);
                bgB.classList.remove('active');
                bgA.classList.add('active');
            }
            showingA = !showingA;
        };

        // Change every 3 seconds
        setInterval(swap, 3000);
    });
</script>
@endpush
