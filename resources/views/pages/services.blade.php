@extends('layouts.app')

@section('title', '事業内容 - 株式会社SAVRUST | Services')
@section('description', 'SAVRUSTの事業内容をご紹介。コールセンター事業とSNS運用代行でお客様のビジネス成長をサポートします。')

@section('content')

<style>
.services-hero {
    height: 70vh;
    min-height: 500px;
    background-image: url('{{ asset('image/bg (1).jpg') }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    animation: kenBurnsZoom 20s ease-in-out infinite alternate;
}

.services-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
    z-index: 1;
}

.services-hero::after {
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

.services-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    padding: 0 20px;
}

.services-hero h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 4px 8px rgba(0,0,0,0.5);
    animation: fadeUpSlide 1s ease-out 0.3s both;
    font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', sans-serif;
}

.services-hero p {
    font-size: 1.3rem;
    opacity: 0.9;
    animation: fadeUpSlide 1s ease-out 0.6s both;
}


.service-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 3rem;
   
    align-items: stretch; /* ensure grid items stretch to same height */
}

.service-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateY(30px);
    display: flex;
    flex-direction: column; /* allow card children to stack and stretch */
    min-height: 100%;
}

.service-card.visible {
    opacity: 1;
    transform: translateY(0);
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.service-card-image {
    height: 250px;
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
    flex: 0 0 auto; /* image keeps its height, does not stretch */
}

.service-card-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 100%);
    transition: opacity 0.3s ease;
}

.service-card:hover .service-card-image::after {
    opacity: 0.7;
}

.service-card-content {
    padding: 2.5rem;
    display: flex;
    flex-direction: column;
    flex: 1 1 auto; /* make content area fill remaining vertical space */
    justify-content: space-between; /* push button to bottom */
}

.service-card-icon {
    font-size: 3rem;
    color: #007bff;
    margin-bottom: 1.5rem;
    display: block;
}

.service-card h3 {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #333;
}

.service-card p {
    color: #666;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.service-card ul {
    list-style: none;
    padding: 0;
    margin-bottom: 2rem;
}

.service-card ul li {
    padding: 0.5rem 0;
    color: #555;
    position: relative;
    padding-left: 1.5rem;
}

.service-card ul li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #007bff;
    font-weight: bold;
}

.service-card .btn {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-block;
    align-self: flex-start; /* keep button aligned left while content stretches */
}

.service-card .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,123,255,0.3);
}

.why-section{position:relative;background:linear-gradient(135deg,#f9fafb,#eef2f7);overflow:hidden}
.why-section::before{content:'';position:absolute;inset:-40%;background:radial-gradient(60% 60% at 20% 20%,rgba(79,70,229,.08),rgba(79,70,229,0)),radial-gradient(50% 50% at 80% 30%,rgba(14,165,233,.08),rgba(14,165,233,0)),radial-gradient(40% 40% at 60% 80%,rgba(236,72,153,.06),rgba(236,72,153,0));filter:blur(20px);animation:gradientMove 18s ease-in-out infinite alternate;pointer-events:none}

/* Enhanced fade-in */
.fade-in{opacity:0;transform:translateY(20px);transition:opacity .8s ease,transform .8s ease}
.fade-in.visible{opacity:1;transform:translateY(0)}

/* Feature cards */
.features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:2rem;margin-top:3rem}
.feature-card{background:rgba(255,255,255,.85);padding:2.5rem;border-radius:14px;text-align:center;box-shadow:0 6px 16px rgba(0,0,0,.06);transition:all .3s ease;opacity:0;transform:translateY(20px);position:relative;overflow:hidden}
.feature-card.visible{opacity:1;transform:translateY(0)}
.feature-card::after{content:'';position:absolute;inset:0;background:linear-gradient(120deg,rgba(255,255,255,0) 40%,rgba(255,255,255,.35) 50%,rgba(255,255,255,0) 60%);transform:translateX(-120%);transition:transform .6s ease}
.feature-card:hover{transform:translateY(-6px) scale(1.02);box-shadow:0 10px 25px rgba(0,0,0,.08)}
.feature-card:hover::after{transform:translateX(120%)}

/* Icon effects */
.feature-icon{font-size:3rem;color:#4f46e5;margin-bottom:1.5rem;display:block;transition:transform .4s ease,color .4s ease}
.feature-card:hover .feature-icon{transform:rotate(8deg) scale(1.2);color:#4f46e5}

@keyframes kenBurnsZoom {
    0% {
        transform: scale(1);
    }
    100% {
        transform: scale(1.05);
    }
}

@keyframes fadeUpSlide {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes gradientMove{0%{transform:translate3d(0,0,0)}100%{transform:translate3d(4%, -3%, 0)}}

@media (max-width: 768px) {
    .services-hero h1 {
        font-size: 2.5rem;
    }
    .services-hero p {
        font-size: 1.1rem;
    }
    .services-hero {
        height: 60vh;
        background-attachment: scroll;
    }
    .service-cards {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    .service-card-content {
        padding: 2rem;
    }
    .features-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const observer = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{
                if(e.isIntersecting){
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            })
        },{threshold:0.15});
        document.querySelectorAll('.fade-in, .feature-card.fade-in').forEach(el=>observer.observe(el));
    });
</script>
@endpush

<!-- Hero Section -->
<section class="services-hero">
    <div class="services-hero-content">
        <h1>事業内容 </h1>
        <p>課題に最適解を。From strategy through execution, we deliver impact.</p>
    </div>
</section>

<!-- Services Overview -->
<section class="section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>サービス一覧</h2>
        </div>
        
        <div class="service-cards">
<div class="service-cards">
    <div class="service-card fade-in">
        <div class="service-card-image" style="background-image: url('{{ asset('image/call.jpg') }}');"></div>
        <div class="service-card-content">
            <i class="fas fa-phone service-card-icon"></i>
            <h3>コールセンター事業</h3>
            <p>
                株式会社SAVRUSTのコールセンター事業は、単なる電話対応にとどまらず、お客様の営業活動を戦略的に支える「成果創出型サービス」です。  
                アウトバウンド業務とテレマーケティング代行を通じて、新規顧客獲得から既存顧客のフォローまで、幅広く対応します。経験豊富なオペレーターが、企業様のニーズに合わせた柔軟で丁寧なコミュニケーションを実現します。
            </p>
            <p>
                当社の強みは、単なる量産的な対応ではなく、質と成果を追求することです。電話を通じて得られる情報を最大限活用し、企業の成長を加速させます。コールセンター運営の効率化と顧客満足度の向上を両立し、クライアント様のビジネスを確実に支援します。
            </p>
            <ul>
                <li>アウトバウンド業務（新規開拓・販売促進）</li>
                <li>テレマーケティング代行</li>
                <li>顧客フォローアップ</li>
                <li>営業サポートと提案活動</li>
            </ul>
            <a href="{{ route('services.callcenter') }}" class="btn">詳細を見る</a>
        </div>
    </div>
</div>

            
<div class="service-card fade-in">
    <div class="service-card-image" style="background-image: url('{{ asset('image/sms.jpg') }}');"></div>
    <div class="service-card-content">
        <i class="fas fa-share-alt service-card-icon"></i>
        <h3>SNS運用代行</h3>
        <p>
            株式会社SAVRUSTのSNS運用代行は、単なる投稿代行ではなく、戦略から収益化までを見据えた総合的なサポートです。  
            若い感性と高いトレンド感度を活かし、クライアント様のブランド価値を最大化します。SNSを通じた発信は、単なる情報共有ではなく、企業とユーザーとの深いつながりを生み出す大切なコミュニケーション手段です。
        </p>
        <p>
            私たちはデータ分析とクリエイティブ力を組み合わせ、ユーザーの心を掴む投稿企画を提供します。動画編集やデザイン制作も自社で一貫して行い、質の高いコンテンツを迅速に提供可能です。  
            さらに、ただフォロワー数を伸ばすだけでなく、収益化やブランドの長期成長を見据えた戦略を設計し、実行します。
        </p>
        <ul>
            <li>コンテンツ企画・制作（トレンド×ブランド戦略）</li>
            <li>投稿スケジュール管理と効果測定</li>
            <li>動画編集・デザイン制作</li>
            <li>収益化戦略の設計・実行</li>
        </ul>
        <a href="{{ route('services.sns') }}" class="btn">詳細を見る</a>
    </div>
</div>

        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section why-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>選ばれる理由</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card fade-in">
                <i class="fas fa-bolt feature-icon"></i>
                <h3>スピーディーな対応</h3>
                <p>私たちは、迅速な意思決定と実行力で、お客様の課題やご要望にスピーディーにお応えします。
無駄を省き、効率的かつ丁寧なサービスを提供することで、お客様の大切な時間をしっかりと守ります。</p>
            </div>
            <div class="feature-card fade-in">
                <i class="fas fa-lightbulb feature-icon"></i>
                <h3>若い感性とトレンド感度</h3>
                <p>平均年齢20代の若いチームだからこそ、最新トレンドを敏感にキャッチし、フレッシュな感性を活かした提案が可能です。
流行を押さえつつも、お客様のブランドらしさを際立たせるクリエイティブなアプローチで、心を掴む発信をお手伝いします。</p>
            </div>
            <div class="feature-card fade-in">
                <i class="fas fa-chart-line feature-icon"></i>
                <h3>成果重視のアプローチ</h3>
                <p>私たちは「ただ代行する」だけではありません。売上向上や集客拡大といった、事業の成長に直結する成果を最優先に考えています。
データ分析と実行力を組み合わせ、確かな成果を実感できるサービスをお届けします。</p>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>サービス提供の流れ</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card fade-in">
                <i class="fas fa-comments feature-icon"></i>
                <h3>1. ヒアリング</h3>
                <p>まずはお客様のお話をじっくり伺います。ビジネスの課題やご要望、目標を丁寧に理解し、その上で最適な解決策を一緒に考えます。私たちは、対話から始まる信頼関係を大切にしています。</p>
            </div>
            <div class="feature-card fade-in">
                <i class="fas fa-clipboard-list feature-icon"></i>
                <h3>2. 企画・提案</h3>
                <p>ヒアリングで得た情報をもとに、あなただけの戦略とプランを企画します。数字やデータだけでなく、感性やトレンドも取り入れ、効果的で魅力的な提案をご用意します。</p>
            </div>
            <div class="feature-card fade-in">
                <i class="fas fa-cogs feature-icon"></i>
                <h3>3. 実行・運用</h3>
                <p>承認いただいたプランは、迅速かつ丁寧に実行します。私たちは「攻め」と「信頼」を大切に、細やかな運用とフォローで成果を支えます。運用後も伴走しながら、お客様のビジネスを成長へと導きます。</p>
            </div>
            <div class="feature-card fade-in">
                <i class="fas fa-chart-bar feature-icon"></i>
                <h3>4. 成果測定・改善</h3>
                <p>定期的に成果を測定し、改善点を見つけます。常に進化し続けることが、私たちのサービスの特徴です。改善のサイクルを繰り返すことで、より高い成果と満足をお届けします。</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section japanese-pattern cta-section" style="background-image: url('{{ asset('image/contactbg.jpg') }}'); background-size: cover; background-position: center; position: relative;">
    <div class="container" style="text-align:center; color:#fff; position: relative; z-index: 2;">
        <div class="duo-head" style="justify-content:center; gap:.75rem;">
            <div class="en calligraphic-text" style="color:#fff; font-size: 1.7rem; font-weight: 500;">Get Started</div>
            <div class="ja" style="color:#fff; font-size: 0.9rem;">今すぐはじめませんか？</div>
        </div>
        <div class="duo-underline" style="background: linear-gradient(90deg, #fff, rgba(255,255,255,0.7)); opacity:.9; width:60%; margin:0 auto 1.5rem; height: 3px;"></div>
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
@endsection
