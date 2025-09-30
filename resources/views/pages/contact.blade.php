@extends('layouts.app')

@section('title', 'お問い合わせ - 株式会社SAVRUST | Contact')
@section('description', '株式会社SAVRUSTへのお問い合わせはこちらから。コールセンター事業やSNS運用代行についてご相談ください。')

@section('content')
<!-- Hero Section -->
<section class="hero japanese-pattern" style="background-image: url('{{ asset('image/contact.jpg') }}'); background-size: cover; background-position: center; height: 50vh; min-height: 400px;">
    <div class="hero-content" style="text-align: center; color: #fff; padding: 0 20px;">
        <div id="typewriter" class="fade-in calligraphic-text" aria-live="polite" style="white-space: pre-line; line-height: 2; font-size: 2.2rem; letter-spacing: .02em; font-variant-numeric: tabular-nums; text-shadow: 0 3px 12px rgba(0,0,0,0.5);"></div>
        <span id="cursor" class="fade-in" style="display:inline-block; margin-left:2px; font-size: 2.2rem; color: var(--japanese-gold);">｜</span>
    </div>
    
    <!-- Sakura Petals -->
    <div class="sakura-petal" style="left: 15%; animation-delay: 1s;"></div>
    <div class="sakura-petal" style="left: 85%; animation-delay: 3s;"></div>
</section>

<style>
@media (max-width: 768px) {
    .hero {
        height: 40vh !important;
        min-height: 300px !important;
    }
    #typewriter {
        font-size: 1.7rem !important;
    }
    #cursor {
        font-size: 1.7rem !important;
    }
}

@media (max-width: 480px) {
    #typewriter {
        font-size: 1.4rem !important;
    }
    #cursor {
        font-size: 1.4rem !important;
    }
}
</style>

<!-- Contact Form (modern styles + animated validation) -->
<style>
    .form-modern{--c-border:#d0e3fa;--c-focus:#4e8cff;--c-error:#ff7373;--c-ok:#2ecc71}
    .form-modern .card{border-radius:16px;box-shadow:0 18px 50px rgba(0,0,0,.08);border:1px solid rgba(0,0,0,.04)}
    .form-modern .form-group{position:relative;margin-bottom:1.35rem}
    .form-modern .form-group input,
    .form-modern .form-group textarea,
    .form-modern .form-group select{width:100%;border:2px solid var(--c-border);background:#fff;border-radius:12px;padding:1.1rem 1rem .9rem;transition:border-color .25s, box-shadow .25s}
    .form-modern .form-group textarea{min-height:160px}
    .form-modern .form-group input:focus,
    .form-modern .form-group textarea:focus,
    .form-modern .form-group select:focus{border-color:var(--c-focus);box-shadow:0 0 0 4px rgba(78,140,255,.12);outline:none}
    .form-modern .float-label{position:absolute;left:14px;top:14px;color:#6b7280;font-size:.95rem;pointer-events:none;transition:all .2s ease}
    /* Always show top labels above inputs */
    .form-modern .top-label{display:block;margin:0 0 .35rem;color:#374151;font-weight:600}
    /* Hide in-input floating label text since top-label is used */
    .form-modern .float-label{display:none}
    .form-modern .form-group input:not(:placeholder-shown)~.float-label,
    .form-modern .form-group textarea:not(:placeholder-shown)~.float-label,
    .form-modern .form-group input:focus~.float-label,
    .form-modern .form-group textarea:focus~.float-label,
    .form-modern .form-group select:focus~.float-label{top:-8px;left:10px;background:#fff;padding:0 .35rem;font-size:.75rem;color:var(--c-focus)}
    .form-modern .error-msg{color:var(--c-error);font-size:.85rem;margin-top:.35rem;min-height:1em;opacity:0;transform:translateY(-4px);transition:opacity .2s ease, transform .2s ease}
    .form-modern .is-error + .error-msg{opacity:1;transform:translateY(0)}
    .form-modern .is-error{border-color:var(--c-error)!important;box-shadow:0 0 0 4px rgba(255,115,115,.12)!important}
    .form-modern .is-valid{border-color:var(--c-ok)!important;box-shadow:0 0 0 4px rgba(46,204,113,.12)!important}
    @keyframes shake{10%,90%{transform:translateX(-1px)}20%,80%{transform:translateX(2px)}30%,50%,70%{transform:translateX(-4px)}40%,60%{transform:translateX(4px)}}
    .form-modern .shake{animation:shake .35s ease}
    .form-modern .submit-wrap{margin-top:1.5rem}
    .form-modern .btn-primary{border-radius:12px;padding:1rem 1.25rem;transition:transform .18s ease, box-shadow .18s ease}
    .form-modern .btn-primary:hover{transform:translateY(-1px) scale(1.01);box-shadow:0 10px 30px rgba(78,140,255,.25)}
    /* Intl phone input styles harmonize */
    .iti{width:100%}
    .iti__flag-container .iti__selected-flag{border-radius:10px}
    .iti__selected-flag{background:#f8f9fa; border-right:1px solid #dee2e6}
    .iti__country-list{border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15)}
    .iti__country{font-size:14px}
    .iti__dial-code{color:#495057; font-weight:500}
    /* Avoid overlap between flag/dial code and floating label */
    .form-modern .form-group.phone-group .float-label{left:120px}
    @media (max-width: 540px){ .form-modern .form-group.phone-group .float-label{left:96px} }
    /* Japanese phone number formatting */
    .iti__country-name{font-family:'Zen Kaku Gothic New','Noto Sans JP',sans-serif}
    .iti__selected-flag .iti__flag{width:20px; height:15px}
    /* Agree line in one row */
    .form-modern .agree-inline{display:flex;align-items:center;gap:.5rem;border:2px solid var(--c-border);border-radius:12px;padding:.8rem 1rem;transition:border-color .25s, box-shadow .25s}
    .form-modern .agree-inline:focus-within{border-color:var(--c-focus);box-shadow:0 0 0 4px rgba(78,140,255,.12)}
    .form-modern .agree-inline input[type="checkbox"]{width:20px;height:20px}
    .form-modern .agree-inline a{color:#4e8cff;text-decoration:underline}
    .form-modern .char-counter{position:absolute;right:12px;bottom:8px;font-size:.8rem;color:#888}
</style>
<section class="section form-modern">
    <div class="container">
        <div class="section-title fade-in">
            
            <h1>お問い合わせフォーム</h1>
        </div>
        
        <div style="max-width: 600px; margin: 0 auto;">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin: 0; padding-left: 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card fade-in">
                <form id="contactForm" method="POST" action="https://savrust.com/contact" novalidate>
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="top-label">お名前 *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="" autocomplete="name" required>
                        <label for="name" class="float-label">お名前 *</label>
                        <div class="error-msg"></div>
                    </div>
                    
                    <div class="form-group phone-group">
                        <label for="phone" class="top-label">電話番号 *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', '090-1234-5678') }}" placeholder="090-1234-5678" inputmode="tel" required>
                        <label for="phone" class="float-label">電話番号 *</label>
                        <div class="error-msg"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="top-label">メールアドレス *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="" autocomplete="email" required>
                        <label for="email" class="float-label">メールアドレス *</label>
                        <div class="error-msg"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="top-label">件名 *</label>
                        <select id="subject" name="subject" required>
                            <option value="">選択してください</option>
                            <option value="コールセンター事業について" {{ old('subject') == 'コールセンター事業について' ? 'selected' : '' }}>コールセンター事業について</option>
                            <option value="SNS運用代行について" {{ old('subject') == 'SNS運用代行について' ? 'selected' : '' }}>SNS運用代行について</option>
                            <option value="無料相談" {{ old('subject') == '無料相談' ? 'selected' : '' }}>無料相談</option>
                            <option value="その他" {{ old('subject') == 'その他' ? 'selected' : '' }}>その他</option>
                        </select>
                        <label for="subject" class="float-label">件名 *</label>
                        <div class="error-msg"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="top-label">お問い合わせ内容 *</label>
                        <textarea id="message" name="message" placeholder="" minlength="10" maxlength="1000" required>{{ old('message') }}</textarea>
                        <label for="message" class="float-label">お問い合わせ内容 *</label>
                        <div class="char-counter" id="msgCounter">0 / 1000</div>
                        <div class="error-msg"></div>
                    </div>
                    
                    <div class="form-group">
                        <div class="agree-inline">
                            <input type="checkbox" id="privacy" name="privacy" value="1" required>
                            <label for="privacy" style="margin:0;"> <a href="#">プライバシーポリシー</a> に同意します <span style="color: red;">*</span></label>
                        </div>
                        <div class="error-msg" style="margin-left: .2rem;"></div>
                    </div>
                    
                    <div class="submit-wrap">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">送信する</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="section" style="background: #f8f9fa;">
    <div class="container">
        <div class="section-title fade-in">
            
            <h2>連絡先情報</h2>
        </div>
        
        <div class="cards">
            <div class="card fade-in">
                <div class="card-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3>電話</h3>
                <p>090-1930-2435</p>
                <p style="color: #666; font-size: 0.9rem;">平日 9:00-18:00</p>
            </div>
            
            <div class="card fade-in">
                <div class="card-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>メール</h3>
                <p>savrust1026@gmail.com</p>
                <p style="color: #666; font-size: 0.9rem;">24時間受付</p>
            </div>
            
            <div class="card fade-in">
                <div class="card-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>所在地</h3>
                <p>東京都渋谷区</p>
                <p style="color: #666; font-size: 0.9rem;">札幌市豊平区豊平8条9丁目1-8 オッジオ学園前201</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<style>
.faq-interactive { display: grid; grid-template-columns: 1fr auto 1fr; gap: 1.5rem; align-items: start; }
.faq-col { display: grid; gap: 1rem; }
.faq-card { display: block; text-align: left; padding: 1rem 1.25rem; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); cursor: pointer; transition: transform .2s ease, box-shadow .2s ease; }
.faq-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(0,0,0,0.08); }
.faq-card h3 { margin: 0; font-size: 1rem; color: #333; }

.faq-image-wrap { position: relative; display: flex; justify-content: center; align-items: center; }
.faq-image-wrap img { max-width: 520px; width: 100%; height: auto; display: block; }

.bubble { position: absolute; display: none; max-width: 40%; padding: .8rem 1rem; background: #fff; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 10px 26px rgba(0,0,0,0.12); color: #333; line-height: 1.5; z-index: 2; }
.bubble::after { content: ''; position: absolute; bottom: -10px; left: 24px; border-width: 10px 10px 0 10px; border-style: solid; border-color: #e5e7eb transparent transparent transparent; }
.bubble::before { content: ''; position: absolute; bottom: -9px; left: 24px; border-width: 10px 10px 0 10px; border-style: solid; border-color: #fff transparent transparent transparent; z-index: 1; }

/* approximate head positions (prevent overlap by limiting width and spacing) */
.bubble.male { top: 6%; left: 4%; }
.bubble.female { top: 6%; right: 4%; }

@media (max-width: 992px) {
  .faq-interactive { grid-template-columns: 1fr; }
  .faq-image-wrap { order: -1; margin: 0 auto 1rem; }
  .faq-image-wrap img { max-width: 360px; }
  .bubble { left: 50% !important; right: auto !important; transform: translateX(-50%); max-width: 90%; }
  .bubble.male { top: 4%; }
  .bubble.female { top: 24%; }
}

/* Mobile: place bubbles above heads within the image without overlap */
@media (max-width: 768px) {
  .faq-image-wrap { position: relative; }
  .faq-image-wrap img { max-width: 320px; height: auto; display:block; }
  .bubble {
    position: absolute;
    display: none;
    max-width: 42%;
    transform: translate(-50%, -10%);
    margin: 0;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  }
  .bubble::after, .bubble::before { display: none; }
  /* Position approximations to sit above each person's head */
  .bubble.male { left: 28%; top: 10%; }
  .bubble.female { left: 72%; top: 10%; }
  /* Ensure visibility when toggled */
  #bubble-male[style*="display: block"],
  #bubble-female[style*="display: block"] { display: block !important; }
}
</style>
<section class="section">
     <div class="container">
        <div class="section-title fade-in">
            
            <h2>よくあるご質問</h2>
        </div>


        <div class="faq-interactive">
            <div class="faq-col">
                <button class="faq-card" data-q="Q. 無料相談はどのような内容ですか？" data-a="お客様のビジネス課題やニーズを丁寧にヒアリングし、最適な進め方や概算費用・スケジュール感をご案内します。">
                    <h3>Q. 無料相談はどのような内容ですか？</h3>
                </button>
                <button class="faq-card" data-q="Q. 対応可能な業界はありますか？" data-a="幅広い業界に対応しています。各業界特有の課題にも経験を活かして柔軟に対応します。">
                    <h3>Q. 対応可能な業界はありますか？</h3>
                </button>
                <button class="faq-card" data-q="Q. セキュリティや個人情報保護の対応はどうなっていますか？" data-a="最新のセキュリティ基準に準拠し、データ暗号化・アクセス制御・ログ監査を実施。個人情報は法令に基づき最小権限で厳格に管理します。">
                    <h3>Q. セキュリティや個人情報保護の対応はどうなっていますか？</h3>
                </button>
                <button class="faq-card" data-q="Q. システム導入後のサポート体制はありますか？" data-a="はい。運用・保守サポート（問い合わせ対応、障害一次切り分け、定期アップデート、バックアップ/復旧手順の整備）を継続提供します。">
                    <h3>Q. システム導入後のサポート体制はありますか？</h3>
                </button>
            </div>

            <div class="faq-image-wrap">
                <img src="{{ asset('image/qu.jpg') }}" alt="Q&A イメージ">
                <div id="bubble-male" class="bubble male"></div>
                <div id="bubble-female" class="bubble female"></div>
            </div>

            <div class="faq-col">
                <button class="faq-card" data-q="Q. 契約期間はどのくらいですか？" data-a="短期から長期まで柔軟に対応可能です。状況に応じて最適な契約形態をご提案します。">
                    <h3>Q. 契約期間はどのくらいですか？</h3>
                </button>
                <button class="faq-card" data-q="Q. 成果はどのように測定されますか？" data-a="定期的なレポートとデータ分析で可視化します。KPI を明確にし、継続的に改善します。">
                    <h3>Q. 成果はどのように測定されますか？</h3>
                </button>
                <button class="faq-card" data-q="Q. 自社独自の要件に合わせたカスタマイズは可能ですか？" data-a="可能です。業務フローや既存システム連携要件に合わせ、画面/権限/ワークフロー/自動化処理を柔軟に拡張します。">
                    <h3>Q. 自社独自の要件に合わせたカスタマイズは可能ですか？</h3>
                </button>
                <button class="faq-card" data-q="Q. 海外展開や多言語対応にも対応できますか？" data-a="はい。多言語UI/タイムゾーン/通貨対応や各国規制準拠を考慮した設計が可能です。海外拠点向け運用サポートも行います。">
                    <h3>Q. 海外展開や多言語対応にも対応できますか？</h3>
                </button>
            </div>
        </div>
     </div>
 </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var lines = [
            '社名 株式会社 SAVRUST',
            '本社 札幌市豊平区豊平8条9丁目-8 オッジオ学園前201',
            'TEL 090-1930-2435',
            'MAIL savrust1026@gmail.com'
        ];
        var container = document.getElementById('typewriter');
        var cursor = document.getElementById('cursor');
        if (!container) return;

        var lineIndex = 0;
        var charIndex = 0;
        var typingSpeedMs = 60;
        var linePauseMs = 500;

        function typeNext() {
            if (lineIndex >= lines.length) {
                if (cursor) cursor.remove();
                return;
            }
            var current = lines[lineIndex];
            if (charIndex < current.length) {
                container.textContent += current.charAt(charIndex);
                charIndex++;
                setTimeout(typeNext, typingSpeedMs);
            } else {
                container.textContent += '\n';
                lineIndex++;
                charIndex = 0;
                setTimeout(typeNext, linePauseMs);
            }
        }

        typeNext();
    });

// Animated client-side validation
document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('contactForm');
    if(!form) return;
    // IntlTelInput setup
    const phoneInput = document.getElementById('phone');
    const iti = window.intlTelInput ? window.intlTelInput(phoneInput, {
        initialCountry: 'jp',
        preferredCountries: ['jp','us','gb','kr','cn'],
        utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js',
        separateDialCode: true,
        nationalMode: false,
        autoPlaceholder: 'aggressive',
        placeholderNumberType: 'MOBILE'
    }) : null;

    const validators = {
        name: v => v.trim().length >= 2 || 'お名前は2文字以上で入力してください。',
        phone: v => {
            if (!iti) { const d=v.replace(/[^0-9]/g,''); return (d.length>=7&&d.length<=15)||'電話番号の桁数が正しくありません。'; }
            return (iti.isValidNumber()) || '電話番号の形式が正しくありません。';
        },
        email: v => (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) || 'メールアドレスの形式が正しくありません。',
        subject: v => v && v.trim().length > 0 || '件名を選択してください。',
        message: v => { const len=v.trim().length; return (len>=10 && len<=1000) || 'お問い合わせ内容は10〜1000文字で入力してください。'; },
        privacy: v => v === true || '個人情報保護方針への同意が必要です。'
    };

    function setState(input, ok, msg){
        const group = input.closest('.form-group');
        const err = group ? group.querySelector('.error-msg') : null;
        input.classList.remove('is-valid','is-error');
        if(ok){
            input.classList.add('is-valid');
            if(err){ err.textContent=''; err.previousElementSibling?.classList?.remove('is-error'); }
        }else{
            input.classList.add('is-error','shake');
            if(err) err.textContent = msg || '';
            setTimeout(()=>input.classList.remove('shake'), 400);
        }
    }

    function validateField(input){
        const id = input.id;
        const val = (id === 'privacy') ? input.checked : input.value;
        const rule = validators[id];
        if(!rule) return true;
        const res = rule(val);
        const ok = res === true;
        setState(input, ok, ok ? '' : res);
        return ok;
    }

    [...form.elements].forEach(el=>{
        if(['INPUT','TEXTAREA','SELECT'].includes(el.tagName)){
            el.addEventListener('blur', ()=>validateField(el));
            el.addEventListener('input', ()=>{
                if(el.classList.contains('is-error')) validateField(el);
            });
        }
    });

    // Message counter animation
    const msg = document.getElementById('message');
    const counter = document.getElementById('msgCounter');
    if(msg && counter){
        const update = ()=>{
            const len = msg.value.length;
            counter.textContent = `${len} / 1000`;
            counter.style.color = len < 10 || len > 1000 ? '#ff7373' : '#888';
        };
        msg.addEventListener('input', update);
        update();
    }

    form.addEventListener('submit', function(e){
        let ok = true;
        [...form.elements].forEach(el=>{
            if(['INPUT','TEXTAREA','SELECT'].includes(el.tagName)){
                ok = validateField(el) && ok;
            }
        });
        if(!ok){ e.preventDefault(); return; }
        // replace phone with full international number
        if(iti){ phoneInput.value = iti.getNumber(); }
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var male = document.getElementById('bubble-male');
        var female = document.getElementById('bubble-female');
        var cards = document.querySelectorAll('.faq-card');
        if (!cards.length) return;

        function showBubbles(question, answer) {
            if (male) {
                male.textContent = question;
                male.style.display = 'block';
            }
            if (female) {
                female.textContent = answer;
                female.style.display = 'block';
            }
        }

        function hideBubbles() {
            if (male) male.style.display = 'none';
            if (female) female.style.display = 'none';
        }
 
        cards.forEach(function(card){
            card.addEventListener('click', function(){
                var q = this.getAttribute('data-q') || '';
                var a = this.getAttribute('data-a') || '';
                showBubbles(q, a);
            });
        });

        // Click outside to hide
        document.addEventListener('click', function(e){
            var isBubble = e.target.closest('.bubble');
            var isCard = e.target.closest('.faq-card');
            var isImage = e.target.closest('.faq-image-wrap img');
            // if clicked outside both bubbles and cards, hide
            if (!isBubble && !isCard) {
                hideBubbles();
            }
        });

        // Prevent clicks on bubbles from bubbling to document hide
        [male, female].forEach(function(el){
            if (el) el.addEventListener('click', function(ev){ ev.stopPropagation(); });
        });
    });
</script>
@endpush