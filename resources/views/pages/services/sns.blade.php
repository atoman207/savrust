@extends('layouts.app')

@section('title', 'SNS運用代行 - 株式会社SAVRUST | Social Media Ops')
@section('description', '若い感性とトレンド感度を活かしたSNS運用で、お客様のブランドを効果的にアピール。収益化まで見据えた戦略的な運用を提供します。')

@section('content')
<style>
    :root{
        --page-jp: 'Noto Sans JP', 'Yu Gothic', 'Hiragino Kaku Gothic ProN', Meiryo, sans-serif;
        --page-display: 'Noto Sans JP', sans-serif;
    }
    .sns-hero {
        height: 70vh;
        background-image: url('{{ asset('image/sms.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .sns-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.4);
        z-index: 1;
    }
    .sns-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        max-width: 800px;
        padding: 0 2rem;
    }
    .sns-hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 0 4px 8px rgba(0,0,0,0.5);
        animation: slideInLeft 1s ease-out 0.3s both;
        font-family: var(--page-display);
    }
    .sns-hero p {
        font-size: 1.4rem;
        line-height: 1.6;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        animation: slideInLeft 1s ease-out 0.6s both;
    }
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-40px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    @keyframes kenBurnsZoom {
        0% { transform: scale(1.05); }
        100% { transform: scale(1.15); }
    }
    .sns-hero {
        animation: kenBurnsZoom 20s ease-in-out infinite alternate;
    }
    
    .content-section {
        padding: 6rem 0;
    }
    .content-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 4rem;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .content-grid.reverse {
        grid-template-columns: 1fr 1.2fr;
    }
    .content-text h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
    font-family: var(--page-jp);
    }
    .content-text p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #666;
    }
    .content-image {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .content-image img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .content-image:hover img {
        transform: scale(1.05);
    }
    
    .strategy-section {
        position: relative;
        background: linear-gradient(135deg, #e8f4fd 0%, #f0f8ff 100%);
        padding: 6rem 0;
        overflow: hidden;
    }
    /* foreground photo layer (semi-transparent) placed above the gradient */
    .strategy-section::before {
        content: '';
        position: absolute;
        inset: 0;
        /* Put your meeting/boardroom image at public/image/strategy-room.jpg or change this path */
        background-image: url('{{ asset('image/bgs.jpg') }}');
        background-size: cover;
        background-position: center;
        opacity: 0.3; /* ~30% transparency */
        z-index: 1;
        pointer-events: none;
    }
    .strategy-card {
        position: relative;
        z-index: 2; /* keep the card above the photo layer */
        background: white;
        padding: 3rem 2rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        max-width: 1000px;
        margin: 0 auto;
    }
    .strategy-card h2 {
        font-size: 2.5rem;
        color: #2c3e50;
        margin-bottom: 2rem;
    font-family: var(--page-jp);
    }
    .strategy-card p {
        font-size: 1.2rem;
        line-height: 1.8;
        color: #666;
        margin-bottom: 2rem;
    }
    .strategy-icons {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-top: 2rem;
    }
    .strategy-icon {
        font-size: 4rem;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease;
    }
    .strategy-icon.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .strategy-icon.bounce {
        animation: bounce 0.8s ease;
    }
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-15px); }
        60% { transform: translateY(-8px); }
    }
    
    .results-section {
        padding: 6rem 0;
        background: #f8f9fa;
    }
    .results-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .result-card {
        background: white;
        padding: 2.5rem 2rem;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    .result-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    .result-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    .result-number {
        font-size: 3rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 0.5rem;
    font-family: var(--page-jp);
    }
    .result-description {
        color: #666;
        line-height: 1.6;
        font-size: 0.95rem;
    }
    
    .cta-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 4rem 0;
        text-align: center;
    }
    .cta-content h2 {
        font-size: 2.5rem;
        color: white;
        margin-bottom: 1rem;
    font-family: var(--page-jp);
    }
    .cta-content p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
        margin-bottom: 2rem;
    }
    .cta-button {
        background: white;
        color: #667eea;
        padding: 1.2rem 2.5rem;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(255,255,255,0.3);
    }
    .cta-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 12px 35px rgba(255,255,255,0.4);
        background: #f8f9fa;
        color: #667eea;
    }
    
    @media (max-width: 768px) {
        .sns-hero h1 { font-size: 2.5rem; }
        .sns-hero p { font-size: 1.1rem; }
        .content-grid, .content-grid.reverse { grid-template-columns: 1fr; gap: 2rem; }
        .content-text h2 { font-size: 2rem; }
        .strategy-icons { flex-direction: column; gap: 1.5rem; }
        .results-grid { grid-template-columns: 1fr; }
        .cta-content h2 { font-size: 2rem; }
    }
</style>

<!-- Hero Section -->
<section class="sns-hero">
    <div class="sns-hero-content">
        <h1>SNS運用代行 </h1>
        <p>データとクリエイティブを掛け合わせ、確かな成果を生み出す。</p>
    </div>
</section>

<!-- Section 1: コンセプトセクション -->
<section class="content-section">
    <div class="content-grid">
        <div class="content-text fade-in">
            <h2 style="font-weight: 700;">SNS運用代行の特徴</h2>
            <p style="font-weight: 300;">当社のSNS運用代行は、若さと感性を生かした発信力が強みです。<br>
            単なる「フォロワーを増やす活動」ではなく、収益につながる戦略的な運用を行います。<br>
            日々変化するトレンドをとらえ、スピーディーにコンテンツを発信できる点も評価されています。<br>
            お客様のブランドを魅力的に伝えることで、認知から売上まで一貫した成果を目指します。<br>
            安心して任せられる、信頼感のある運用を心がけています。</p>
        </div>
        <div class="content-image fade-in">
            <img src="{{ asset('image/s1.jpg') }}" alt="明るいオフィスで20代の日本人男女が集まり、ノートPCを見ながら打ち合わせをしている様子">
        </div>
    </div>
</section>

<!-- Section 2: スキル＆強みセクション -->
<section class="content-section" style="background: #f8f9fa;">
    <div class="content-grid reverse">
        <div class="content-image fade-in">
            <img src="{{ asset('image/s2.jpg') }}" alt="日本人女性が動画編集ソフトのタイムラインを操作し、日本人男性がIllustratorで鮮やかなロゴを制作している様子">
        </div>
        <div class="content-text fade-in">
            <h2 style="font-weight: 700;">動画編集・デザイン力</h2>
            <p style="font-weight: 300;">当社の社員は動画編集やデザインスキルに強みを持っています。<br>
            SNSに合わせた短尺動画や画像投稿を、企画から編集までワンストップで制作可能です。<br>
            流行を取り入れつつ、ブランドの世界観に沿った仕上がりを実現します。<br>
            ただ見栄えが良いだけでなく、ユーザーの心を動かすデザインを大切にしています。<br>
            「若手ならではの感覚 × プロの編集力」で他社にはない表現力を提供します。</p>
        </div>
    </div>
</section>

<!-- Section 3: 実績＆効果セクション -->
<section class="content-section">
    <div class="content-grid">
        <div class="content-text fade-in">
            <h2 style="font-weight: 700;">収益化・売上貢献</h2>
            <p style="font-weight: 300;">私たちの運用は「結果が数字に表れる」ことを重視しています。<br>
            フォロワー増加はもちろん、売上や集客につながる運用を徹底しています。<br>
            実際にアカウントを「収益化に直結するメディア」に育ててきた事例も多数あります。<br>
            KPIを明確に設定し、週次・月次で効果を振り返ります。<br>
            安心して任せられる成果志向のSNS運用をお約束します。</p>
        </div>
        <div class="content-image fade-in">
            <img src="{{ asset('image/s3.jpg') }}" alt="20代の日本人スタッフが大型モニターの前に集まり、成果グラフを見て拍手をしている様子">
        </div>
    </div>
</section>

<!-- Section 4: 戦略セクション -->
<section class="content-section" style="background: #f8f9fa;">
    <div class="content-grid reverse">
        <div class="content-image fade-in">
            <img src="{{ asset('image/s4.jpg') }}" alt="20代の日本人女性がホワイトボードに戦略を書き込み、若い日本人チームが立ち上がって議論している様子">
        </div>
        <div class="content-text fade-in">
            <h2 style="font-weight: 700;">ただ増やすだけではないSNS戦略</h2>
            <p style="font-weight: 300;">当社は「数を増やすだけ」の運用では満足しません。<br>
            ユーザーとの接点を深め、信頼関係を築きながら長期的な価値を生み出します。<br>
            最新のデータを基にした戦略設計で、無駄のない運用を実現します。<br>
            一つひとつの投稿を「売上につながる導線」として考え抜いています。<br>
            SNSを事業成長の大きな柱にすることを目指しています。</p>
        </div>
    </div>
</section>

<!-- Section 5: 信頼＆サポートセクション -->
<section class="content-section">
    <div class="content-grid">
        <div class="content-text fade-in">
            <h2 style="font-weight: 700;">安心感・継続支援</h2>
            <p style="font-weight: 300;">お客様に寄り添い、運用開始から日々のサポートまでしっかり対応します。<br>
            改善提案や定期的なレポートを行い、透明性の高い運用を心がけています。<br>
            トラブルや不明点にもスピーディーに対応できる体制を整えています。<br>
            「相談しやすさ」と「安心できる対応力」で長期的な信頼関係を築いています。<br>
            共に歩むパートナーとして、お客様の成長を支えてまいります。</p>
        </div>
        <div class="content-image fade-in">
            <img src="{{ asset('image/s5.jpg') }}" alt="日本人女性がノートPC越しに顧客とオンライン会議をし、日本人男性が後ろからサポートしている様子">
        </div>
    </div>
</section>

<!-- Strategy Section -->
<section class="strategy-section">
    <div class="container">
        <div class="strategy-card fade-in">
            <h2>収益化まで期待した戦略</h2>
            <p>「フォロワーを増やすだけのSNS運用」ではなく、収益化・マネタイズを前提とした実践的な戦略を構築。お客様の事業拡大を力強くサポートし、持続的な成果につなげます</p>

        </div>
    </div>
</section>

<!-- Results Section -->
<section class="results-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>実際の成果例</h2>
        </div>
        
        <div class="results-grid">
            <div class="result-card fade-in">
                <h3>レストラン</h3>
                <div class="result-number" data-target="30000">0</div>
                <div class="result-description">フォロワー数5,000→30,000<br>売上150％UP</div>
            </div>
            
            <div class="result-card fade-in">
                <h3>ECショップ</h3>
                <div class="result-number" data-target="500">0</div>
                <div class="result-description">TikTokビデオバズ<br>売上が急増</div>
            </div>
            
            <div class="result-card fade-in">
                <h3>美容室</h3>
                <div class="result-number" data-target="100">0</div>
                <div class="result-description">Instagram経由で新規予約が<br>毎月100件増加</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" style="background-image: url('{{ asset('image/contactbg.jpg') }}'); background-size: cover; background-position: center; color:#fff;">
    <div class="container">
        <div class="cta-content fade-in" style="background: rgba(0,0,0,0.25); display:inline-block; padding:1rem 2rem; border-radius:12px;">
            <h2>SNSで売上につなげたい企業様に</h2>
            <p>まずはご相談ください</p>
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

        // Strategy icons animation with staggered delays
        const strategyIcons = document.querySelectorAll('.strategy-icon');
        const iconObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.getAttribute('data-delay')) || 0;
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                        setTimeout(() => {
                            entry.target.classList.add('bounce');
                        }, 300);
                    }, delay);
                }
            });
        }, { threshold: 0.1 });

        strategyIcons.forEach(icon => iconObserver.observe(icon));

        // Count-up animation for result numbers
        const resultNumbers = document.querySelectorAll('.result-number');
        const numberObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    animateCountUp(entry.target, target);
                }
            });
        }, { threshold: 0.1 });

        resultNumbers.forEach(number => numberObserver.observe(number));

        function animateCountUp(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 20);
        }
    });
</script>
@endpush

