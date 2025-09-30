@extends('layouts.app')

@section('title', '株式会社SAVRUST - SAVAGE × TRUST = SAVRUST')
@section('description', '攻めと信頼を理念にお客様ファーストのサービスを提供。コールセンター事業とSNS運用代行でお客様の成功をサポートします。')

@section('content')

<!-- Hero Section -->
<style>
    .hero { 
        position: relative; 
        height: 100vh; 
        min-height: 100vh;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hero-slider { position: absolute; inset: 0; }
    .hero-slide { 
        position: absolute; 
        inset: 0; 
        background-size: cover; 
        background-position: center; 
        opacity: 0; 
        transition: opacity .8s ease; 
    }
    .hero-slide.active { opacity: 1; }
    .hero-content { 
        position: relative; 
        z-index: 2; 
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100%;
        text-align: center;
        padding: 2rem;
    }
    .hero-main-text {
        margin-bottom: 2rem;
    }
    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }
    .hero-buttons .btn {
        padding: 0.8rem 1.5rem;
        font-size: 0.9rem;
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.3s ease;
        min-width: 140px;
        text-align: center;
    }
    .hero-buttons .btn-primary {
        background: linear-gradient(135deg, var(--japanese-gold), var(--japanese-gold-light));
        color: #fff;
        border: 2px solid transparent;
    }
    .hero-buttons .btn-secondary {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255,255,255,0.8);
    }
    .hero-buttons .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    .hero-buttons .btn-primary:hover {
        background: linear-gradient(135deg, var(--japanese-gold-light), var(--japanese-gold));
    }
    .hero-buttons .btn-secondary:hover {
        background: rgba(255,255,255,0.1);
        border-color: #fff;
    }
    .hero-caption { 
        position: absolute; 
        left: 50%; 
        bottom: 2rem; 
        transform: translateX(-50%); 
        z-index: 2; 
        color: #fff; 
        text-align: center; 
        text-shadow: 0 2px 8px rgba(0,0,0,.5); 
        opacity: 0; 
    }
    .hero-caption .hero-caption-en { 
        font-size: 1.2rem; 
        letter-spacing: .5px; 
        opacity: .9; 
        font-weight: 400;
    }
    .hero-caption .hero-caption-ja { 
        font-size: 1.4rem; 
        font-weight: 500; 
        margin-top: .25rem; 
    }
    .hero-title { 
        color: #fff; 
        font-size: 3rem; 
        font-weight: 600; 
        text-shadow: 0 3px 12px rgba(0,0,0,.5); 
        line-height: 1.1;
        margin-bottom: 1rem;
    }
    .hero-subtitle { 
        color: #e9eefc; 
        font-size: 1.4rem; 
        margin-top: .4rem; 
        text-shadow: 0 2px 8px rgba(0,0,0,.4); 
        font-weight: 300;
    }
    .hero::before { 
        content: ""; 
        position: absolute; 
        inset: 0; 
        background: linear-gradient(135deg, rgba(0,0,0,.4), rgba(0,0,0,.2)); 
        z-index: 1; 
    }
    
    /* Japanese Design Elements */
    .hero::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 20%, rgba(201, 169, 110, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(201, 169, 110, 0.1) 0%, transparent 50%);
        z-index: 1;
        pointer-events: none;
    }

    /* Mobile Responsive */
    @media (max-width: 768px){ 
        .hero{ 
            height: 100vh; 
            min-height: 100vh;
        } 
        .hero-content {
            padding: 1.5rem;
        }
        .hero-main-text {
            margin-bottom: 1.5rem;
        }
        .hero-title{ 
            font-size: 1.9rem; 
            line-height: 1.2;
            font-weight: 500;
        } 
        .hero-subtitle{ 
            font-size: 1rem; 
            font-weight: 300;
        }
        .hero-buttons {
            gap: 0.8rem;
        }
        .hero-buttons .btn {
            padding: 0.7rem 1.2rem;
            font-size: 0.85rem;
            min-width: 120px;
        }
        .hero-caption .hero-caption-en {
            font-size: 0.95rem;
            font-weight: 400;
        }
        .hero-caption .hero-caption-ja {
            font-size: 1.1rem;
            font-weight: 500;
        }
    }

    @media (max-width: 480px) {
        .hero {
            height: 100vh;
            min-height: 100vh;
        }
        .hero-content {
            padding: 1rem;
        }
        .hero-main-text {
            margin-bottom: 1.2rem;
        }
        .hero-title {
            font-size: 1.6rem;
            font-weight: 500;
        }
        .hero-subtitle {
            font-size: 0.9rem;
            font-weight: 300;
        }
        .hero-buttons {
            gap: 0.6rem;
            flex-direction: column;
            align-items: center;
        }
        .hero-buttons .btn {
            padding: 0.6rem 1rem;
            font-size: 0.8rem;
            min-width: 160px;
            width: 100%;
            max-width: 200px;
        }
        .hero-caption .hero-caption-en {
            font-size: 0.85rem;
            font-weight: 400;
        }
        .hero-caption .hero-caption-ja {
            font-size: 0.95rem;
            font-weight: 500;
        }
    }

    @media (max-width: 320px) {
        .hero {
            height: 100vh;
            min-height: 100vh;
        }
        .hero-content {
            padding: 0.8rem;
        }
        .hero-main-text {
            margin-bottom: 1rem;
        }
        .hero-title {
            font-size: 1.3rem;
            line-height: 1.3;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .hero-subtitle {
            font-size: 0.8rem;
            margin-top: 0.2rem;
            font-weight: 300;
        }
        .hero-buttons {
            gap: 0.5rem;
            flex-direction: column;
            align-items: center;
        }
        .hero-buttons .btn {
            padding: 0.5rem 0.8rem;
            font-size: 0.75rem;
            min-width: 140px;
            width: 100%;
            max-width: 180px;
        }
        .hero-caption .hero-caption-en {
            font-size: 0.75rem;
            font-weight: 400;
        }
        .hero-caption .hero-caption-ja {
            font-size: 0.85rem;
            font-weight: 500;
        }
        .hero-caption {
            bottom: 1rem;
        }
    }
</style>
<section class="hero" style="font-family: 'Noto Sans JP', 'Yu Gothic', 'Hiragino Kaku Gothic ProN', Meiryo, sans-serif;">
    <!-- hero canvas overlay removed by request -->
    <div class="hero-slider">
        <!-- Slide 1 -->
        <div class="hero-slide active" 
             data-title-en="Collaboration fuels innovation." 
             data-title-ja="協働こそ、革新の源泉。" 
             data-caption-en="Dynamic team collaboration that sparks results" 
             data-caption-ja="成果を生み出す、ダイナミックなチームの協働"></div>

        <!-- Slide 2 -->
        <div class="hero-slide" 
             data-title-en="Trusted support that connects people." 
             data-title-ja="人と人をつなぐ、確かな支援。" 
             data-caption-en="Responsive call center operations, end to end" 
             data-caption-ja="迅速かつ丁寧なコールセンター運営をワンストップで"></div>

        <!-- Slide 3 -->
        <div class="hero-slide" 
             data-title-en="Turn social into sustainable growth." 
             data-title-ja="SNSを、持続的な成長へ。" 
             data-caption-en="Data-led social operations with creative edge" 
             data-caption-ja="データドリブンとクリエイティブでSNS運用を強化"></div>

        <!-- Slide 4 -->
        <div class="hero-slide" 
             data-title-en="Ambition that shapes what’s next." 
             data-title-ja="未来を切り拓く、攻めの意志。" 
             data-caption-en="Scaling with clarity in a changing world" 
             data-caption-ja="変化を読み取り、確実にスケールする戦略"></div>

        <!-- Slide 5 -->
        <div class="hero-slide" 
             data-title-en="Partnerships built on lasting trust." 
             data-title-ja="揺るぎない信頼で、ともに前へ。" 
             data-caption-en="Long-term value through honest execution" 
             data-caption-ja="誠実な実行で、長期的な価値を創出"></div>
    </div>
    
    <div class="hero-content">
        <div class="hero-main-text">
            <h1 class="hero-title"></h1>
            <p class="hero-subtitle"></p>
        </div>
        <div class="hero-buttons">
            <a href="{{ route('services') }}" class="btn btn-primary btn-japanese hover-zen">事業内容を見る</a>
            <a href="{{ route('contact') }}" class="btn btn-secondary btn-japanese hover-zen">お問い合わせ</a>
        </div>
    </div>
    
    <div class="hero-caption"></div>
    
    <!-- Navigation Controls -->
    <button class="hero-arrow prev">‹</button>
    <button class="hero-arrow next">›</button>
    <div class="hero-nav">
        <div class="hero-dot active" data-slide="0"></div>
        <div class="hero-dot" data-slide="1"></div>
        <div class="hero-dot" data-slide="2"></div>
        <div class="hero-dot" data-slide="3"></div>
        <div class="hero-dot" data-slide="4"></div>
    </div>
</section>


<!-- Overview / About Section (Refactored) -->
<section class="section zen-garden japanese-pattern" style="background:#ffffff;">
    <style>
        /* Layout: desktop two-column, mobile single-column. Mobile-first adjustments below. */
        .about-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:2.25rem;
            align-items:center;
            align-content:start;
        }
        .about-left{
            padding-right:0.5rem;
        }
        .about-right{
            padding-left:0.5rem;
        }
        /* Use normal flow for images so stacking is predictable on small screens */
        .about-stack{
            display:flex;
            gap:0.75rem;
            align-items:center;
            justify-content:center;
            flex-wrap:wrap;
        }
        .about-img-a,.about-img-b{
            position:static;
            display:block;
            width:48%;
            max-width:460px;
            border-radius:0.75rem;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            transition:transform .25s ease, box-shadow .25s ease, filter .25s ease, opacity .25s ease;
            object-fit:cover;
        }
        /* Make the primary photo slightly larger on desktop for visual hierarchy */
        .about-img-a{ }
        .about-img-b{ }
        /* Gentle hover effect for pointer devices (no parallax)
           Touch devices will simply show a subtle scale when tapped via :active. */
        .about-img-a:hover,.about-img-b:hover{
            transform:scale(1.03);
            box-shadow:0 18px 40px rgba(0,0,0,0.12);
        }
        .about-img-a:active,.about-img-b:active{
            transform:scale(1.02);
        }
        .about-title{
            font-family:'Zen Kaku Gothic New','Zen Maru Gothic','Noto Sans JP',sans-serif;
            font-weight:500;
            font-size:2.4rem;
            letter-spacing:.8px;
            opacity:0;
            transform:translateY(16px);
            animation:fadeUp .8s ease forwards;
            text-shadow:0 2px 4px rgba(0,0,0,0.1);
            color: var(--japanese-charcoal);
        }
        .about-p{
            font-family:'Zen Kaku Gothic New','Zen Maru Gothic','Noto Sans JP',sans-serif;
            font-size:0.9rem;
            line-height:1.7;
            color:#333;
            margin:1.5rem 0;
            opacity:0;
            transform:translateY(10px);
            letter-spacing:0.02em;
            font-weight:300;
        }
        .about-p.in-view{
            animation:fadeUp .6s ease forwards;
        }
        .about-highlight{
            font-weight:500;
            color: var(--japanese-gold);
            background: linear-gradient(135deg, var(--japanese-gold), var(--japanese-gold-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .about-vision{
            font-family:'Zen Kaku Gothic New','Zen Maru Gothic','Noto Sans JP',sans-serif;
            font-size:1rem;
            font-weight:400;
            text-align:center;
            margin-top:2rem;
            color: var(--japanese-charcoal);
            letter-spacing:0.03em;
            text-shadow:0 1px 2px rgba(0,0,0,0.1);
        }
        .typing{
            border-right:2px solid var(--japanese-gold);
            white-space:nowrap;
            overflow:hidden;
        }
        @keyframes fadeUp{
            to{opacity:1;transform:translateY(0)}
        }
        @keyframes zoomIn{
            from{opacity:0;transform:scale(.96)}
            to{opacity:1;transform:scale(1)}
        }
        @keyframes floatY{
            0%,100%{transform:translateY(0)}
            50%{transform:translateY(-8px)}
        }
        @keyframes neonPulse{
            0%,100%{box-shadow:0 18px 50px rgba(201, 169, 110, 0.2), 0 0 0 rgba(201, 169, 110, 0)}
            50%{box-shadow:0 22px 60px rgba(201, 169, 110, 0.18), 0 0 20px rgba(201, 169, 110, 0.06)}
        }
        .duo-head{
            display:flex;
            align-items:flex-end;
            gap:1rem;
            margin-bottom:.5rem;
        }
        .duo-head .en{
            font-family:'Zen Kaku Gothic New','Zen Maru Gothic','Noto Sans JP',sans-serif;
            font-weight:500;
            font-size:2rem;
            line-height:1;
            color: var(--japanese-charcoal);
            letter-spacing:0.05em;
            text-shadow:0 2px 4px rgba(0,0,0,0.1);
        }
        .duo-head .ja{
            color: var(--japanese-indigo);
            margin-bottom:.35rem;
            font-size: 1.1rem;
        }
        .duo-underline{
            height:3px;
            background: linear-gradient(90deg, var(--japanese-gold), var(--japanese-gold-light));
            width:25%;
            margin:.5rem 0 2rem;
            border-radius: 2px;
        }

        /* Mobile Responsive: stack content with images above text for clearer reading flow on small screens */
        @media (max-width: 900px){
            .about-grid{
                grid-template-columns:1fr;
                gap:1.5rem;
            }
            /* Prefer image block first on narrow devices to match common Japanese layouts */
            .about-right{
                order:1;
            }
            .about-left{
                order:2;
            }
            .about-stack{
                width:100%;
                gap:0.6rem;
                justify-content:center;
            }
            .about-img-a,.about-img-b{
                width:48%;
            }
            .about-title{
                font-size:1.9rem;
                font-weight:500;
            }
            .about-p{
                font-size:0.92rem;
                font-weight:300;
            }
            .duo-head .en {
                font-size: 1.7rem;
                font-weight:500;
            }
        }

        @media (max-width: 768px) {
            .about-title {
                font-size: 1.6rem;
                font-weight:500;
            }
            .about-p {
                font-size: 0.8rem;
                font-weight:300;
            }
            .about-vision {
                font-size: 0.9rem;
                font-weight:400;
            }
            .duo-head .en {
                font-size: 1.4rem;
                font-weight:500;
            }
            .about-stack {
                min-height: 200px;
            }
        }

        @media (max-width: 480px) {
            .about-title {
                font-size: 1.3rem;
                font-weight:500;
            }
            .about-p {
                font-size: 0.75rem;
                font-weight:300;
            }
            .about-vision {
                font-size: 0.85rem;
                font-weight:400;
            }
            .duo-head .en {
                font-size: 1.2rem;
                font-weight:500;
            }
        }

        @media (max-width: 480px) {
            .about-img-a,.about-img-b{
                width:48%;
            }
        }

        @media (max-width: 360px) {
            /* Very small devices: make images full-width and readable text sizes */
            .about-grid{ gap:1rem; }
            .about-stack{ gap:0.5rem; }
            .about-img-a,.about-img-b{ width:100%; }
            .about-title { font-size:1.05rem; }
            .about-p { font-size:0.78rem; line-height:1.5; margin:0.85rem 0; }
            .about-vision { font-size:0.78rem; margin-top:1.2rem; }
            .duo-head .en { font-size:0.98rem; }
            .duo-head .ja { font-size:0.82rem; }
        }

        @media (max-width: 320px) {
            /* Perfect layout at 320px: images stacked, readable spacing */
            .about-grid{ grid-template-columns:1fr; gap:0.75rem; }
            .about-right{ order:1; }
            .about-left{ order:2; }
            .about-img-a,.about-img-b{ width:100%; border-radius:0.6rem; }
            .about-title { font-size:1rem; }
            .about-p { font-size:0.72rem; line-height:1.45; margin:0.6rem 0; }
            .about-vision { font-size:0.74rem; margin-top:1rem; }
            .duo-head .en { font-size:0.95rem; }
            .duo-head .ja { font-size:0.8rem; }
        }
    </style>
<div class="container" style="font-family: 'Noto Sans JP', 'Yu Gothic', 'Hiragino Kaku Gothic ProN', Meiryo, sans-serif;">
    <!-- セクションタイトル -->
    <div class="section-title">
        <div class="duo-head">
            <div class="en">About Us</div>
            <div class="ja">私たちについて</div>
        </div>
        <div class="duo-underline"></div>
    </div>

    <!-- About セクション -->
    <div class="about-grid">
        <!-- 左側 -->
        <div class="about-left">
            <h3 class="font-english" style="font-size:1.4rem;color:#888;margin-bottom:.25rem;">
                SAVAGE × TRUST = SAVRUST
            </h3>
            <p class="about-p reveal font-japanese" style="animation-delay:.1s">
                私たちは20代を中心とした若いチームでありながら、多様な業界経験と確かな技術力を持ち合わせています。新しい挑戦や変化を恐れず、常に柔軟な発想で課題に向き合うことで、迅速かつ的確なサービス提供を実現しています。
また、単なる若さだけではなく、チーム全体で培ってきた知見と実績を活かし、クライアントの課題解決や事業拡大を力強くサポートします。
            </p>
            <p class="about-p reveal font-japanese" style="animation-delay:.3s">
                さらに、当社は多様な働き方を積極的に取り入れています。代理店契約や在宅ワークを導入することで、社員一人ひとりが自分のライフスタイルに合わせて働くことが可能です。これにより、社員のワークライフバランスが向上し、モチベーションと生産性が高まっています。
こうした柔軟な働き方は、社員の成長や自己実現にもつながり、結果としてより高品質で迅速なサービスを提供できる基盤となっています。私たちは、チーム全員が主体的に成長し、共に未来を切り拓くことを大切にしています。
            </p>
        </div>

        <!-- 右側 -->
        <div class="about-right" style="position:relative">
            <p class="about-p reveal font-japanese" style="animation-delay:.5s">
                当社の<strong class="about-highlight">SNS運用代行</strong>は、リアルな流行や若者コミュニティの感覚を取り入れ、成果に直結する戦略を実現します。
            </p>
            <div class="about-stack">
                <img src="{{ asset('image/coabout1.jpg') }}" alt="チームの雰囲気" class="about-img-a" loading="lazy">
                <img src="{{ asset('image/coabout2.jpg') }}" alt="SNS運用の象徴スマートフォン" class="about-img-b" loading="lazy">
            </div>
            <p class="about-p reveal font-japanese" style="animation-delay:.7s">
                最先端の<strong class="about-highlight">AIツール</strong>を駆使し、高精度で効率的なサービスを提供。さらに、お客様のニーズに応じた<strong class="about-highlight">柔軟な料金プラン</strong>をご用意しております。
            </p>
        </div>
    </div>

    <!-- ビジョン -->
    <div class="about-vision">
        <span id="about-vision-text" class="typing font-japanese"
              data-plain="攻めと信頼を理念に、次世代を牽引する存在を目指しています。"
              data-final="<span class='about-highlight'>攻め</span>と<span class='about-highlight'>信頼</span>を理念に、次世代を牽引する存在を目指します。">
        </span>
    </div>
</div>

    
</section>



<!-- CTA Section -->
<style>
    /* CTA Section Responsive Styles */
    @media (max-width: 768px) {
        .cta-section .en {
            font-size: 1.4rem !important;
            font-weight: 500 !important;
        }
        .cta-section .ja {
            font-size: 0.8rem !important;
        }
        .cta-section p {
            font-size: 0.8rem !important;
            font-weight: 300 !important;
        }
        .cta-button {
            font-size: 0.8rem !important;
            padding: 0.6rem 1.4rem !important;
            font-weight: 500 !important;
        }
    }

    @media (max-width: 480px) {
        .cta-section .en {
            font-size: 1.2rem !important;
            font-weight: 500 !important;
        }
        .cta-section .ja {
            font-size: 0.75rem !important;
        }
        .cta-section p {
            font-size: 0.75rem !important;
            font-weight: 300 !important;
        }
        .cta-button {
            font-size: 0.75rem !important;
            padding: 0.5rem 1.1rem !important;
            font-weight: 500 !important;
        }
    }

    @media (max-width: 320px) {
        .cta-section .en {
            font-size: 1rem !important;
            font-weight: 500 !important;
        }
        .cta-section .ja {
            font-size: 0.7rem !important;
        }
        .cta-section p {
            font-size: 0.7rem !important;
            margin: 0.5rem 0 1.5rem !important;
            font-weight: 300 !important;
        }
        .cta-button {
            font-size: 0.7rem !important;
            padding: 0.4rem 0.9rem !important;
            font-weight: 500 !important;
        }
        .duo-underline {
            width: 20vw !important;
            margin: 0 auto 1rem !important;
        }
    }
</style>
<section class="section japanese-pattern cta-section" style="background-image: url('{{ asset('image/contactbg.jpg') }}'); background-size: cover; background-position: center; position: relative;">
    <div class="container" style="text-align:center; color:#fff; position: relative; z-index: 2;">
        <div class="duo-head" style="justify-content:center; gap:.75rem;">
            <div class="en calligraphic-text" style="color:#fff; font-size: 1.7rem; font-weight: 500;">Get Started</div>
            <div class="ja" style="color:#fff; font-size: 0.9rem;">今すぐはじめませんか？</div>
        </div>
    <div class="duo-underline" style="background: linear-gradient(90deg, #fff, rgba(255,255,255,0.7)); opacity:.9; height: 3px; width: fit-content; min-width: 2.5rem; margin: 0.2rem 0 1.5rem 0; width: 30vw"></div>
        <p class="fade-in font-japanese" style="opacity:0.95; margin:0.75rem 0 2rem; text-shadow:0 2px 6px rgba(0,0,0,.35); font-size: 0.9rem; line-height: 1.6; font-weight: 300;">課題と目標をお伺いし、最適な進め方をご提案します。</p>
        <a href="{{ route('contact') }}" class="cta-button btn-japanese hover-zen" style="background: linear-gradient(135deg, #fff, #f8f9fa); color: var(--japanese-gold); box-shadow: 0 8px 30px rgba(255,255,255,0.3); border: 2px solid rgba(255,255,255,0.2); font-weight: 500; font-size: 0.9rem; padding: 0.7rem 1.8rem;">無料相談</a>
    </div>
    
    <!-- Japanese Design Overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2)); z-index: 1;"></div>
    
    <!-- Sakura Petals -->
    <div class="sakura-petal" style="left: 10%; animation-delay: 0s;"></div>
    <div class="sakura-petal" style="left: 20%; animation-delay: 2s;"></div>
    <div class="sakura-petal" style="left: 80%; animation-delay: 4s;"></div>
    <div class="sakura-petal" style="left: 90%; animation-delay: 6s;"></div>
</section>

@push('scripts')
<script>
    // Hero Slider
    class HeroSlider {
        constructor() {
            this.slides = document.querySelectorAll('.hero-slide');
            this.dots = document.querySelectorAll('.hero-dot');
            this.caption = document.querySelector('.hero-caption');
            this.heroTitle = document.querySelector('.hero-title');
            this.heroSubtitle = document.querySelector('.hero-subtitle');
            this.prevBtn = document.querySelector('.hero-arrow.prev');
            this.nextBtn = document.querySelector('.hero-arrow.next');
            this.currentSlide = 0;
            this.slideInterval = null;
            this.slideDuration = 5000; // 5 seconds per slide
            this.transitionDuration = 2000; // 2 seconds transition          
            this.init();
        }
        
        init() {
            this.updateSlide();
            this.bindEvents();
            this.startAutoSlide();
        }
        
        startAutoSlide() {
            this.slideInterval = setInterval(() => {
                this.nextSlide();
            }, this.slideDuration);
        }
        
        stopAutoSlide() {
            if (this.slideInterval) {
                clearInterval(this.slideInterval);
            }
        }
        
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            this.updateSlide();
        }
        
        prevSlide() {
            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
            this.updateSlide();
        }
        
        goToSlide(index) {
            this.currentSlide = index;
            this.updateSlide();
        }
        
        updateSlide() {
            // Remove active class from all slides and dots
            this.slides.forEach(slide => slide.classList.remove('active'));
            this.dots.forEach(dot => dot.classList.remove('active'));
            
            // Add active class to current slide and dot
            this.slides[this.currentSlide].classList.add('active');
            this.dots[this.currentSlide].classList.add('active');
            
            // Update caption
            this.updateCaption();
            
            // Restart auto slide
            this.stopAutoSlide();
            this.startAutoSlide();
        }
        
        updateCaption() {
            const activeSlide = this.slides[this.currentSlide];
            const titleEn = activeSlide.getAttribute('data-title-en');
            const titleJa = activeSlide.getAttribute('data-title-ja');
            const captionEn = activeSlide.getAttribute('data-caption-en');
            const captionJa = activeSlide.getAttribute('data-caption-ja');
            
            // Update main hero text
            this.heroTitle.innerHTML = titleEn;
            this.heroSubtitle.innerHTML = titleJa;
            
            // Create bilingual caption HTML
            this.caption.innerHTML = `
                <div class="hero-caption-en">${captionEn}</div>
                <div class="hero-caption-ja">${captionJa}</div>
            `;
            
            // Apply different animations based on slide
            this.caption.className = 'hero-caption';
            switch(this.currentSlide) {
                case 0: // Business Team
                    this.caption.style.animation = 'fadeUpSlide 1s ease-out 0.9s forwards';
                    break;
                case 1: // Call Center
                    this.caption.style.animation = 'slideInLeft 1s ease-out 0.9s forwards';
                    break;
                case 2: // Smartphone
                    this.caption.style.animation = 'typingEffect 2s ease-out 0.9s forwards';
                    break;
                case 3: // Cityscape
                    this.caption.style.animation = 'glowEffect 2s ease-out 0.9s forwards';
                    break;
                case 4: // Handshake
                    this.caption.style.animation = 'fadeUpSlide 1s ease-out 0.9s forwards';
                    break;
            }
        }
        
        bindEvents() {
            // Arrow navigation
            this.prevBtn.addEventListener('click', () => {
                this.prevSlide();
            });
            
            this.nextBtn.addEventListener('click', () => {
                this.nextSlide();
            });
            
            // Dot navigation
            this.dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    this.goToSlide(index);
                });
            });
            
            // Pause on hover
            const hero = document.querySelector('.hero');
            hero.addEventListener('mouseenter', () => {
                this.stopAutoSlide();
            });
            
            hero.addEventListener('mouseleave', () => {
                this.startAutoSlide();
            });
            
            // Touch/swipe support
            let startX = 0;
            let endX = 0;
            
            hero.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
            });
            
            hero.addEventListener('touchend', (e) => {
                endX = e.changedTouches[0].clientX;
                this.handleSwipe(startX, endX);
            });
        }
        
        handleSwipe(startX, endX) {
            const threshold = 50;
            const diff = startX - endX;
            
            if (Math.abs(diff) > threshold) {
                if (diff > 0) {
                    this.nextSlide();
                } else {
                    this.prevSlide();
                }
            }
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Set background images dynamically
        const slides = document.querySelectorAll('.hero-slide');
        const images = [
            '{{ asset("image/bg (1).jpg") }}',
            '{{ asset("image/bg (2).jpg") }}',
            '{{ asset("image/bg (3).jpg") }}',
            '{{ asset("image/bg (4).jpg") }}',
            '{{ asset("image/bg (5).jpg") }}'
        ];
        
        slides.forEach((slide, index) => {
            if (images[index]) {
                slide.style.backgroundImage = `url('${images[index]}')`;
            }
        });
        
        // Initialize hero slider
        new HeroSlider();

        // Canvas overlay disabled by request
        // (All canvas-related code intentionally removed)
     
        // About section: reveal animations
        const observer = new IntersectionObserver((entries)=>{
            entries.forEach((entry)=>{
                if(entry.isIntersecting){
                    const el = entry.target;
                    setTimeout(()=>{ el.classList.add('in-view'); }, parseFloat(el.style.animationDelay||0)*1000);
                    observer.unobserve(el);
                }
            });
        },{threshold:0.2});
        document.querySelectorAll('.about-p.reveal').forEach(p=>observer.observe(p));

        // About section: typing effect for the final vision line
        const visionEl = document.getElementById('about-vision-text');
        if(visionEl){
            const plain = visionEl.getAttribute('data-plain')||'';
            let i = 0;
            const speed = 30;
            const type = ()=>{
                if(i <= plain.length){
                    visionEl.textContent = plain.slice(0,i);
                    i++; setTimeout(type, speed);
                }else{
                    const html = visionEl.getAttribute('data-final')||plain;
                    visionEl.innerHTML = html;
                    visionEl.classList.remove('typing');
                }
            };
            const vObs = new IntersectionObserver((entries)=>{
                if(entries.some(e=>e.isIntersecting)){
                    type(); vObs.disconnect();
                }
            },{threshold:0.3});
            vObs.observe(visionEl);
        }

        // About images: simplified, accessible interaction
        // - Avoid heavy parallax for clarity and performance
        // - For pointer devices we add a focus/hover scale; for touch devices :active handles tap feedback
        (function(){
            const stack = document.querySelector('.about-stack');
            if(!stack) return;
            const imgs = Array.from(stack.querySelectorAll('img'));

            // Add keyboard focus support
            imgs.forEach(img=>{
                img.setAttribute('tabindex', '0');
                img.style.willChange = 'transform, box-shadow, opacity';

                img.addEventListener('focus', ()=>{
                    img.style.transform = 'scale(1.03)';
                    img.style.boxShadow = '0 18px 40px rgba(0,0,0,0.12)';
                });
                img.addEventListener('blur', ()=>{
                    img.style.transform = '';
                    img.style.boxShadow = '';
                });
            });

            // Simple click/tap toggling on very small screens to allow users to enlarge images if desired
            let lastTapped = null;
            imgs.forEach(img=>{
                img.addEventListener('click', (e)=>{
                    // On screens <= 480px, toggle an "enlarged" state on tap to avoid hover reliance
                    if(window.matchMedia('(max-width:480px)').matches){
                        const already = img.classList.contains('tapped');
                        imgs.forEach(i=>i.classList.remove('tapped'));
                        if(!already){
                            img.classList.add('tapped');
                            img.style.transform = 'scale(1.04)';
                        } else {
                            img.classList.remove('tapped');
                            img.style.transform = '';
                        }
                        lastTapped = img;
                    }
                });
            });

            // Clear tapped state when tapping outside
            document.addEventListener('click', (e)=>{
                if(!stack.contains(e.target) && lastTapped){
                    imgs.forEach(i=>{ i.classList.remove('tapped'); i.style.transform = ''; });
                    lastTapped = null;
                }
            });
        })();
    });
</script>
@endpush
@endsection