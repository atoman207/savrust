@extends('layouts.app')

@section('title', 'コールセンター事業 - 株式会社SAVRUST | Call Center')
@section('description', 'アウトバウンド事業とテレマーケティング代行でお客様の営業活動を強力にサポート。経験豊富なスタッフが丁寧に対応いたします。')

@section('content')
<style>
    .callcenter-hero {
        height: 70vh;
        background-image: url('{{ asset('image/call.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .callcenter-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.4);
        z-index: 1;
    }
    .callcenter-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        max-width: 800px;
        padding: 0 2rem;
    }
    .callcenter-hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 0 4px 8px rgba(0,0,0,0.5);
        animation: fadeUpSlide 1s ease-out 0.3s both;
        font-family: 'Zen Maru Gothic', 'Zen Kaku Gothic New', 'Noto Serif JP', serif;
    }
    .callcenter-hero p {
        font-size: 1.4rem;
        line-height: 1.6;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        animation: fadeUpSlide 1s ease-out 0.6s both;
    }
    @keyframes fadeUpSlide {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes kenBurnsZoom {
        0% { transform: scale(1.05); }
        100% { transform: scale(1.15); }
    }
    .callcenter-hero {
        animation: kenBurnsZoom 20s ease-in-out infinite alternate;
    }
    
    /* Section-specific typography - Image-style layout */
    .section-1-text { 
        font-family: 'Zen Maru Gothic', 'Zen Kaku Gothic New', 'Noto Serif JP', 'Yu Mincho', 'Hiragino Mincho ProN', serif; 
        font-weight: 400; 
        letter-spacing: 0.03em; 
        line-height: 1.8; 
        text-align: left;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .section-2-text { 
        font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', 'Yu Gothic', 'Hiragino Kaku Gothic ProN', sans-serif; 
        font-weight: 600; 
        letter-spacing: 0.02em; 
        line-height: 1.7; 
        text-align: left;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .section-3-text { 
        font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', 'Yu Gothic', 'Hiragino Kaku Gothic ProN', sans-serif; 
        font-weight: 500; 
        letter-spacing: 0.025em; 
        line-height: 1.75; 
        text-align: left;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .section-4-text { 
        font-family: 'Zen Maru Gothic', 'Zen Kaku Gothic New', 'Noto Serif JP', 'Yu Mincho', 'Hiragino Mincho ProN', serif; 
        font-weight: 400; 
        letter-spacing: 0.035em; 
        line-height: 1.85; 
        text-align: left;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    
    /* Image-style section headers */
    .section-header {
        text-align: center;
        font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', sans-serif;
        font-weight: 700;
        font-size: 2.5rem;
        color: #1a365d;
        margin-bottom: 2rem;
        letter-spacing: 0.05em;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Image-style content paragraphs */
    .section-content {
        text-align: left;
        font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', sans-serif;
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4a5568;
        margin-bottom: 1.5rem;
        letter-spacing: 0.02em;
    }
    
    .intro-section {
        padding: 6rem 0;
    }
    .intro-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 4rem;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .intro-text h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        
    }
    .intro-text p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #666;
    }
    .intro-image {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .intro-image img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .intro-image:hover img {
        transform: scale(1.05);
    }
    
    .services-section {
        background: #f8f9fa;
        padding: 6rem 0;
    }
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .service-card {
        background: white;
        padding: 2.5rem 2rem;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        opacity: 0;
        transform: translateY(30px);
    }
    .service-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    .service-icon {
        font-size: 3rem;
        color: #007bff;
        margin-bottom: 1.5rem;
        display: inline-block;
        transition: transform 0.3s ease;
    }
    .service-card:hover .service-icon {
        animation: bounce 0.6s ease;
    }
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }
    .service-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    .service-card p {
        color: #666;
        line-height: 1.6;
    }
    
    .cta-section {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        padding: 4rem 0;
        text-align: center;
    }
    .cta-content h2 {
        font-size: 2.5rem;
        color: #2c3e50;
        margin-bottom: 1rem;
        font-family: 'Zen Maru Gothic', 'Zen Kaku Gothic New', 'Noto Serif JP', serif;
    }
    .cta-content p {
        font-size: 1.2rem;
        color: #666;
        margin-bottom: 2rem;
    }
    .cta-button {
        background: #007bff;
        color: white;
        padding: 1.2rem 2.5rem;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0,123,255,0.3);
    }
    .cta-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 12px 35px rgba(0,123,255,0.4);
        background: #0056b3;
        color: white;
    }
    
    @media (max-width: 768px) {
        .callcenter-hero h1 { font-size: 2.5rem; }
        .callcenter-hero p { font-size: 1.1rem; }
        .intro-grid { grid-template-columns: 1fr; gap: 2rem; }
        .intro-text h2 { font-size: 2rem; }
        .services-grid { grid-template-columns: 1fr; }
        .cta-content h2 { font-size: 2rem; }
        
        /* Mobile responsive for alternating layout */
        .intro-grid[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
        .section-header[style*="text-align: left"] {
            text-align: center !important;
            font-size: 2rem !important;
        }
    }
</style>

<!-- Hero Section -->
<section class="callcenter-hero">
    <div class="callcenter-hero-content">
        <h1>コールセンター事業 </h1>
        <p>的確に、丁寧に、そして迅速に。お客様に寄り添った対応で、最大の満足をお届けします。</p>
    </div>
</section>

<!-- 1) 事業紹介セクション（アウトバウンド事業の全体像） -->
<section class="intro-section" style="background: #fff; padding: 4rem 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
        <div class="intro-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="intro-image fade-in">
                <img src="{{ asset('image/call1.jpg') }}" alt="明るいオフィスで電話対応する20代日本人女性のイメージ" style="width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            </div>
            <div class="intro-text fade-in">
                <h2 class="section-header" style="text-align: left; margin-bottom: 2rem; font-size: 2.4rem; color: #1a365d;">アウトバウンド事業とは</h2>
                <div class="section-content">
                    <p>当社は地域と企業をつなぐ拠点として、対話を起点にした価値提供を幅広く展開しています。正確で温度感のあるコミュニケーションにより、課題発見から案件化、継続的な関係構築まで一貫して支援します。若い感性とデータ運用を組み合わせ、地域に根差した貢献と持続的な成果を両立します。</p>
                    <p>地域と企業を結ぶ「声」の力を、洗練されたフォントで表現します。柔らかさの中に確かな信頼感を漂わせ、読み手に安心感を与えます。余白を活かした文字組みは、若い感性とデータ活用のバランスを象徴します。読みやすさと品格を両立し、事業の本質を視覚的にも伝えます。視線を自然に誘導するフォント設計が、物語を一層引き立てます。</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2) サービス内容セクション（テレマーケティング代行業務の詳細） -->
<section class="services-section" style="background: #f8fafc; padding: 4rem 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
        <div class="intro-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="intro-text fade-in">
                <h2 class="section-header" style="text-align: left; margin-bottom: 2rem; font-size: 2.5rem; color: #1a365d;">成果につながる一件の架電を、確実に。</h2>
                <div class="section-content">
                    <p>私たちは、企業様の営業活動を力強くサポートする アウトバウンド型テレマーケティング代行 を行っています。</p>
                    <p>新規顧客の開拓やアポイントの獲得、さらには商品・サービスのご案内まで、経験豊富な専門オペレーターが貴社の一員となって丁寧かつ戦略的に架電を実施いたします。ただ電話をかけるのではなく、相手のニーズに寄り添いながら自然なコミュニケーションを心がけることで、成果につながる対話を生み出します。その結果、営業の効率化を図るとともに、より高い成果を実現するお手伝いをさせていただきます。</p>
                </div>
            </div>
            <div class="intro-image fade-in">
                <img src="{{ asset('image/call2.jpg') }}" alt="ヘッドセットで電話する20代日本人男性と入力する女性のイメージ" style="width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            </div>
        </div>
    </div>
</section>

<!-- 3) 成果・価値セクション（KPI/満足度） -->
<section class="services-section" style="background: #fff; padding: 4rem 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
        <div class="intro-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="intro-image fade-in">
                <img src="{{ asset('image/call3.jpg') }}" alt="会議で成果グラフを共有する若いチームのイメージ" style="width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            </div>
            <div class="intro-text fade-in">
                <h2 class="section-header" style="text-align: left; margin-bottom: 2rem; font-size: 2.5rem; color: #1a365d;">成果とお客様への価値</h2>
                <div class="section-content">
                    <p>KPIで測定し、週次レポートで可視化。CS（顧客満足）と商談化率の両立を目指し、プロセスの継続改善を行います。ダッシュボードで進捗・品質・効果を透明に共有します。</p>
                    <p>数字やKPIを引き立てるシャープなフォント選びが、成果の説得力を高めます。シンプルかつ端正な文字形が、データの正確性と透明性を象徴します。硬さを抑えた文字間隔は、安心して読み進められるリズムをつくります。視覚的に整った書体が、改善の積み重ねを美しく映し出します。成果を可視化するグラフと調和し、全体に統一感をもたらします。</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4) 導入事例・安心感セクション（サポート体制） -->
<section class="services-section" style="background: #f8fafc; padding: 4rem 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
        <div class="intro-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="intro-text fade-in">
                <h2 class="section-header" style="text-align: left; margin-bottom: 2rem; font-size: 2.5rem; color: #1a365d;">導入事例と安心のサポート体制</h2>
                <div class="section-content">
                    <p>導入後も定着支援・品質管理・振り返り改善を継続。万全のエスカレーションとナレッジ共有で、長期的な成果と心理的安心を実現します。</p>
                    <p>落ち着いた明朝体をベースに、信頼と温かみを文字で表現します。やわらかな筆致が、顧客を支える誠実さと長期的な安心感を伝えます。細部まで整った字形は、品質管理と継続支援のきめ細かさを感じさせます。視覚に寄り添う読みやすさが、安心できるパートナー像を強調します。「支える」という意味を、文字の存在感そのものが静かに物語ります。</p>
                </div>
            </div>
            <div class="intro-image fade-in">
                <img src="{{ asset('image/call4.jpg') }}" alt="オンラインで顧客と打合せする若い女性とサポートする同僚のイメージ" style="width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" style="background-image: url('{{ asset('image/contactbg.jpg') }}'); background-size: cover; background-position: center; color: #fff;">
    <div class="container">
        <div class="cta-content fade-in" style="color: #fff; display:inline-block; padding:1rem 2rem; border-radius:12px;">
            <h2 style="color: #ffffff; text-shadow: 0 2px 8px rgba(0,0,0,0.6);">貴社の営業活動を強力にサポートします</h2>
            <p style="color: #ffffff; text-shadow: 0 1px 4px rgba(0,0,0,0.5);">まずはお気軽にご相談ください</p>
            <a href="{{ route('contact') }}" class="cta-button">無料相談はこちら</a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fade-in animation for elements
        const fadeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => observer.observe(el));

        // Service cards animation with staggered delays
        const serviceCards = document.querySelectorAll('.service-card');
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.getAttribute('data-delay')) || 0;
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, delay);
                }
            });
        }, { threshold: 0.1 });

        serviceCards.forEach(card => cardObserver.observe(card));
    });
</script>
@endpush