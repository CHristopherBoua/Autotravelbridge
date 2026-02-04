<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AutoTravel Bridge - Plateforme middleware pour agences de voyages</title>
    <meta name="description" content="Solution complète pour agences de voyages : réservations automatisées, paiements multi-passerelles et intégration GDS">
    
    <!-- Favicon -->
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    
    <!-- CDN Tailwind pour utilitaires rapides -->
   <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKB4Imkb9h6Y5FQ2v5k0K4b1p5l5vlaQt1zGQXd1LSeXfhBF3/f6/Dr7fP5AnbcW2kwiVdc+Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CDN Alpine.js pour interactions simples -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- CDN Font Awesome pour icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKB4Imkb9h6Y5FQ2v5k0K4b1p5l5vlaQt1zGQXd1LSeXfhBF3/f6/Dr7fP5AnbcW2kwiVdc+Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
   
    <!-- Styles -->
    <style>
        /* Reset */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Figtree, sans-serif;
            background: #f9fafb;
            color: #222;
            line-height: 1.6;
            overflow-x: hidden;
        }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }
        button { cursor: pointer; }

        /* Global Styles */
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 0 1.5rem; 
        }
        .section { 
            padding: 5rem 0; 
            position: relative;
        }
        .section-title { 
            font-size: 2.5rem; 
            font-weight: 700; 
            text-align: center; 
            margin-bottom: 2rem; 
            color: #FF2D20; 
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #FF2D20;
            margin: 1rem auto 0;
            border-radius: 2px;
        }
        .btn { 
            display: inline-block; 
            background: #FF2D20; 
            color: #fff; 
            padding: 0.9rem 2rem; 
            border-radius: 0.5rem; 
            transition: all 0.3s ease; 
            font-weight: 600;
            border: 2px solid transparent;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn:hover { 
            background: #d7261a; 
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .btn-outline {
            background: transparent;
            border-color: #FF2D20;
            color: #FF2D20;
        }
        .btn-outline:hover {
            background: #FF2D20;
            color: white;
        }

        /* Header and Navigation */
        header { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
            transition: all 0.3s ease;
        }
        header.scrolled {
            padding: 0.5rem 0;
        }
        nav { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 1.5rem 0; 
            transition: all 0.3s ease;
        }
        nav.scrolled {
            padding: 0.5rem 0;
        }
        nav .logo { 
            font-size: 1.75rem; 
            font-weight: 700; 
            color: #FF2D20; 
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        nav .logo-icon {
            font-size: 2rem;
        }
        nav ul { 
            display: flex; 
            gap: 2rem; 
        }
        nav ul li a { 
            font-size: 1.05rem; 
            color: #222; 
            transition: color 0.3s; 
            font-weight: 500;
            position: relative;
        }
        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #FF2D20;
            transition: width 0.3s ease;
        }
        nav ul li a:hover::after {
            width: 100%;
        }
        nav ul li a:hover { 
            color: #FF2D20; 
        }
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #222;
        }

        /* Hero Section */
        .hero { 
            background: linear-gradient(135deg, #FF2D20, #d7261a); 
            color: #fff; 
            text-align: center; 
            padding: 6rem 1rem; 
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3QgZmlsbD0idXJsKCNwYXR0ZXJuKSIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIvPjwvc3ZnPg==');
            opacity: 0.3;
        }
        .hero h1 { 
            font-size: 3.5rem; 
            margin-bottom: 1.5rem; 
            line-height: 1.2;
            position: relative;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .hero p { 
            font-size: 1.3rem; 
            margin-bottom: 2rem; 
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }
        .hero .cta { 
            margin-top: 2rem; 
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .hero .btn {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Modern Hero Carousel */
        .hero-carousel {
            position: relative;
            width: 100vw;
            height: 100vh;
            min-height: 700px;
            max-height: 900px;
            overflow: hidden;
            margin-left: calc(-50vw + 50%);
            margin-right: calc(-50vw + 50%);
        }
        
        .hero-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hero-slide.active {
            opacity: 1;
        }
        
        .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.3) 50%, rgba(255, 45, 32, 0.3) 100%);
            z-index: 1;
        }
        
        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.1);
            animation: kenBurns 20s ease-out infinite alternate;
        }
        
        @keyframes kenBurns {
            0% { transform: scale(1.1) translate(0, 0); }
            100% { transform: scale(1.2) translate(-20px, -20px); }
        }
        
        .hero-slide.active img {
            animation: kenBurns 20s ease-out infinite alternate;
        }
        
        .hero-content {
            position: absolute;
            top: 50%;
            left: 10%;
            transform: translateY(-50%);
            z-index: 2;
            max-width: 700px;
            color: white;
            opacity: 0;
            animation: slideInLeft 1s ease-out 0.5s forwards;
        }
        
        .hero-slide.active .hero-content {
            animation: slideInLeft 1s ease-out 0.5s forwards;
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-100px) translateY(-50%);
            }
            to {
                opacity: 1;
                transform: translateX(0) translateY(-50%);
            }
        }
        
        .hero-badge {
            display: inline-block;
            background: rgba(255, 45, 32, 0.95);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(255, 45, 32, 0.4);
            animation: pulse 2s ease-in-out infinite;
        }
        
        .hero-title {
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            background: linear-gradient(to right, #ffffff 0%, #f0f0f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-description {
            font-size: 1.4rem;
            line-height: 1.7;
            margin-bottom: 2.5rem;
            color: rgba(255, 255, 255, 0.95);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            font-weight: 300;
        }
        
        .hero-cta {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .hero-btn {
            padding: 1.2rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
        }
        
        .hero-btn-primary {
            background: #FF2D20;
            color: white;
            box-shadow: 0 8px 30px rgba(255, 45, 32, 0.4);
        }
        
        .hero-btn-primary:hover {
            background: #d7261a;
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(255, 45, 32, 0.6);
        }
        
        .hero-btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-color: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
        }
        
        .hero-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: white;
            transform: translateY(-3px);
        }
        
        .hero-stats {
            display: flex;
            gap: 3rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hero-stat {
            text-align: left;
        }
        
        .hero-stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #FF2D20;
            display: block;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .hero-stat-label {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 0.3rem;
        }
        
        /* Navigation Buttons */
        .hero-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            background: rgba(255, 45, 32, 0.9);
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.8);
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex !important;
            visibility: visible !important;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 2.5rem;
            font-weight: 700;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            opacity: 1;
            outline: none;
            line-height: 1;
        }
        
        .hero-nav:hover {
            background: rgba(255, 45, 32, 1);
            border-color: white;
            transform: translateY(-50%) scale(1.2);
            box-shadow: 0 12px 40px rgba(255, 45, 32, 0.8);
        }
        
        .hero-nav:active {
            transform: translateY(-50%) scale(1.1);
        }
        
        .hero-nav span {
            pointer-events: none;
            display: block;
            line-height: 1;
            font-style: normal;
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        
        .hero-nav i,
        .hero-nav .fas,
        .hero-nav .fa {
            font-size: 2rem;
            color: white !important;
            display: inline-block;
            pointer-events: none;
        }
        
        .hero-nav.prev {
            left: 2.5%;
        }
        
        .hero-nav.next {
            right: 2.5%;
        }
        
        /* Indicators */
        .hero-indicators {
            position: absolute;
            bottom: 60px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 20px;
            z-index: 100;
            background: rgba(0, 0, 0, 0.6);
            padding: 15px 30px;
            border-radius: 50px;
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
        }
        
        .hero-indicator {
            width: 60px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .hero-indicator::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, #FF2D20, #ff6b5a);
            transition: width 0.3s ease;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(255, 45, 32, 0.6);
        }
        
        .hero-indicator.active {
            background: rgba(255, 255, 255, 0.5);
        }
        
        .hero-indicator.active::before {
            width: 100%;
            animation: indicatorProgress 8s linear;
        }
        
        @keyframes indicatorProgress {
            from { width: 0; }
            to { width: 100%; }
        }
        
        .hero-indicator:hover {
            background: rgba(255, 255, 255, 0.6);
            transform: scaleY(1.3);
            box-shadow: 0 0 15px rgba(255, 45, 32, 0.4);
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.5rem;
            }
            .hero-content {
                left: 5%;
                max-width: 600px;
            }
        }
        
        @media (max-width: 768px) {
            .hero-carousel {
                min-height: 600px;
                max-height: 700px;
            }
            
            .hero-content {
                left: 50%;
                transform: translate(-50%, -50%);
                text-align: center;
                max-width: 90%;
            }
            
            .hero-slide.active .hero-content {
                animation: fadeIn 1s ease-out 0.5s forwards;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-description {
                font-size: 1.1rem;
            }
            
            .hero-cta {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-btn {
                width: 100%;
                justify-content: center;
            }
            
            .hero-stats {
                flex-wrap: wrap;
                gap: 1.5rem;
                justify-content: center;
            }
            
            .hero-stat {
                text-align: center;
            }
            
            .hero-nav {
                width: 65px;
                height: 65px;
                font-size: 2rem;
                opacity: 1;
            }
            
            .hero-nav span {
                font-size: 2rem;
            }
            
            .hero-nav.prev {
                left: 15px;
            }
            
            .hero-nav.next {
                right: 15px;
            }
            
            .hero-indicators {
                bottom: 30px;
                padding: 10px 20px;
                gap: 15px;
            }
            
            .hero-indicator {
                width: 40px;
                height: 4px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-description {
                font-size: 1rem;
            }
            
            .hero-btn {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
            
            .hero-stat-number {
                font-size: 2rem;
            }
            
            .hero-nav {
                width: 60px;
                height: 60px;
                font-size: 1.8rem;
            }
            
            .hero-nav span {
                font-size: 1.8rem;
            }
            
            .hero-nav.prev {
                left: 10px;
            }
            
            .hero-nav.next {
                right: 10px;
            }
            
            .hero-indicators {
                bottom: 20px;
                padding: 8px 16px;
                gap: 10px;
            }
            
            .hero-indicator {
                width: 30px;
                height: 3px;
            }
        }

        /* Features Section */
        .features { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 2.5rem; 
            margin-top: 3rem;
        }
        .feature { 
            background: #fff; 
            border-radius: 0.75rem; 
            padding: 2rem 1.5rem; 
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); 
            text-align: center; 
            transition: all 0.4s ease; 
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        .feature::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #FF2D20;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        .feature:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }
        .feature:hover::before {
            transform: scaleX(1);
        }
        .feature-icon { 
            font-size: 2.5rem; 
            color: #FF2D20; 
            margin-bottom: 1.5rem; 
            display: inline-block;
            transition: transform 0.3s ease;
        }
        .feature:hover .feature-icon {
            transform: scale(1.1);
        }
        .feature-title { 
            font-size: 1.3rem; 
            font-weight: 700; 
            margin-bottom: 1rem; 
            color: #222;
        }
        .feature-description { 
            color: #555; 
            font-size: 1rem;
        }

        /* Video Section */
        .video-section { 
            text-align: center; 
            position: relative;
        }
        .video-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .video-container::before {
            content: '';
            display: block;
            padding-top: 56.25%;
        }
        .video-section iframe { 
            position: absolute;
            top: 0;
            left: 0;
            width: 100%; 
            height: 100%; 
            border: none;
        }
        .play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: rgba(255, 45, 32, 0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1;
        }
        .play-btn:hover {
            background: rgba(255, 45, 32, 1);
            transform: translate(-50%, -50%) scale(1.1);
        }
        .play-btn::after {
            content: '';
            display: block;
            width: 0;
            height: 0;
            border-top: 15px solid transparent;
            border-bottom: 15px solid transparent;
            border-left: 25px solid white;
            margin-left: 5px;
        }

        /* Documentation Section */
        .documentation { 
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb); 
            padding: 3rem 2rem; 
            border-radius: 1rem; 
            text-align: center;
            box-shadow: inset 0 4px 12px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        .documentation::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="%23FF2D20" opacity="0.1" d="M30,10 Q50,0 70,10 L90,30 Q100,50 90,70 L70,90 Q50,100 30,90 L10,70 Q0,50 10,30 Z"/></svg>') no-repeat;
            background-size: contain;
        }
        .documentation::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 150px;
            height: 150px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="%23FF2D20" opacity="0.1"/></svg>') no-repeat;
            background-size: contain;
        }
        .documentation h2 {
            position: relative;
            z-index: 1;
        }
        .documentation p {
            max-width: 700px;
            margin: 0 auto 2rem;
            position: relative;
            z-index: 1;
        }
        .doc-cards {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }
        .doc-card {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            width: 220px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        .doc-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        .doc-card h3 {
            color: #FF2D20;
            margin-bottom: 0.5rem;
        }
        .doc-card p {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 1rem;
        }

        /* Testimonials */
        .testimonials {
            background: #f8f9fa;
            padding: 4rem 0;
        }
        .testimonial-slider {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }
        .testimonial {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            margin: 0 1rem;
            opacity: 0;
            transition: opacity 0.5s ease;
            position: absolute;
            width: 100%;
        }
        .testimonial.active {
            opacity: 1;
            position: relative;
        }
        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            color: #444;
        }
        .testimonial-author {
            font-weight: 600;
            color: #FF2D20;
        }
        .testimonial-role {
            font-size: 0.9rem;
            color: #666;
        }
        .testimonial-nav {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }
        .testimonial-nav button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: none;
            background: #ddd;
            transition: all 0.3s ease;
        }
        .testimonial-nav button.active {
            background: #FF2D20;
            transform: scale(1.2);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #2d3748, #1a202c);
            color: white;
            text-align: center;
            padding: 4rem 1rem;
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3QgZmlsbD0idXJsKCNwYXR0ZXJuKSIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIvPjwvc3ZnPg==');
            opacity: 0.2;
        }
        .cta-section h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            position: relative;
        }
        .cta-section p {
            max-width: 600px;
            margin: 0 auto 2rem;
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            position: relative;
        }

        /* Footer */
        footer { 
            background: #1a1a1a; 
            color: #fff; 
            padding: 4rem 0 2rem; 
        }
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .footer-column h3 {
            color: #FF2D20;
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        .footer-column ul li a {
            color: #bbb;
            transition: color 0.3s ease;
        }
        .footer-column ul li a:hover {
            color: #FF2D20;
        }
        .footer-bottom { 
            text-align: center; 
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .footer-bottom p { 
            font-size: 0.9rem; 
            color: #999;
        }
        .footer-bottom a { 
            color: #FF2D20; 
            font-weight: 600; 
        }
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        .social-links a:hover {
            background: #FF2D20;
            transform: translateY(-3px);
        }

        /* Animations */
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(20px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .fade-in { 
            animation: fadeIn 1s ease-in-out forwards; 
        }
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .delay-4 { animation-delay: 0.8s; }

        /* Responsive Design */
        @media (max-width: 992px) {
            .section {
                padding: 4rem 0;
            }
            .hero h1 {
                font-size: 2.8rem;
            }
            .features {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            nav ul {
                display: none;
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background: white;
                flex-direction: column;
                align-items: center;
                padding: 1rem 0;
                box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
                z-index: 999;
            }
            nav ul.show {
                display: flex;
            }
            .mobile-menu-btn {
                display: block;
            }
            .hero h1 {
                font-size: 2.4rem;
            }
            .hero p {
                font-size: 1.1rem;
            }
            .carousel {
                height: 400px;
            }
            .carousel-caption {
                left: 20px;
                bottom: 60px;
                max-width: 80%;
            }
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 576px) {
            .section {
                padding: 3rem 0;
            }
            .section-title {
                font-size: 2rem;
            }
            .hero {
                padding: 4rem 1rem;
            }
            .hero h1 {
                font-size: 2rem;
            }
            .feature {
                padding: 1.5rem 1rem;
            }
            .carousel {
                height: 300px;
            }
            .carousel-caption {
                display: none;
            }
        }

        /* Trusted by the world’s most innovative teams */
        .trusted-by {
            background-color: #f9fafb;
            padding: 4rem 0;
        }
        .trusted-by h2 {
            text-align: center;
        }
        .trusted-by img {
            max-height: 48px;
            width: auto;
        }
        .trusted-by .flex {
            justify-content: center;
        }
        .items-center {
            justify-content: center;
        }

        /* Pricing */
        .pricing {
            background-color: #f9fafb;
            padding: 4rem 0;
        }
        .pricing h2 {
            text-align: center;
        }
        .pricing-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        .pricing-card {
            background: white;
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        .pricing-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #FF2D20, #d7261a);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
            border-color: #FF2D20;
        }
        .pricing-card:hover::before {
            transform: scaleX(1);
        }
        .pricing-card.featured {
            border-color: #FF2D20;
            transform: scale(1.05);
        }
        .pricing-card.featured::before {
            transform: scaleX(1);
        }
        .pricing-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #FF2D20;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .pricing-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #222;
        }
        .pricing-price {
            font-size: 3rem;
            font-weight: 700;
            color: #FF2D20;
            margin-bottom: 1rem;
        }
        .pricing-price span {
            font-size: 1.2rem;
            color: #666;
            font-weight: 400;
        }
        .pricing-features {
            list-style: none;
            margin: 2rem 0;
        }
        .pricing-features li {
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .pricing-features li i {
            color: #10b981;
        }

        /* How it works */
        .how-it-works {
            padding: 5rem 0;
            background: linear-gradient(135deg, #f9fafb, #ffffff);
        }
        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
            position: relative;
        }
        .step {
            text-align: center;
            position: relative;
            padding: 2rem 1.5rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .step:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #FF2D20, #d7261a);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 1.5rem;
            box-shadow: 0 4px 12px rgba(255, 45, 32, 0.3);
        }
        .step-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #222;
        }
        .step-description {
            color: #666;
            line-height: 1.6;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #2d3748, #1a202c);
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3QgZmlsbD0idXJsKCNwYXR0ZXJuKSIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIvPjwvc3ZnPg==');
            opacity: 0.3;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
            position: relative;
        }
        .stat-item {
            text-align: center;
            padding: 1.5rem;
        }
        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            color: #FF2D20;
            margin-bottom: 0.5rem;
            display: block;
        }
        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
        }

        /* FAQ Section */
        .faq-section {
            background: white;
            padding: 5rem 0;
        }
        .faq-container {
            max-width: 800px;
            margin: 3rem auto 0;
        }
        .faq-item {
            background: #f9fafb;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .faq-item:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }
        .faq-question {
            padding: 1.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #222;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        .faq-question:hover {
            color: #FF2D20;
        }
        .faq-question i {
            transition: transform 0.3s ease;
        }
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            padding: 0 1.5rem;
            color: #666;
            line-height: 1.8;
        }
        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 0 1.5rem 1.5rem;
        }

        /* Smooth animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        /* Improved hover effects */
        .btn {
            position: relative;
            overflow: hidden;
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        /* Ils nous font confiance */
        .testimonials {
            background-color: #f9fafb;
            padding: 4rem 0;
        }
        .testimonials h2 {
            text-align: center;
        }
        .testimonials .flex {
            justify-content: center;
        }

        /* Parallax effect hint */
        .parallax-section {
            position: relative;
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        /* Loading animation */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        /* Progress bar for scroll */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF2D20, #d7261a);
            z-index: 10000;
            width: 0%;
            transition: width 0.1s ease;
        }

        /* Enhanced feature hover */
        .feature:hover .feature-icon {
            animation: float 1s ease-in-out infinite;
        }

        /* Pricing badge animation */
        @keyframes badge-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .pricing-badge {
            animation: badge-pulse 2s ease-in-out infinite;
        }

        /* Testimonial stars */
        .testimonial-stars {
            color: #FFD700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
            .stat-number {
                font-size: 2.5rem;
            }
            .pricing-card.featured {
                transform: scale(1);
            }
            .steps-container {
                grid-template-columns: 1fr;
            }
            .pricing-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }
            .section-title {
                font-size: 1.8rem;
            }
            .step-title {
                font-size: 1.2rem;
            }
            .pricing-title {
                font-size: 1.5rem;
            }
            .pricing-price {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Scroll Progress Bar -->
    <div id="scroll-progress"></div>
    
    <!-- Header -->
    <header id="header">
        <div class="container">
            <nav>
                <a href="#" class="logo">
                    {{-- <span class="logo-icon"><img src="https://www.autotravel.com/wp-content/uploads/2023/03/logo-autotravel-bridge-1.png" alt="AutoTravel Bridge" style="width: 100px; height: 100px;"></span> --}}
                    <span>AutoTravel Bridge</span>
                </a>
                <ul id="nav-menu">
                    <li><a href="#features">Fonctionnalités</a></li>
                    <li><a href="#how-it-works">Comment ça marche</a></li>
                    <li><a href="#pricing">Tarifs</a></li>
                    <li><a href="#testimonials">Témoignages</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <a href="" class="btn btn-outline">la plateforme</a>
                    {{-- <a href="" class="btn">Inscription</a> --}}
                </div>
                <button class="mobile-menu-btn" id="mobile-menu-btn">☰</button>
            </nav>
        </div>
    </header>

    <!-- Modern Hero Carousel -->
    <div class="hero-carousel">
        <!-- Slide 1 - Plateforme -->
        <div class="hero-slide active" data-slide="0">
            <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=2400&q=80" alt="Aviation moderne">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-rocket"></i> Solution Middleware N°1
                </div>
                <h1 class="hero-title">
                    Transformez votre agence de voyages
                </h1>
                <p class="hero-description">
                    Une plateforme tout-en-un qui connecte vos systèmes GDS, automatise vos réservations et sécurise vos paiements. Gagnez du temps et boostez votre chiffre d'affaires.
                </p>
                <div class="hero-cta">
                    <a href="#contact" class="hero-btn hero-btn-primary">
                        <i class="fas fa-play-circle"></i>
                        Démarrer gratuitement
                    </a>
                    <a href="#video" class="hero-btn hero-btn-secondary">
                        <i class="fas fa-video"></i>
                        Voir la démo
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="hero-stat-number">500+</span>
                        <span class="hero-stat-label">Agences clientes</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-number">1.2M</span>
                        <span class="hero-stat-label">Réservations/an</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-number">99.9%</span>
                        <span class="hero-stat-label">Disponibilité</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 - Paiements -->
        <div class="hero-slide" data-slide="1">
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2400&q=80" alt="Paiements sécurisés">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-shield-alt"></i> Paiements Sécurisés
                </div>
                <h1 class="hero-title">
                    Multi-passerelles en un clic
                </h1>
                <p class="hero-description">
                    Intégrez Stripe, PayPal, Mollie et 20+ autres passerelles. Gérez toutes vos transactions depuis une seule interface. Conformité PCI DSS garantie.
                </p>
                <div class="hero-cta">
                    <a href="#pricing" class="hero-btn hero-btn-primary">
                        <i class="fas fa-credit-card"></i>
                        Voir les tarifs
                    </a>
                    <a href="#features" class="hero-btn hero-btn-secondary">
                        <i class="fas fa-info-circle"></i>
                        En savoir plus
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="hero-stat-number">20+</span>
                        <span class="hero-stat-label">Passerelles</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-number">0%</span>
                        <span class="hero-stat-label">Commission</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-number">24/7</span>
                        <span class="hero-stat-label">Support</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 - GDS Integration -->
        <div class="hero-slide" data-slide="2">
            <img src="https://images.unsplash.com/photo-1488085061387-422e29b40080?ixlib=rb-4.0.3&auto=format&fit=crop&w=2400&q=80" alt="Intégration GDS">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-globe"></i> Intégration GDS Complète
                </div>
                <h1 class="hero-title">
                    Connectez-vous aux GDS mondiaux
                </h1>
                <p class="hero-description">
                    Accédez à Amadeus, Sabre et Travelport en temps réel. Recherche, réservation et confirmation automatiques. Prix actualisés en permanence.
                </p>
                <div class="hero-cta">
                    <a href="#how-it-works" class="hero-btn hero-btn-primary">
                        <i class="fas fa-rocket"></i>
                        Comment ça marche
                    </a>
                    <a href="#docs" class="hero-btn hero-btn-secondary">
                        <i class="fas fa-book"></i>
                        Documentation
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="hero-stat-number">3</span>
                        <span class="hero-stat-label">Systèmes GDS</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-number">&lt;2s</span>
                        <span class="hero-stat-label">Temps de réponse</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-number">100%</span>
                        <span class="hero-stat-label">Automatisé</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <button class="hero-nav prev" aria-label="Slide précédent">
            <span aria-hidden="true">&larr;</span>
        </button>
        <button class="hero-nav next" aria-label="Slide suivant">
            <span aria-hidden="true">&rarr;</span>
        </button>

        <!-- Indicators -->
        <div class="hero-indicators">
            <div class="hero-indicator active" data-slide="0"></div>
            <div class="hero-indicator" data-slide="1"></div>
            <div class="hero-indicator" data-slide="2"></div>
        </div>
    </div>


    <div class="bg-white py-24 sm:py-32 trusted-by">    
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
          <h2 class="text-center text-lg/8 font-semibold text-gray-900">Partenaires et collaborateurs</h2>
          <div class="mx-auto mt-10 grid max-w-lg grid-cols-4 items-center gap-x-8 gap-y-10 sm:max-w-xl sm:grid-cols-6 sm:gap-x-10 lg:mx-0 lg:max-w-none lg:grid-cols-5">
            <img class="col-span-2 max-h-12 w-full object-contain lg:col-span-1" src="https://upload.wikimedia.org/wikipedia/commons/8/8c/Sabre_Corporation_logo.svg" alt="Sabre" width="158" height="48" />
            
          </div>
        </div>
      </div>
      

    <!-- Hero Section -->
    <section class="hero section fade-in">
        <div class="container">
            <h1>La plateforme middleware pour agences de voyages</h1>
            <p>Connectez vos systèmes, automatisez vos processus et offrez une expérience client exceptionnelle avec notre solution tout-en-un.</p>
            <div class="cta">
                <a href="#features" class="btn">Découvrir les fonctionnalités</a>
                <a href="#contact" class="btn text-white border-white">Contactez-nous</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section">
        <div class="container">
            <h2 class="section-title fade-in">Nos Solutions Intégrées</h2>
            <p class="text-center fade-in delay-1" style="max-width: 700px; margin: 0 auto 3rem;">AutoTravel Bridge simplifie la gestion de votre agence avec des outils puissants et une intégration transparente.</p>
            
            <div class="features">
                <div class="feature fade-in delay-1">
                    <div class="feature-icon">💳</div>
                    <div class="feature-title">Paiements Universels</div>
                    <div class="feature-description">Intégration avec Stripe, PayPal, Mollie, Alipay, UnionPay et plus de 20 autres passerelles de paiement. Gestion centralisée des transactions.</div>
                </div>
                <div class="feature fade-in delay-2">
                    <div class="feature-icon">📅</div>
                    <div class="feature-title">Réservations Automatisées</div>
                    <div class="feature-description">Synchronisation en temps réel avec les GDS (Amadeus, Sabre, Travelport) et gestion complète des bookings.</div>
                </div>
                <div class="feature fade-in delay-3">
                    <div class="feature-icon">🔗</div>
                    <div class="feature-title">API REST & Webhooks</div>
                    <div class="feature-description">Endpoints sécurisés pour intégration avec votre front-office, back-office et autres systèmes métiers.</div>
                </div>
                <div class="feature fade-in delay-4">
                    <div class="feature-icon">🔒</div>
                    <div class="feature-title">Sécurité & Conformité</div>
                    <div class="feature-description">Chiffrement AES-256, logs d'audit détaillés, gestion fine des rôles et permissions. Conforme PCI DSS.</div>
                </div>
                <div class="feature fade-in delay-1">
                    <div class="feature-icon">📊</div>
                    <div class="feature-title">Reporting Avancé</div>
                    <div class="feature-description">Tableaux de bord personnalisables, export des données en temps réel et analyses prédictives.</div>
                </div>
                <div class="feature fade-in delay-2">
                    <div class="feature-icon">🔄</div>
                    <div class="feature-title">Synchronisation Multi-Canal</div>
                    <div class="feature-description">Mise à jour automatique des disponibilités et tarifs sur tous vos canaux de vente.</div>
                </div>
                <div class="feature fade-in delay-3">
                    <div class="feature-icon">🤖</div>
                    <div class="feature-title">Chatbot Intégré</div>
                    <div class="feature-description">Assistant virtuel pour répondre aux demandes clients 24/7 et convertir les leads en réservations.</div>
                </div>
                <div class="feature fade-in delay-4">
                    <div class="feature-icon">🌍</div>
                    <div class="feature-title">Support Multilingue</div>
                    <div class="feature-description">Interface disponible en 12 langues avec support des devises locales et taxes spécifiques.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="section how-it-works">
        <div class="container">
            <h2 class="section-title fade-in">Comment ça fonctionne ?</h2>
            <p class="text-center fade-in delay-1" style="max-width: 700px; margin: 0 auto 3rem; font-size: 1.1rem; color: #666;">
                En quelques étapes simples, intégrez notre plateforme à votre système existant et commencez à automatiser vos processus.
            </p>
            
            <div class="steps-container">
                <div class="step fade-in delay-1">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Inscription & Configuration</h3>
                    <p class="step-description">
                        Créez votre compte agence en quelques minutes. Configurez vos informations et obtenez vos clés API sécurisées pour commencer l'intégration.
                    </p>
                </div>
                
                <div class="step fade-in delay-2">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Connexion des Systèmes</h3>
                    <p class="step-description">
                        Connectez vos systèmes GDS (Amadeus, Sabre) et vos passerelles de paiement préférées via notre API REST intuitive et notre documentation complète.
                    </p>
                </div>
                
                <div class="step fade-in delay-3">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Configuration des Flux</h3>
                    <p class="step-description">
                        Personnalisez vos workflows, définissez vos règles métier et configurez les webhooks pour recevoir les notifications en temps réel.
                    </p>
                </div>
                
                <div class="step fade-in delay-4">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Déploiement & Monitoring</h3>
                    <p class="step-description">
                        Mettez en production et suivez vos métriques en temps réel via notre tableau de bord. Notre équipe vous accompagne tout au long du processus.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; position: relative;">
                AutoTravel Bridge en chiffres
            </h2>
            <p style="text-align: center; max-width: 700px; margin: 0 auto; opacity: 0.9; font-size: 1.1rem;">
                Des résultats concrets qui parlent d'eux-mêmes
            </p>
            
            <div class="stats-grid">
                <div class="stat-item fade-in delay-1">
                    <span class="stat-number" data-target="500">0</span>
                    <p class="stat-label">Agences Clientes</p>
                </div>
                <div class="stat-item fade-in delay-2">
                    <span class="stat-number" data-target="1.2">0</span>
                    <p class="stat-label">Millions de Réservations</p>
                </div>
                <div class="stat-item fade-in delay-3">
                    <span class="stat-number" data-target="99.9">0</span>
                    <p class="stat-label">% de Disponibilité</p>
                </div>
                <div class="stat-item fade-in delay-4">
                    <span class="stat-number" data-target="24">0</span>
                    <p class="stat-label">Support 24/7</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section pricing">
        <div class="container">
            <h2 class="section-title fade-in">Plans & Tarifs</h2>
            <p class="text-center fade-in delay-1" style="max-width: 700px; margin: 0 auto 3rem; font-size: 1.1rem; color: #666;">
                Choisissez le plan qui correspond le mieux à vos besoins. Tous nos plans incluent un support technique dédié.
            </p>
            
            <div class="pricing-cards">
                <div class="pricing-card fade-in delay-1">
                    <h3 class="pricing-title">Starter</h3>
                    <div class="pricing-price">299€<span>/mois</span></div>
                    <p style="color: #666; margin-bottom: 1.5rem;">Parfait pour les petites agences</p>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> Jusqu'à 500 réservations/mois</li>
                        <li><i class="fas fa-check-circle"></i> 2 systèmes GDS</li>
                        <li><i class="fas fa-check-circle"></i> 5 passerelles de paiement</li>
                        <li><i class="fas fa-check-circle"></i> Support email</li>
                        <li><i class="fas fa-check-circle"></i> Documentation complète</li>
                        <li><i class="fas fa-check-circle"></i> Webhooks basiques</li>
                    </ul>
                    <a href="#contact" class="btn" style="width: 100%; text-align: center;">Commencer</a>
                </div>
                
                <div class="pricing-card featured fade-in delay-2">
                    <div class="pricing-badge">🔥 Populaire</div>
                    <h3 class="pricing-title">Professional</h3>
                    <div class="pricing-price">799€<span>/mois</span></div>
                    <p style="color: #666; margin-bottom: 1.5rem;">Pour les agences en croissance</p>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> Jusqu'à 2000 réservations/mois</li>
                        <li><i class="fas fa-check-circle"></i> Tous les systèmes GDS</li>
                        <li><i class="fas fa-check-circle"></i> 20+ passerelles de paiement</li>
                        <li><i class="fas fa-check-circle"></i> Support prioritaire 24/7</li>
                        <li><i class="fas fa-check-circle"></i> Webhooks avancés</li>
                        <li><i class="fas fa-check-circle"></i> Reporting personnalisé</li>
                        <li><i class="fas fa-check-circle"></i> Multi-devises & multi-langues</li>
                    </ul>
                    <a href="#contact" class="btn" style="width: 100%; text-align: center;">Commencer</a>
                </div>
                
                <div class="pricing-card fade-in delay-3">
                    <h3 class="pricing-title">Enterprise</h3>
                    <div class="pricing-price">Sur mesure</div>
                    <p style="color: #666; margin-bottom: 1.5rem;">Solution personnalisée</p>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> Réservations illimitées</li>
                        <li><i class="fas fa-check-circle"></i> Tous les systèmes GDS</li>
                        <li><i class="fas fa-check-circle"></i> Toutes les passerelles</li>
                        <li><i class="fas fa-check-circle"></i> Account manager dédié</li>
                        <li><i class="fas fa-check-circle"></i> SLA garanti 99.99%</li>
                        <li><i class="fas fa-check-circle"></i> Intégrations sur mesure</li>
                        <li><i class="fas fa-check-circle"></i> Formation personnalisée</li>
                        <li><i class="fas fa-check-circle"></i> Infrastructure dédiée</li>
                    </ul>
                    <a href="#contact" class="btn" style="width: 100%; text-align: center;">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section id="video" class="section">
        <div class="container video-section">
            <h2 class="section-title fade-in">Découvrez AutoTravel Bridge en action</h2>
            <p class="fade-in delay-1" style="margin-bottom: 2rem;">Regardez notre démo pour voir comment notre solution peut transformer votre agence de voyages.</p>
            
            <div class="video-container fade-in delay-2">
                <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                <div class="play-btn" id="play-btn"></div>
            </div>
        </div>
    </section>

    <!-- Documentation Section -->
    <section id="docs" class="section">
        <div class="container documentation">
            <h2 class="section-title fade-in">Documentation Technique</h2>
            <p class="fade-in delay-1">Accédez à notre documentation complète pour intégrer AutoTravel Bridge à votre infrastructure existante.</p>
            
            <div class="doc-cards fade-in delay-2">
                <div class="doc-card">
                    <h3>API Reference</h3>
                    <p>Tous les endpoints avec exemples de requêtes et réponses.</p>
                    <a href="/docs/api" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Voir la doc</a>
                </div>
                <div class="doc-card">
                    <h3>Guides d'Intégration</h3>
                    <p>Pas-à-pas pour connecter vos systèmes avec notre plateforme.</p>
                    <a href="/docs/integration" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Voir la doc</a>
                </div>
                <div class="doc-card">
                    <h3>SDKs & Libraries</h3>
                    <p>Bibliothèques pour PHP, JavaScript, Python et Java.</p>
                    <a href="/docs/sdks" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Voir la doc</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section testimonials">
        <div class="container">
            <h2 class="section-title fade-in">Ils nous font confiance</h2>
            
            <div class="testimonial-slider fade-in delay-1">
                <div class="testimonial active">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"AutoTravel Bridge a révolutionné notre façon de travailler. Nous avons réduit nos temps de traitement des réservations de 70% et augmenté notre satisfaction client."</p>
                    <p class="testimonial-author">Jean Dupont</p>
                    <p class="testimonial-role">Directeur Technique, Voyages & Cie</p>
                </div>
                <div class="testimonial">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"La gestion des paiements multi-passerelles est maintenant un jeu d'enfant. Plus de problèmes de compatibilité ou de réconciliation."</p>
                    <p class="testimonial-author">Marie Lambert</p>
                    <p class="testimonial-role">Responsable Financier, SunTravel</p>
                </div>
                <div class="testimonial">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"L'intégration avec notre GDS existant s'est faite en quelques jours seulement. L'équipe support est réactive et compétente."</p>
                    <p class="testimonial-author">Thomas Moreau</p>
                    <p class="testimonial-role">CTO, Aventure Tour</p>
                </div>
                
                <div class="testimonial-nav">
                    <button class="active" data-slide="0"></button>
                    <button data-slide="1"></button>
                    <button data-slide="2"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq-section">
        <div class="container">
            <h2 class="section-title fade-in">Questions Fréquentes</h2>
            <p class="text-center fade-in delay-1" style="max-width: 700px; margin: 0 auto 1rem; font-size: 1.1rem; color: #666;">
                Trouvez rapidement des réponses à vos questions sur AutoTravel Bridge
            </p>
            
            <div class="faq-container">
                <div class="faq-item fade-in delay-1">
                    <div class="faq-question">
                        <span>Combien de temps prend l'intégration ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        L'intégration de base peut être effectuée en 2-3 jours ouvrés. Pour les intégrations plus complexes avec des systèmes sur mesure, cela peut prendre 1-2 semaines. Notre équipe technique vous accompagne tout au long du processus avec une documentation complète et un support dédié.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-2">
                    <div class="faq-question">
                        <span>Quels systèmes GDS sont supportés ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Nous supportons les principaux systèmes GDS du marché : Amadeus, Sabre, Travelport (Apollo, Galileo, Worldspan). Nous travaillons également sur l'intégration d'autres systèmes selon les besoins de nos clients.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-3">
                    <div class="faq-question">
                        <span>Comment sont sécurisées les transactions ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Toutes les transactions sont sécurisées avec un chiffrement AES-256. Nous sommes conformes PCI DSS et nos passerelles de paiement partenaires (Stripe, PayPal, etc.) sont certifiées. Chaque transaction est loggée et tracée pour garantir une transparence totale.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-4">
                    <div class="faq-question">
                        <span>Puis-je changer de plan à tout moment ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Oui, vous pouvez upgrader ou downgrader votre plan à tout moment. Les changements sont effectifs immédiatement et la facturation est ajustée au prorata. Il n'y a aucun frais de changement de plan.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-1">
                    <div class="faq-question">
                        <span>Quel type de support proposez-vous ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Nous offrons un support par email pour tous les plans. Les plans Professional et Enterprise bénéficient d'un support prioritaire 24/7 par chat et téléphone. Un account manager dédié est inclus dans le plan Enterprise pour vous accompagner au quotidien.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-2">
                    <div class="faq-question">
                        <span>Y a-t-il des frais cachés ou des commissions ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Non, nos tarifs sont transparents. Vous payez uniquement l'abonnement mensuel selon le plan choisi. Nous ne prenons aucune commission sur vos transactions. Les frais des passerelles de paiement sont directement facturés par ces dernières selon leurs propres grilles tarifaires.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-3">
                    <div class="faq-question">
                        <span>Proposez-vous une période d'essai ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Oui, nous offrons une période d'essai gratuite de 14 jours sans engagement et sans carte bancaire requise. Vous aurez accès à toutes les fonctionnalités du plan Professional pour tester notre plateforme en conditions réelles.
                    </div>
                </div>
                
                <div class="faq-item fade-in delay-4">
                    <div class="faq-question">
                        <span>Comment gérez-vous les données de mes clients ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Nous sommes conformes RGPD et les données de vos clients sont hébergées sur des serveurs sécurisés en Europe. Vous restez propriétaire de vos données et pouvez les exporter à tout moment. Nous utilisons des protocoles de sécurité avancés et effectuons des audits réguliers.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container cta-section fade-in">
            <h2>Prêt à transformer votre agence de voyages ?</h2>
            <p>Contactez-nous pour une démonstration personnalisée ou pour discuter de vos besoins spécifiques.</p>
            <div class="cta-buttons">
                <a href="#contact" class="btn">Demander une démo</a>
                <a href="tel:+33123456789" class="btn btn-outline">Nous appeler</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title fade-in">Contactez-nous</h2>
            <p class="text-center fade-in delay-1" style="max-width: 700px; margin: 0 auto 3rem; font-size: 1.1rem; color: #666;">
                Notre équipe est à votre écoute pour répondre à toutes vos questions
            </p>
            
            <div class="contact-form fade-in delay-2" style="max-width: 600px; margin: 0 auto; background: white; padding: 3rem; border-radius: 1rem; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);">
                <form id="contact-form" style="display: grid; gap: 1.5rem;">
                    <div style="display: grid; gap: 1rem; grid-template-columns: 1fr 1fr;">
                        <div>
                            <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #222;">
                                <i class="fas fa-user" style="margin-right: 0.5rem; color: #FF2D20;"></i>Nom
                            </label>
                            <input type="text" id="name" required style="width: 100%; padding: 0.9rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; transition: all 0.3s ease; font-size: 1rem;">
                        </div>
                        <div>
                            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #222;">
                                <i class="fas fa-envelope" style="margin-right: 0.5rem; color: #FF2D20;"></i>Email
                            </label>
                            <input type="email" id="email" required style="width: 100%; padding: 0.9rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; transition: all 0.3s ease; font-size: 1rem;">
                        </div>
                    </div>
                    <div>
                        <label for="subject" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #222;">
                            <i class="fas fa-tag" style="margin-right: 0.5rem; color: #FF2D20;"></i>Sujet
                        </label>
                        <input type="text" id="subject" required style="width: 100%; padding: 0.9rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; transition: all 0.3s ease; font-size: 1rem;">
                    </div>
                    <div>
                        <label for="message" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #222;">
                            <i class="fas fa-comment" style="margin-right: 0.5rem; color: #FF2D20;"></i>Message
                        </label>
                        <textarea id="message" rows="5" required style="width: 100%; padding: 0.9rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; transition: all 0.3s ease; font-size: 1rem; resize: vertical;"></textarea>
                    </div>
                    <button type="submit" class="btn" style="justify-self: center; padding: 1rem 3rem; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i>Envoyer le message
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div class="fade-in delay-3" style="max-width: 800px; margin: 3rem auto 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center;">
                <div style="padding: 1.5rem; background: white; border-radius: 0.75rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);">
                    <i class="fas fa-phone-alt" style="font-size: 2rem; color: #FF2D20; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: #222;">Téléphone</h3>
                    <p style="color: #666;">+33 1 23 45 67 89</p>
                </div>
                <div style="padding: 1.5rem; background: white; border-radius: 0.75rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);">
                    <i class="fas fa-envelope" style="font-size: 2rem; color: #FF2D20; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: #222;">Email</h3>
                    <p style="color: #666;">contact@autotravelbridge.com</p>
                </div>
                <div style="padding: 1.5rem; background: white; border-radius: 0.75rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);">
                    <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: #FF2D20; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: #222;">Adresse</h3>
                    <p style="color: #666;">Paris, France</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bouton "Scroll to Top" (Drop to Up) -->
    <button 
        id="scrollToTopBtn" 
        title="Remonter en haut" 
        style="
            position: fixed;
            right: 2rem;
            bottom: 2rem;
            z-index: 9999;
            background: #FF2D20;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 56px;
            height: 56px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            transition: background 0.2s, transform 0.2s;
            cursor: pointer;
        "
        aria-label="Remonter en haut"
    >
        <i class="fas fa-arrow-up"></i>
    </button>
   

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>AutoTravel Bridge</h3>
                    <p style="color: #bbb; margin-bottom: 1rem;">La plateforme middleware qui connecte et automatise votre agence de voyages.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Twitter" style="color: #fff;font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn" style="color: #fff;font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                        <a href="#" aria-label="Facebook" style="color: #fff;font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="YouTube" style="color: #fff;font-size: 1.5rem;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Produit</h3>
                    <ul>
                        <li><a href="#features">Fonctionnalités</a></li>
                        <li><a href="#video">Démonstration</a></li>
                        <li><a href="#docs">Documentation</a></li>
                        <li><a href="#">Tarifs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Entreprise</h3>
                    <ul>
                        <li><a href="#">À propos</a></li>
                        <li><a href="#">Équipe</a></li>
                        <li><a href="#">Carrières</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">Centre d'aide</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Statut</a></li>
                        <li><a href="#">CGU</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <span id="current-year"></span> AutoTravel Bridge. Tous droits réservés.</p>
                <p>Développé avec <a href="https://christopherinformatique.com/" target="_blank">Christopher Informatique</a> et <a href="https://sabre.com/" target="_blank">Sabre</a>.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Modern Hero Carousel
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroIndicators = document.querySelectorAll('.hero-indicator');
        const heroPrevBtn = document.querySelector('.hero-nav.prev');
        const heroNextBtn = document.querySelector('.hero-nav.next');
        let currentHeroIndex = 0;
        let heroInterval;

        function showHeroSlide(index) {
            // Remove active class from all slides
            heroSlides.forEach((slide) => {
                slide.classList.remove('active');
            });
            
            // Remove active class from all indicators
            heroIndicators.forEach((indicator) => {
                indicator.classList.remove('active');
            });
            
            // Add active class to current slide and indicator
            heroSlides[index].classList.add('active');
            heroIndicators[index].classList.add('active');
            
            currentHeroIndex = index;
        }

        function nextHeroSlide() {
            const nextIndex = (currentHeroIndex + 1) % heroSlides.length;
            showHeroSlide(nextIndex);
        }

        function prevHeroSlide() {
            const prevIndex = currentHeroIndex === 0 ? heroSlides.length - 1 : currentHeroIndex - 1;
            showHeroSlide(prevIndex);
        }

        function startHeroCarousel() {
            heroInterval = setInterval(nextHeroSlide, 8000);
        }

        function stopHeroCarousel() {
            clearInterval(heroInterval);
        }

        // Event listeners for indicators
        heroIndicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                stopHeroCarousel();
                showHeroSlide(index);
                startHeroCarousel();
            });
        });

        // Event listeners for navigation buttons
        if (heroPrevBtn) {
            heroPrevBtn.addEventListener('click', () => {
                stopHeroCarousel();
                prevHeroSlide();
                startHeroCarousel();
            });
        }

        if (heroNextBtn) {
            heroNextBtn.addEventListener('click', () => {
                stopHeroCarousel();
                nextHeroSlide();
                startHeroCarousel();
            });
        }

        // Pause on hover
        const heroCarousel = document.querySelector('.hero-carousel');
        if (heroCarousel) {
            heroCarousel.addEventListener('mouseenter', stopHeroCarousel);
            heroCarousel.addEventListener('mouseleave', startHeroCarousel);
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                stopHeroCarousel();
                prevHeroSlide();
                startHeroCarousel();
            } else if (e.key === 'ArrowRight') {
                stopHeroCarousel();
                nextHeroSlide();
                startHeroCarousel();
            }
        });

        // Initialize carousel
        if (heroSlides.length > 0) {
            showHeroSlide(0);
            startHeroCarousel();
        }

        // Video Play Button
        const playBtn = document.getElementById('play-btn');
        const videoIframe = document.querySelector('iframe');
        
        playBtn.addEventListener('click', () => {
            playBtn.style.display = 'none';
            videoIframe.src += "&autoplay=1";
        });

        // Testimonials Slider
        const testimonials = document.querySelectorAll('.testimonial');
        const testimonialNav = document.querySelectorAll('.testimonial-nav button');
        let testimonialIndex = 0;

        function showTestimonial(index) {
            testimonials.forEach((testimonial, i) => {
                testimonial.classList.toggle('active', i === index);
            });
            testimonialNav.forEach((btn, i) => {
                btn.classList.toggle('active', i === index);
            });
            testimonialIndex = index;
        }

        testimonialNav.forEach((btn, index) => {
            btn.addEventListener('click', () => showTestimonial(index));
        });

        setInterval(() => {
            testimonialIndex = (testimonialIndex + 1) % testimonials.length;
            showTestimonial(testimonialIndex);
        }, 5000);

        // Mobile Menu
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const navMenu = document.getElementById('nav-menu');

        mobileMenuBtn.addEventListener('click', () => {
            navMenu.classList.toggle('show');
        });

        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    navMenu.classList.remove('show');
                }
            });
        });

        // Header scroll effect
        const header = document.getElementById('header');
        const nav = document.querySelector('nav');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
                nav.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
                nav.classList.remove('scrolled');
            }
        });

        // Set current year in footer
        document.getElementById('current-year').textContent = new Date().getFullYear();

        // Intersection Observer for animations
        const fadeElements = document.querySelectorAll('.fade-in');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => {
            el.style.opacity = 0;
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // FAQ Accordion
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            
            question.addEventListener('click', () => {
                // Toggle current item
                const isActive = item.classList.contains('active');
                
                // Close all items
                faqItems.forEach(faqItem => {
                    faqItem.classList.remove('active');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });

        // Counter Animation for Stats
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumbers = entry.target.querySelectorAll('.stat-number');
                    
                    statNumbers.forEach(statNumber => {
                        const target = parseFloat(statNumber.getAttribute('data-target'));
                        const duration = 2000; // 2 seconds
                        const increment = target / (duration / 16); // 60fps
                        let current = 0;
                        
                        const updateCounter = () => {
                            current += increment;
                            if (current < target) {
                                // Format the number
                                if (target >= 1000) {
                                    statNumber.textContent = (current / 1000).toFixed(1);
                                } else if (target >= 100) {
                                    statNumber.textContent = current.toFixed(1);
                                } else {
                                    statNumber.textContent = Math.floor(current);
                                }
                                requestAnimationFrame(updateCounter);
                            } else {
                                // Final value
                                if (target >= 1000) {
                                    statNumber.textContent = (target / 1000).toFixed(1);
                                } else if (target >= 100) {
                                    statNumber.textContent = target.toFixed(1);
                                } else {
                                    statNumber.textContent = target;
                                }
                            }
                        };
                        
                        updateCounter();
                    });
                    
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // Smooth scroll behavior for pricing cards
        const pricingCards = document.querySelectorAll('.pricing-card');
        pricingCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Add hover effect to steps
        const steps = document.querySelectorAll('.step');
        steps.forEach((step, index) => {
            step.style.animationDelay = `${index * 0.1}s`;
        });

        // Scroll Progress Bar
        window.addEventListener('scroll', () => {
            const scrollProgress = document.getElementById('scroll-progress');
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = (scrollTop / scrollHeight) * 100;
            scrollProgress.style.width = progress + '%';
        });

        // Add smooth reveal for pricing cards
        const pricingObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    pricingObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.pricing-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            pricingObserver.observe(card);
        });

        // Add parallax effect to hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        // Enhanced button click feedback
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                ripple.style.cssText = `
                    position: absolute;
                    left: ${x}px;
                    top: ${y}px;
                    width: 0;
                    height: 0;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.6);
                    transform: translate(-50%, -50%);
                    animation: ripple 0.6s ease-out;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Add CSS animation for ripple
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    width: 300px;
                    height: 300px;
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Contact form validation and styling
        const contactForm = document.getElementById('contact-form');
        const formInputs = contactForm.querySelectorAll('input, textarea');
        
        formInputs.forEach(input => {
            // Focus effect
            input.addEventListener('focus', function() {
                this.style.borderColor = '#FF2D20';
                this.style.boxShadow = '0 0 0 3px rgba(255, 45, 32, 0.1)';
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.style.borderColor = '#e5e7eb';
                    this.style.boxShadow = 'none';
                } else {
                    this.style.borderColor = '#10b981';
                    this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                }
            });
        });
        
        // Form submission
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 0.5rem;"></i>Envoi en cours...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual API call)
            setTimeout(() => {
                // Success state
                submitBtn.innerHTML = '<i class="fas fa-check" style="margin-right: 0.5rem;"></i>Message envoyé !';
                submitBtn.style.background = '#10b981';
                
                // Reset form
                this.reset();
                formInputs.forEach(input => {
                    input.style.borderColor = '#e5e7eb';
                    input.style.boxShadow = 'none';
                });
                
                // Reset button after 3 seconds
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.style.background = '#FF2D20';
                    submitBtn.disabled = false;
                }, 3000);
            }, 2000);
        });

        
    </script>

<script>
    // Afficher/Masquer le bouton selon le scroll
    window.addEventListener('scroll', function() {
        const btn = document.getElementById('scrollToTopBtn');
        if (window.scrollY > 300) {
            btn.style.display = 'flex';
        } else {
            btn.style.display = 'none';
        }
    });

    // Animation de scroll vers le haut
    document.getElementById('scrollToTopBtn').addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
</body>
</html>