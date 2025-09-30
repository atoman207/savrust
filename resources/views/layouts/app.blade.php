<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '株式会社SAVRUST')</title>
    <meta name="description" content="@yield('description', 'SAVAGE × TRUST = SAVRUST 攻めと信頼を理念にお客様ファーストのサービスを提供')">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
    
    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700;900&family=Noto+Serif+JP:wght@400;600;700;900&family=Montserrat:wght@300;400;500;600;700;800;900&family=Shippori+Mincho:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/japanese-design.css') }}" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

          /* Global typography scale
              - NOTE: This site uses Noto Sans JP (日本語) for body/japanese text
              - Display/headers use Montserrat for English/impact
              - Reduce base size slightly for a tighter, mobile-friendly rhythm */
          html { font-size: 110%; }

        /* Typography System - Noto Sans JP + Montserrat */
        :root {
            /* Japanese text - Noto Sans JP */
            --font-japanese: 'Noto Sans JP';
            
            /* English text - Montserrat */
            --font-english: ' sans-serif';
            
            /* Primary font stack - Japanese with English fallback */
            --font-primary: var(--font-japanese);
            
            /* Legacy display */
            --font-display: var(--font-japanese), ;
            
            /* Site title font (calligraphic/mincho) */
            --font-title: 'Noto Serif JP';
            
            /* Body text - Noto Sans JP for readability */
            --font-body: var(--font-japanese);
        }

        body {
            font-family: var(--font-primary);
            line-height: 1.7;
            color: #333;
            font-weight: 400;
            overflow-x: hidden;
            letter-spacing: 0.02em;
        }

        /* Typography Classes */
        .font-japanese { font-family: var(--font-japanese); }
        .font-english { font-family: var(--font-english); }
        .font-primary { font-family: var(--font-primary); }
        .font-display { font-family: var(--font-display); }
        .font-body { font-family: var(--font-body); }
        
        /* Enhanced calligraphic style for headings */
        .calligraphic { 
            font-family: var(--font-title); 
            font-weight: 700; 
            letter-spacing: 0.05em; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Modern heading hierarchy - use title font and smaller sizes */
        h1, .h1 { 
            font-family: var(--font-title); 
            font-weight: 800; 
            letter-spacing: 0.02em; 
            font-size: 2.4rem;
            line-height: 1.25;
        }
        h2, .h2 { 
            font-family: 'Noto Serif JP', 'Yu Mincho', 'Hiragino Mincho ProN', serif; 
            font-weight: 700; 
            letter-spacing: 0.02em; 
            font-size: 1.5rem; /* ~5px smaller than previous 1.8rem */
            line-height: 1.3;
        }
        h3, .h3 { 
            font-family: var(--font-title); 
            font-weight: 600; 
            letter-spacing: 0.015em;
            font-size: 1.35rem;
            line-height: 1.35;
        }
        
        /* Navigation - Noto Sans JP */
        .nav a, .mobile-nav-menu a { 
            font-family: var(--font-japanese); 
            font-weight: 500; 
        }
        
        /* Buttons - Montserrat for modern feel */
        :root {
            --btn-transition: 220ms;
            --btn-ease: cubic-bezier(0.2, 0.9, 0.3, 1);
            --btn-press-duration: 140ms;
        }

        .btn, .cta-button {
            font-family: var(--font-english);
            font-weight: 600;
            transition: transform var(--btn-transition) var(--btn-ease),
                        box-shadow var(--btn-transition) var(--btn-ease),
                        background-color var(--btn-transition) var(--btn-ease),
                        color var(--btn-transition) var(--btn-ease);
            will-change: transform, box-shadow;
            -webkit-tap-highlight-color: transparent;
            backface-visibility: hidden;
            transform-origin: center;
        }
        
        /* Body text - Noto Sans JP for readability */
        p, .body-text { 
            font-family: var(--font-body); 
            line-height: 1.7; 
        }
        
        /* English text sections */
        .english-text { 
            font-family: var(--font-english); 
            font-weight: 500; 
            letter-spacing: 0.01em; 
        }

        /* Container System */
        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .container-wide {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header - Mobile First Design */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        }

        .header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            height: 100px;
        }

        .header-content {
            max-width: 1800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: 90%;
            position: relative;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c2c2c;
            text-decoration: none;
            display: flex;
            align-items: center;
            letter-spacing: -0.02em;
            transition: all 0.3s ease;
            z-index: 1001;
            font-family: var(--font-display);
        }

        .logo img {
            height: 32px;
            width: auto;
            margin-right: 0.8rem;
            transition: all 0.3s ease;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: space-around;
            width: 30px;
            height: 30px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
            z-index: 1001;
            transition: all 0.3s ease;
        }

        .mobile-menu-toggle span {
            display: block;
            height: 3px;
            width: 100%;
            background: #2c2c2c;
            border-radius: 2px;
            transition: all 0.3s ease;
            transform-origin: center;
        }

        .mobile-menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }

        .mobile-menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* Navigation */
        .nav {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
            margin-left: auto;
            justify-content: flex-end;
        }

        .nav a {
            text-decoration: none;
            color: #2c2c2c;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.02em;
            padding: 0.5rem 0;
        }

        .nav a:hover {
            color: #c9a96e;
        }

        .nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #c9a96e, #daa520);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav a:hover::after {
            width: 100%;
        }

        /* Active menu item styling */
        .nav a.active {
            color: #c9a96e;
            font-weight: 600;
        }

        .nav a.active::after {
            width: 100%;
            background: linear-gradient(90deg, #c9a96e, #daa520);
        }

        .nav a.active:hover {
            color: #c9a96e;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            min-width: 220px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 1rem 0;
            margin-top: 10px;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 8px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dropdown:hover .dropdown-content {
            display: block;
            opacity: 1;
        }

        .dropdown-content a {
            display: block;
            padding: 0.8rem 1.5rem;
            color: #1a1a1a;
            text-decoration: none;
            transition: background 0.3s ease;
            font-size: 0.9rem;
        }

        .dropdown-content a:hover {
            background: #f8f9fa;
            color: #c9a96e;
        }

        .dropdown-content a.active {
            background: #f0f4f8;
            color: #c9a96e;
            font-weight: 600;
        }

        .cta-button {
            background: linear-gradient(135deg, #c9a96e, #daa520);
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 6px 18px rgba(34,34,34,0.08);
            letter-spacing: 0.02em;
            border-radius: 25px;
            transform: translateZ(0) scale(1);
        }

        /* Hover: gentle lift + stronger shadow + gradient shift */
        .cta-button:hover,
        .btn:hover {
            transform: translateY(-6px) scale(1.04);
            box-shadow: 0 18px 40px rgba(34,34,34,0.14);
        }

        /* Slightly stronger gradient on hover for emphasis */
        .cta-button:hover {
            background: linear-gradient(135deg, #dfbf73, #cfa02a);
            color: #fff;
        }

        /* Active / Pressed: quick shrink then rebound */
        .btn:active,
        .cta-button:active {
            transition-duration: var(--btn-press-duration);
            transform: translateY(-2px) scale(0.985);
            box-shadow: 0 8px 20px rgba(34,34,34,0.12);
        }

        /* Small bounce animation for click (subtle) */
        @keyframes btn-rebound {
            0% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-3px) scale(0.985); }
            100% { transform: translateY(0) scale(1); }
        }

        /* Optional programmatic click feedback: apply .rebound to trigger */
        .btn.rebound, .cta-button.rebound {
            animation: btn-rebound 260ms var(--btn-ease);
        }

        /* Reduced motion accessibility */
        @media (prefers-reduced-motion: reduce) {
            .btn, .cta-button {
                transition: none;
                transform: none !important;
                animation: none !important;
            }
        }

        /* Mobile Navigation Overlay */
        .mobile-nav-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            /* Ensure overlay sits above the header */
            z-index: 1200;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mobile-nav-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .mobile-nav {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            height: 100vh;
            background: white;
            /* Ensure mobile nav panel is above header and overlay */
            z-index: 1201;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .mobile-nav.active {
            right: 0;
        }

        .mobile-nav-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 60px;
            flex-shrink: 0;
        }

        .mobile-nav-logo {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2c2c2c;
            font-family: var(--font-display);
            line-height: 1.2;
            max-width: calc(100% - 40px);
            word-wrap: break-word;
        }

        .mobile-nav-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #666;
            cursor: pointer;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
            overflow-y: auto;
        }

        .mobile-nav-menu li {
            border-bottom: 1px solid #f0f0f0;
        }

        .mobile-nav-menu a {
            display: block;
            padding: 15px 20px;
            color: #2c2c2c;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-family: var(--font-japanese);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-nav-menu a:hover,
        .mobile-nav-menu a.active {
            background: #f8f9fa;
            color: #c9a96e;
        }

        .mobile-nav-menu .dropdown-content {
            position: static;
            display: none;
            background: #f8f9fa;
            box-shadow: none;
            padding: 0;
            margin: 0;
            opacity: 1;
            transform: none;
        }

        .mobile-nav-menu .dropdown-content.active {
            display: block;
        }

        .mobile-nav-menu .dropdown-content a {
            padding: 12px 40px;
            font-size: 0.9rem;
            color: #666;
        }

        .mobile-nav-menu .dropdown-content a:hover {
            background: #e9ecef;
            color: #c9a96e;
        }

        /* Main Content */
        .main-content {
            margin-top: 60px;
        }

        /* Japanese Design Elements */
        .japanese-pattern {
            position: relative;
            overflow: hidden;
        }

        .japanese-pattern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(201, 169, 110, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(201, 169, 110, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(201, 169, 110, 0.02) 0%, transparent 50%);
            pointer-events: none;
        }

        .sakura-petal {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(255, 182, 193, 0.6);
            border-radius: 50% 0;
            animation: sakura-fall 8s linear infinite;
            pointer-events: none;
        }

        @keyframes sakura-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .washi-texture {
            background-image: 
                linear-gradient(45deg, rgba(255, 255, 255, 0.1) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 255, 255, 0.1) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(255, 255, 255, 0.1) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(255, 255, 255, 0.1) 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        }

        .zen-garden {
            background: linear-gradient(135deg, #f8f6f0 0%, #f0ede5 100%);
            position: relative;
        }

        .zen-garden::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 30% 30%, rgba(201, 169, 110, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(201, 169, 110, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .calligraphic-text {
            font-family: 'Zen Kaku Gothic New', 'Zen Maru Gothic', 'Noto Sans JP', sans-serif;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            /* Make underline match only the text width */
            display: inline-block;
        }

        .calligraphic-text::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #c9a96e, #daa520);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .calligraphic-text:hover::after {
            transform: scaleX(1);
        }

        /* Japanese Color Palette */
        :root {
            --japanese-red: #c5282f;
            --japanese-gold: #c9a96e;
            --japanese-gold-light: #daa520;
            --japanese-indigo: #4a5568;
            --japanese-cream: #f8f6f0;
            --japanese-sage: #a8b5a0;
            --japanese-charcoal: #2d3748;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 1; /* static */
            transition: none;
            animation: none;
        }

        .hero-slide.active { opacity: 1; }

        /* Background Images */
        .hero-slide:nth-child(1) {
            background-image: url('{{ asset("image/bg (1).jpg") }}');
            animation: none;
        }

        .hero-slide:nth-child(2) {
            background-image: url('{{ asset("image/bg (2).jpg") }}');
            animation: none;
        }

        .hero-slide:nth-child(3) {
            background-image: url('{{ asset("image/bg (3).jpg") }}');
            animation: none;
        }

        .hero-slide:nth-child(4) {
            background-image: url('{{ asset("image/bg (4).jpg") }}');
            animation: none;
        }

        .hero-slide:nth-child(5) {
            background-image: url('{{ asset("image/bg (5).jpg") }}');
            animation: none;
        }

        /* Animations */
        @keyframes kenBurnsZoom {
            0% { transform: scale(1) translate(0, 0); }
            50% { transform: scale(1.1) translate(-2%, -2%); }
            100% { transform: scale(1.2) translate(-4%, -4%); }
        }

        @keyframes panRight {
            0% { transform: translateX(0) scale(1); }
            50% { transform: translateX(-5%) scale(1.05); }
            100% { transform: translateX(-10%) scale(1.1); }
        }

        @keyframes pulseEffect {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.02); }
            50% { transform: scale(1.05); }
            75% { transform: scale(1.02); }
        }

        @keyframes zoomOut {
            0% { transform: scale(1.2) translate(0, 0); }
            50% { transform: scale(1.1) translate(2%, 2%); }
            100% { transform: scale(1) translate(4%, 4%); }
        }

        @keyframes zoomIn {
            0% { transform: scale(1) translate(0, 0); }
            50% { transform: scale(1.05) translate(-1%, -1%); }
            100% { transform: scale(1.1) translate(-2%, -2%); }
        }

        /* Remove all overlay effects */
        .hero::before,
        .hero::after {
            display: none;
        }

        .hero-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            display: flex;
            align-items: center;
        }

        .hero-main-text {
            position: absolute;
            top: 50%;
            left: 8%;
            transform: translateY(-50%);
            z-index: 4;
            max-width: 45%;
            color: white;
        }

        .hero-title {
            font-size: 3.6rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.2;
            opacity: 1;
            transform: none;
            animation: none;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-family: var(--font-title);
        }

        .hero-subtitle {
            font-size: 1.4rem;
            margin-bottom: 0;
            opacity: 1;
            font-weight: 400;
            transform: none;
            animation: none;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-family: var(--font-title);
        }

        .hero-caption {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            text-align: center;
            opacity: 1;
            animation: none;
        }

        .hero-caption-en {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.7);
        }

        .hero-caption-ja {
            font-size: 1.5rem;
            font-weight: 400;
            opacity: 0.9;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.7);
        }

        @keyframes fadeUpSlide {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes typingEffect {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }

        @keyframes glowEffect {
            0%, 100% {
                text-shadow: 0 0 5px rgba(255,255,255,0.5);
            }
            50% {
                text-shadow: 0 0 20px rgba(255,255,255,0.8), 0 0 30px rgba(255,255,255,0.6);
            }
        }

        .hero-buttons {
            position: absolute;
            bottom: 8%;
            left: 8%;
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            opacity: 1;
            transform: none;
            animation: none;
            z-index: 4;
        }

        /* Navigation Controls */
        .hero-nav {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 1rem;
            z-index: 4;
        }

        .hero-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: none;
        }

        .hero-dot.active {
            background: white;
            transform: scale(1.2);
        }

        .hero-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 4;
        }

        .hero-arrow:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .hero-arrow.prev {
            left: 2rem;
        }

        .hero-arrow.next {
            right: 2rem;
        }

        /* Dual-language title styles */
        .dl-title {
            display: inline-flex;
            align-items: flex-end;
            gap: 0.75rem;
        }
        .dl-title .dl-en {
            font-weight: 800;
            letter-spacing: 0.02em;
        }
        .dl-title .dl-ja {
            font-size: 1rem;
            opacity: 0.9;
        }
        .section .dl-title .dl-en {
            font-size: 2.4rem;
        }
        .hero .dl-title .dl-en {
            font-size: 3.8rem;
        }
        .title-underline {
            position: relative;
            height: 4px;
            width: 100%;
            margin: 0.75rem auto 1.75rem;
            background: rgba(255,255,255,0.25);
            overflow: hidden;
        }
        .title-underline.dark {
            background: rgba(0,0,0,0.08);
        }
        .title-underline .bar {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ffb400, #ff7a00);
            animation: underlineExpand 1.2s ease-out forwards;
        }
        @keyframes underlineExpand {
            from { width: 0%; }
            to { width: 100%; }
        }

        .btn {
            padding: 1.2rem 2.5rem;
            border: none;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            letter-spacing: 0.02em;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            box-shadow: 0 8px 30px rgba(255, 255, 255, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.2);
        }

        /* Section */
        .section {
            padding: 6rem 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-subtitle {
            font-size: 0.9rem;
            color: #007bff;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .section-title h2 {
            font-size: 2.2rem;
            color: #1a1a1a;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.2;
        }

        /* Services Section */
        .services-section {
            padding: 6rem 0;
            background: #f8f9fa;
        }

        .services-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-top: 4rem;
        }

        .service-card {
            background: white;
            border-radius: 0;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .service-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        .service-image {
            position: relative;
            height: 300px;
            overflow: hidden;
        }

        .service-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s ease;
        }

        .service-card:hover .service-img {
            transform: scale(1.05);
        }

        .service-content {
            padding: 2.5rem;
        }

        .service-content h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            letter-spacing: 0.02em;
        }

        .service-content p {
            color: #666;
            line-height: 1.7;
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .service-btn {
            display: inline-block;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 123, 255, 0.3);
        }

        .service-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 123, 255, 0.4);
            background: linear-gradient(135deg, #0056b3, #004085);
        }

        /* Cards (Legacy) */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .card {
            background: white;
            padding: 3rem 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.12);
        }

        .card-icon {
            font-size: 3.5rem;
            color: #007bff;
            margin-bottom: 1.5rem;
        }

        .card h3 {
            font-size: 1.6rem;
            margin-bottom: 1rem;
            color: #1a1a1a;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .card p {
            color: #666;
            line-height: 1.7;
            font-size: 1rem;
        }

        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            margin-bottom: 4rem;
        }

        .feature {
            text-align: center;
            padding: 2rem;
        }

        .feature-icon {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 1.5rem;
        }

        .feature h3 {
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: #1a1a1a;
            font-weight: 700;
        }

        .feature p {
            color: #666;
            line-height: 1.7;
        }

        /* Feature Animations & Responsive Tweaks */
        .feature { padding: 2rem 2.2rem; }
        .features { gap: 2.5rem; }
        .feature-icon i { display: inline-block; transition: transform 0.6s ease; }
        .feature.fade-in.visible .icon-trend i { transform: scale(1.08); }
        .icon-quick-run i { animation: quickPulse 2s ease-in-out infinite; }
        .icon-sales i { animation: gentleBounce 2.5s ease-in-out infinite; }

        @keyframes quickPulse {
            0%, 100% { transform: rotate(0deg) scale(1); }
            25% { transform: rotate(3deg) scale(1.04); }
            50% { transform: rotate(0deg) scale(1.08); }
            75% { transform: rotate(-3deg) scale(1.04); }
        }

        @keyframes gentleBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        @media (max-width: 992px) {
            .features { grid-template-columns: repeat(2, 1fr); gap: 2rem; }
        }

        /* Mobile Responsive Design */
        @media (max-width: 1024px) {
            .nav {
                display: none;
            }

            .mobile-menu-toggle {
                display: flex;
            }

            .header-content {
                padding: 0 15px;
            }

            .logo {
                font-size: 1.2rem;
            }

            .logo img {
                height: 30px;
                margin-right: 0.6rem;
            }
        }

        /* New: Large laptop breakpoint 1280px */
        @media (max-width: 1280px) {
            .hero-title { font-size: 4rem; }
            .hero-subtitle { font-size: 1.6rem; }
            .hero-main-text { max-width: 55%; left: 6%; }
            .hero-buttons { left: 6%; gap: 1rem; }
            .services-grid { gap: 2rem; }
            .service-content { padding: 2rem; }
        }

        @media (max-width: 768px) {
            .header {
                height: 100px;
            }

            .header.scrolled {
                height: 100px;
            }

            .main-content {
                margin-top: 60px;
            }

            .container {
                padding: 0 15px;
            }

            .container-wide {
                padding: 0 15px;
            }

            /* Mobile nav responsive adjustments */
            .mobile-nav {
                width: 100%;
                max-width: 300px;
            }

            .mobile-nav-header {
                padding: 15px 20px;
                min-height: 50px;
            }

            .mobile-nav-logo {
                font-size: 1rem;
                max-width: calc(100% - 35px);
            }

            .mobile-nav-close {
                width: 25px;
                height: 25px;
                font-size: 1.3rem;
            }

            .hero {
                height: 70vh;
                min-height: 500px;
            }

            .hero-title {
                font-size: 2.8rem;
                line-height: 1.2;
            }

            .hero-subtitle {
                font-size: 1.4rem;
                margin-top: 0.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
                gap: 1rem;
                bottom: 6%;
            }

            .hero-buttons .btn {
                width: 100%;
                max-width: 280px;
                text-align: center;
                padding: 1rem 2rem;
                font-size: 1rem;
            }

            .section {
                padding: 3rem 0;
            }

            .section-title h2 {
                font-size: 2rem;
                line-height: 1.3;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .service-content {
                padding: 1.5rem;
            }

            .service-content h3 {
                font-size: 1.4rem;
            }

            .service-image {
                height: 200px;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .card {
                padding: 1.5rem 1rem;
            }

            .features { 
                grid-template-columns: 1fr; 
                gap: 1.5rem; 
            }

            .feature {
                padding: 1.5rem 1rem;
            }

            .feature-icon {
                font-size: 2.5rem;
            }

            .feature h3 {
                font-size: 1.2rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }

            .footer-section {
                margin-bottom: 1rem;
            }
        }

        /* New: Small mobile breakpoint 420px */
        @media (max-width: 420px) {
            .hero-title { font-size: 2rem; }
            .hero-subtitle { font-size: 1.1rem; }
            .btn { padding: 0.8rem 1rem; font-size: 0.95rem; }
            .hero-main-text { max-width: 80%; left: 6%; }
            .hero-buttons { left: 6%; }

            /* Extra small mobile nav adjustments */
            .mobile-nav {
                width: 100%;
                max-width: 280px;
            }

            .mobile-nav-header {
                padding: 12px 15px;
                min-height: 45px;
            }

            .mobile-nav-logo {
                font-size: 0.9rem;
                max-width: calc(100% - 30px);
            }

            .mobile-nav-close {
                width: 22px;
                height: 22px;
                font-size: 1.2rem;
            }

            .mobile-nav-menu a {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .section-title h2 {
                font-size: 1.8rem;
            }

            .service-content h3 {
                font-size: 1.3rem;
            }

            .card h3 {
                font-size: 1.3rem;
            }

            .feature h3 {
                font-size: 1.1rem;
            }

            .btn {
                padding: 0.8rem 1.2rem;
                font-size: 0.9rem;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 1rem;
                font-size: 0.95rem;
            }
        }

        /* Landscape Mobile */
        @media (max-width: 768px) and (orientation: landscape) {
            .hero {
                height: 100vh;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.3rem;
            }
        }

        /* Footer */
        .footer {
            background: #1a1a1a;
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
            padding: 0 20px;
        }

        .footer-section h3 {
            margin-bottom: 1.5rem;
            color: #007bff;
            font-weight: 700;
            font-size: 1.2rem;
            font-family: var(--font-display);
        }

        .footer-section p, .footer-section a {
            color: #b0b0b0;
            text-decoration: none;
            line-height: 1.8;
            font-size: 0.95rem;
            font-family: var(--font-japanese);
        }

        .footer-section a:hover {
            color: #007bff;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #333;
            color: #888;
            font-size: 0.9rem;
        }

        /* New: Footer brand row alignment */
        .footer-brand-row { display: flex; align-items: center; gap: 0.75rem; }
        .footer-brand-row img { height: 40px; width: auto; margin: 0; }
        .footer-brand-row h3 { margin: 0; color: #fff; font-size: 1.1rem; letter-spacing: 0.02em; }

        @media (max-width: 768px) {
            .footer-brand-row { justify-content: center; }
        }

        /* Form */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: #1a1a1a;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1.2rem;
            border: 2px solid #e0e0e0;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .form-group textarea {
            height: 140px;
            resize: vertical;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin-top: 0.3rem;
        }

        /* Alert */
        .alert {
            padding: 1.2rem;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Selection */
        ::selection {
            background: rgba(0, 123, 255, 0.2);
            color: #1a1a1a;
        }
    </style>
    <!-- Phone input (200+ countries) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.min.css">
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="header-content">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('image/logo.png') }}" alt="SAVRUST Logo">
                SAVRUST
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="nav-desktop">
                <ul class="nav">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">ホーム</a></li>
                    <li class="dropdown">
                        <a href="{{ route('services') }}" class="dropdown-toggle {{ request()->routeIs('services*') ? 'active' : '' }}">事業内容</a>
                        <div class="dropdown-content">
                            <a href="{{ route('services.callcenter') }}" class="{{ request()->routeIs('services.callcenter') ? 'active' : '' }}">コールセンター事業</a>
                            <a href="{{ route('services.sns') }}" class="{{ request()->routeIs('services.sns') ? 'active' : '' }}">SNS運用代行</a>
                        </div>
                    </li>
                    <li><a href="{{ route('company') }}" class="{{ request()->routeIs('company') ? 'active' : '' }}">会社概要</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">お問い合わせ</a></li>
                </ul>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <!-- Mobile Navigation Overlay -->
        <div class="mobile-nav-overlay" id="mobile-nav-overlay"></div>

        <!-- Mobile Navigation -->
        <nav class="mobile-nav" id="mobile-nav">
            <div class="mobile-nav-header">
                <div class="mobile-nav-logo">SAVRUST</div>
                <button class="mobile-nav-close" id="mobile-nav-close">&times;</button>
            </div>
            <ul class="mobile-nav-menu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">ホーム</a></li>
                <li class="dropdown">
                    <a href="{{ route('services') }}" class="dropdown-toggle {{ request()->routeIs('services*') ? 'active' : '' }}">事業内容</a>
                    <div class="dropdown-content {{ request()->routeIs('services*') ? 'active' : '' }}">
                        <a href="{{ route('services.callcenter') }}" class="{{ request()->routeIs('services.callcenter') ? 'active' : '' }}">コールセンター事業</a>
                        <a href="{{ route('services.sns') }}" class="{{ request()->routeIs('services.sns') ? 'active' : '' }}">SNS運用代行</a>
                    </div>
                </li>
                <li><a href="{{ route('company') }}" class="{{ request()->routeIs('company') ? 'active' : '' }}">会社概要</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">お問い合わせ</a></li>
            </ul>
        </nav>
    </header>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator" id="scroll-indicator"></div>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
<footer class="footer" style="font-family: 'Noto Sans JP', 'Yu Gothic', 'Hiragino Kaku Gothic ProN', Meiryo, sans-serif;">
    <div class="footer-content">
        <!-- ブランド・理念 -->
        <div class="footer-section">
            <div class="footer-brand-row">
                <img src="{{ asset('image/footerlogo.png') }}" alt="SAVRUST Logo">
                <h3>SAVRUST</h3>
            </div>
            <p> <br>
                SAVAGE × TRUST = SAVRUST<br>
                私たちは「攻め」と「信頼」という二つの理念を軸に、常にお客様第一のサービスを提供しています。
「攻め」とは、現状に満足することなく挑戦し続ける姿勢を意味し、新しい価値を創造するための積極的な取り組みを指します。一方、「信頼」とは、誠実で透明性のある対応と確かな成果によって築かれる、お客様との揺るぎない関係です。
            </p>
        </div>

        <!-- 会社情報 -->
        <div class="footer-section">
            <h3>会社情報</h3>
            <p>
                株式会社SAVRUST<br>
                本社：〒062-0908 北海道札幌市豊平区豊平8条9丁目1-8<br>
                オッジオ学園前201<br>
                設立：2025年9月10日<br>
                代表取締役：綿谷 翼<br>
                TEL：090-1930-2435<br>
                MAIL：<a href="mailto:savrust1026@gmail.com">savrust1026@gmail.com</a>
            </p>
        </div>

        <!-- ナビゲーション -->
        <div class="footer-section">
            <h3>ナビゲーション</h3>
            <p> 
                <a href="{{ route('home') }}">ホーム</a><br>
                <a href="{{ route('services') }}">事業内容</a><br>
                <a href="{{ route('services.callcenter') }}">コールセンター事業</a><br>
                <a href="{{ route('services.sns') }}">SNS運用代行</a><br>
                <a href="{{ route('company') }}">会社概要</a><br>
                <a href="{{ route('contact') }}">お問い合わせ</a>
            </p>
        </div>
    </div>

    <!-- コピーライト -->
    <div class="footer-bottom">
        <p>&copy; 2025 株式会社SAVRUST. All rights reserved.</p>
    </div>
</footer>


    <!-- Top Button -->
    <button id="topButton" class="top-button" onclick="scrollToTop()" title="トップに戻る">
        <i class="fas fa-chevron-up"></i>
    </button>

    <style>
        .top-button {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 56px;
            height: 56px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, #5b7cfa, #6f4ae2);
            box-shadow: 0 12px 30px rgba(95, 99, 242, 0.35), inset 0 1px 0 rgba(255,255,255,0.25);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, opacity 0.25s ease;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) scale(0.96);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            overflow: hidden;
            backdrop-filter: blur(8px);
        }
 
         .top-button.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }
 
         .top-button:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 16px 36px rgba(95, 99, 242, 0.45), inset 0 1px 0 rgba(255,255,255,0.3);
        }
 
         .top-button:active {
            transform: translateY(-1px) scale(0.98);
            box-shadow: 0 8px 18px rgba(95, 99, 242, 0.35), inset 0 0 6px rgba(0,0,0,0.08);
        }
 
         /* Soft breathing glow */
         .top-button::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(95, 99, 242, 0.35);
            animation: topBtnGlow 2.6s ease-in-out infinite;
            pointer-events: none;
        }
 
         @keyframes topBtnGlow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(95, 99, 242, 0.0); }
            50% { box-shadow: 0 0 22px 6px rgba(95, 99, 242, 0.25); }
        }
 
         /* Ripple effect */
         .top-button .ripple {
            position: absolute;
            border-radius: 50%;
            transform: scale(0);
            background: rgba(255,255,255,0.45);
            animation: ripple 600ms ease-out;
            pointer-events: none;
        }
 
         @keyframes ripple {
            to { transform: scale(2.6); opacity: 0; }
        }
 
         @media (max-width: 768px) {
            .top-button {
                bottom: 18px;
                right: 18px;
                width: 52px;
                height: 52px;
                font-size: 16px;
            }
        }
    </style>

    <script>
        // Header scroll effect and scroll indicator
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            const topButton = document.getElementById('topButton');
            const scrollIndicator = document.getElementById('scroll-indicator');
            
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
                topButton.classList.add('show');
            } else {
                header.classList.remove('scrolled');
                topButton.classList.remove('show');
            }
            
            // Update scroll indicator
            if (scrollIndicator) {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrollPercent = (scrollTop / scrollHeight) * 100;
                scrollIndicator.style.setProperty('--scroll-percent', scrollPercent + '%');
            }
        });

        // Top button scroll function
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Add ripple on top button click
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('topButton');
            if (!btn) return;
            btn.addEventListener('click', function(e) {
                const rect = btn.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                btn.appendChild(ripple);
                setTimeout(()=> ripple.remove(), 650);
            });
        });

        // Mobile Navigation
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileNav = document.getElementById('mobile-nav');
            const mobileNavOverlay = document.getElementById('mobile-nav-overlay');
            const mobileNavClose = document.getElementById('mobile-nav-close');
            const mobileDropdownToggles = document.querySelectorAll('.mobile-nav-menu .dropdown-toggle');

            // Toggle mobile menu
            function toggleMobileMenu() {
                mobileMenuToggle.classList.toggle('active');
                mobileNav.classList.toggle('active');
                mobileNavOverlay.classList.toggle('active');
                document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
            }

            // Close mobile menu
            function closeMobileMenu() {
                mobileMenuToggle.classList.remove('active');
                mobileNav.classList.remove('active');
                mobileNavOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            // Event listeners
            mobileMenuToggle.addEventListener('click', toggleMobileMenu);
            mobileNavClose.addEventListener('click', closeMobileMenu);
            mobileNavOverlay.addEventListener('click', closeMobileMenu);

            // Mobile dropdown functionality
            mobileDropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const dropdown = this.nextElementSibling;
                    dropdown.classList.toggle('active');
                });
            });

            // Close mobile menu when clicking on a link
            const mobileNavLinks = document.querySelectorAll('.mobile-nav-menu a:not(.dropdown-toggle)');
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });

            // Close mobile menu on window resize if desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) {
                    closeMobileMenu();
                }
            });
        });

        // Fade in animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            fadeElements.forEach(el => observer.observe(el));

            // Add Japanese design elements
            addJapaneseElements();
        });

        // Japanese Design Elements
        function addJapaneseElements() {
            // Add sakura petals to hero sections
            const heroSections = document.querySelectorAll('.hero');
            heroSections.forEach(hero => {
                if (!hero.querySelector('.sakura-petal')) {
                    for (let i = 0; i < 5; i++) {
                        const petal = document.createElement('div');
                        petal.className = 'sakura-petal';
                        petal.style.left = Math.random() * 100 + '%';
                        petal.style.animationDelay = Math.random() * 8 + 's';
                        petal.style.animationDuration = (Math.random() * 4 + 6) + 's';
                        hero.appendChild(petal);
                    }
                }
            });

            // Add Japanese pattern to sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                if (!section.classList.contains('japanese-pattern')) {
                    section.classList.add('japanese-pattern');
                }
            });

            // Add calligraphic text effect to headings
            const headings = document.querySelectorAll('h1, h2, h3');
            headings.forEach(heading => {
                if (!heading.classList.contains('calligraphic-text')) {
                    heading.classList.add('calligraphic-text');
                }
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
    <!-- Phone input library -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js"></script>
    @stack('scripts')
</body>
</html>