<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABC Hospital - Your Health, Our Priority</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            overflow-x: hidden;
        }
        
        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            z-index: 1000;
            padding: 1.2rem 0;
            transition: all 0.3s ease;
        }
        
        nav.scrolled {
            padding: 0.8rem 0;
            box-shadow: 0 6px 40px rgba(0,0,0,0.15);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        
        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: glow 3s ease-in-out infinite;
        }
        
        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(102, 126, 234, 0.3)); }
            50% { filter: drop-shadow(0 0 15px rgba(102, 126, 234, 0.6)); }
        }
        
        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .nav-links a:hover {
            color: #667eea;
            transform: translateY(-2px);
        }
        
        /* Hero Slideshow Section */
        .hero-slideshow {
            margin-top: 85px;
            position: relative;
            width: 100%;
            overflow: hidden;
            background: #000;
        }
        
        .slideshow-container {
            position: relative;
            width: 100%;
            height: 85vh;
            min-height: 600px;
        }
        
        .slide {
            display: none;
            position: relative;
            width: 100%;
            height: 100%;
            animation: fadeIn 1.5s ease-in-out;
        }
        
        .slide.active {
            display: block;
        }
        
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        /* Slide overlay */
        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);
            z-index: 1;
        }
        
        /* Slide content */
        .slide-content {
            position: absolute;
            bottom: 15%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            text-align: center;
            color: white;
            width: 90%;
            max-width: 1200px;
        }
        
        .slide-content h2 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.8);
            line-height: 1.2;
            animation: slideUp 1s ease;
        }
        
        .slide-content p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.8);
            opacity: 0.95;
            animation: slideUp 1.2s ease;
        }
        
        .slide-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: slideUp 1.4s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-btn {
            padding: 1.2rem 3rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .slide-btn-primary {
            background: white;
            color: #667eea;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .slide-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(255,255,255,0.4);
            background: #f0f0f0;
        }
        
        .slide-btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            backdrop-filter: blur(10px);
        }
        
        .slide-btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        
        /* Slideshow navigation arrows */
        .slide-prev, .slide-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
            padding: 1rem;
            cursor: pointer;
            font-size: 1.8rem;
            font-weight: bold;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 10;
            backdrop-filter: blur(10px);
        }
        
        .slide-prev:hover, .slide-next:hover {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            transform: translateY(-50%) scale(1.1);
            border-color: white;
        }
        
        .slide-prev {
            left: 30px;
            border-radius: 0 50% 50% 0;
        }
        
        .slide-next {
            right: 30px;
            border-radius: 50% 0 0 50%;
        }
        
        /* Slideshow dots */
        .slideshow-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            gap: 12px;
        }
        
        .dot {
            width: 12px;
            height: 12px;
            background: rgba(255,255,255,0.5);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .dot:hover {
            background: rgba(255,255,255,0.8);
            transform: scale(1.3);
        }
        
        .dot.active {
            background: white;
            width: 35px;
            border-radius: 10px;
            border-color: white;
        }
        
        /* Hero Section (kept for other content below slideshow) */
        .hero {
            min-height: auto;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 6rem 2rem;
            position: relative;
            overflow: hidden;
        }
        
        @media (max-width: 768px) {
            .slideshow-container {
                height: 70vh;
                min-height: 500px;
            }
            
            .slide-content h2 {
                font-size: 2rem;
            }
            
            .slide-content p {
                font-size: 1.1rem;
            }
            
            .slide-btn {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
            
            .slide-prev, .slide-next {
                width: 45px;
                height: 45px;
                font-size: 1.4rem;
            }
            
            .slide-prev {
                left: 15px;
            }
            
            .slide-next {
                right: 15px;
            }
        }
        
        /* Animated background */
        .hero::before,
        .hero::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .hero::before {
            top: -20%;
            right: -10%;
            width: 500px;
            height: 500px;
            animation: float1 15s infinite ease-in-out;
        }
        
        .hero::after {
            bottom: -20%;
            left: -10%;
            width: 400px;
            height: 400px;
            animation: float2 20s infinite ease-in-out;
        }
        
        @keyframes float1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -40px) scale(1.1); }
            66% { transform: translate(-20px, -20px) scale(0.9); }
        }
        
        @keyframes float2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-40px, 30px) scale(1.15); }
        }
        
        .hero-content {
            max-width: 900px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 1.2s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            font-weight: 800;
            text-shadow: 0 4px 20px rgba(0,0,0,0.2);
            animation: slideInDown 1s ease;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero p {
            font-size: 1.4rem;
            margin-bottom: 3rem;
            opacity: 0.95;
            animation: fadeIn 1.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1.8s ease;
        }
        
        .hero-btn {
            padding: 1.2rem 3rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-block;
            position: relative;
            overflow: hidden;
        }
        
        .hero-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .hero-btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .hero-btn-primary {
            background: white;
            color: #667eea;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .hero-btn-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        
        .hero-btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            backdrop-filter: blur(10px);
        }
        
        .hero-btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 60px rgba(255,255,255,0.3);
        }
        
        /* Features Section */
        .features {
            padding: 8rem 2rem;
            background: linear-gradient(to bottom, #ffffff, #f9fafb);
        }
        
        .section-title {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #1f2937;
            font-weight: 800;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 2px;
        }
        
        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #6b7280;
            margin-bottom: 4rem;
        }
        
        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }
        
        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            opacity: 0;
            transition: opacity 0.4s;
            z-index: 0;
        }
        
        .feature-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
            border-color: #667eea;
        }
        
        .feature-card:hover::before {
            opacity: 0.05;
        }
        
        .feature-card > * {
            position: relative;
            z-index: 1;
        }
        
        .feature-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .feature-card:hover .feature-icon {
            animation: spin 0.8s ease;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg) scale(1); }
            to { transform: rotate(360deg) scale(1.2); }
        }
        
        .feature-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.4rem;
            font-weight: 700;
        }
        
        .feature-card p {
            color: #6b7280;
            line-height: 1.7;
            font-size: 1.05rem;
        }
        
        /* Services Section */
        .services {
            padding: 8rem 2rem;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            position: relative;
        }
        
        .services-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .service-item {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            border-left: 5px solid #667eea;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .service-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .service-item:hover::before {
            left: 100%;
        }
        
        .service-item:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.2);
            border-left-width: 8px;
        }
        
        .service-item h3 {
            color: #667eea;
            margin-bottom: 0.8rem;
            font-size: 1.3rem;
            font-weight: 700;
        }
        
        .service-item p {
            color: #6b7280;
            line-height: 1.6;
        }
        
        /* Stats Section */
        .stats {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .stats::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveGrid 20s linear infinite;
        }
        
        @keyframes moveGrid {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .stat-item {
            transition: transform 0.3s ease;
        }
        
        .stat-item:hover {
            transform: scale(1.1);
        }
        
        .stat-item h2 {
            font-size: 4rem;
            margin-bottom: 0.5rem;
            font-weight: 800;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
            animation: countUp 2s ease;
        }
        
        @keyframes countUp {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .stat-item p {
            font-size: 1.2rem;
            opacity: 0.95;
            font-weight: 500;
        }
        
        /* CTA Section */
        .cta {
            padding: 8rem 2rem;
            background: white;
            text-align: center;
            position: relative;
        }
        
        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
            background-size: 200% 100%;
            animation: gradient 3s linear infinite;
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }
        
        .cta h2 {
            font-size: 3rem;
            color: #1f2937;
            margin-bottom: 1.5rem;
            font-weight: 800;
        }
        
        .cta p {
            font-size: 1.3rem;
            color: #6b7280;
            margin-bottom: 3rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #1f2937, #111827);
            color: white;
            padding: 4rem 2rem 2rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer-section h3 {
            margin-bottom: 1.5rem;
            color: #667eea;
            font-size: 1.3rem;
            font-weight: 700;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 0.8rem;
        }
        
        .footer-section a {
            color: #d1d5db;
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
            padding-left: 0;
        }
        
        .footer-section a::before {
            content: '→';
            position: absolute;
            left: -20px;
            opacity: 0;
            transition: all 0.3s;
        }
        
        .footer-section a:hover {
            color: white;
            padding-left: 20px;
        }
        
        .footer-section a:hover::before {
            opacity: 1;
            left: 0;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #374151;
            color: #9ca3af;
        }
        
        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            z-index: 999;
        }
        
        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.6);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .stat-item h2 {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo">🏥 ABC Hospital</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="login.php" class="btn btn-primary btn-small">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Slideshow Section -->
    <section class="hero-slideshow" id="home">
        <div class="slideshow-container">
            <!-- Slide 1 -->
            <div class="slide active">
                <img src="uploads/1.webp" alt="ABC Hospital - Modern Healthcare">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h2>🏥 Welcome to ABC Hospital</h2>
                    <p>Your Health, Our Priority - Experience World-Class Healthcare Management</p>
                    <div class="slide-buttons">
                        <a href="register_patient.php" class="slide-btn slide-btn-primary">📋 Register as Patient</a>
                        <a href="register_doctor.php" class="slide-btn slide-btn-secondary">👨‍⚕️ Join as Doctor</a>
                        <a href="login.php" class="slide-btn slide-btn-secondary">🔐 Login</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide">
                <img src="uploads/2.webp" alt="ABC Hospital - Expert Medical Team">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h2>👨‍⚕️ Expert Medical Professionals</h2>
                    <p>Highly qualified doctors and caring staff dedicated to your health and well-being</p>
                    <div class="slide-buttons">
                        <a href="register_patient.php" class="slide-btn slide-btn-primary">Book Appointment</a>
                        <a href="register_doctor.php" class="slide-btn slide-btn-secondary">Join Our Team</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide">
                <img src="uploads/3.webp" alt="ABC Hospital - Advanced Technology">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h2>� Advanced Medical Technology</h2>
                    <p>State-of-the-art equipment for accurate diagnosis and effective treatment</p>
                    <div class="slide-buttons">
                        <a href="#features" class="slide-btn slide-btn-primary">Learn More</a>
                        <a href="login.php" class="slide-btn slide-btn-secondary">Patient Portal</a>
                    </div>
                </div>
            </div>

            <!-- Navigation arrows -->
            <button class="slide-prev" onclick="changeSlide(-1)">‹</button>
            <button class="slide-next" onclick="changeSlide(1)">›</button>

            <!-- Dots -->
            <div class="slideshow-dots">
                <span class="dot active" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <h2 class="section-title">Why Choose ABC Hospital?</h2>
        <p class="section-subtitle">Experience healthcare management like never before</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>Easy Appointments</h3>
                <p>Book appointments with verified doctors online. Get instant confirmation and real-time notifications.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💊</div>
                <h3>Digital Prescriptions</h3>
                <p>Receive digital prescriptions directly from your doctor. Order medicines online with ease.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔬</div>
                <h3>Lab Reports</h3>
                <p>Access your lab reports online anytime, anywhere. Secure, confidential, and always available.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏪</div>
                <h3>Online Pharmacy</h3>
                <p>Order medicines from verified hospital pharmacies. Cash on delivery with order tracking.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍⚕️</div>
                <h3>Verified Doctors</h3>
                <p>All doctors are verified by hospital administration. Choose from 20+ specializations.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔔</div>
                <h3>Real-time Notifications</h3>
                <p>Stay updated with appointment confirmations, prescription updates, and order status instantly.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <h2 class="section-title">Our Services</h2>
        <p class="section-subtitle">Comprehensive healthcare services for you and your family</p>
        <div class="services-grid">
            <div class="service-item">
                <h3>🫀 Cardiology</h3>
                <p>Expert heart care and cardiovascular treatment</p>
            </div>
            <div class="service-item">
                <h3>🧠 Neurology</h3>
                <p>Comprehensive brain and nervous system care</p>
            </div>
            <div class="service-item">
                <h3>👶 Pediatrics</h3>
                <p>Specialized healthcare for infants and children</p>
            </div>
            <div class="service-item">
                <h3>🦴 Orthopedics</h3>
                <p>Advanced bone, joint, and muscle treatment</p>
            </div>
            <div class="service-item">
                <h3>👁️ Ophthalmology</h3>
                <p>Complete eye care and vision correction</p>
            </div>
            <div class="service-item">
                <h3>🦷 Dentistry</h3>
                <p>Dental health, aesthetics, and oral surgery</p>
            </div>
            <div class="service-item">
                <h3>🩺 General Medicine</h3>
                <p>Primary healthcare and wellness checkups</p>
            </div>
            <div class="service-item">
                <h3>🚑 Emergency Care</h3>
                <p>24/7 emergency medical services</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <h2>500+</h2>
                <p>Verified Doctors</p>
            </div>
            <div class="stat-item">
                <h2>10,000+</h2>
                <p>Happy Patients</p>
            </div>
            <div class="stat-item">
                <h2>50+</h2>
                <p>Specializations</p>
            </div>
            <div class="stat-item">
                <h2>24/7</h2>
                <p>Emergency Care</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <h2>Ready to Get Started?</h2>
        <p>Join thousands of patients who trust ABC Hospital for their healthcare needs. Your health journey begins here.</p>
        <div class="hero-buttons">
            <a href="register_patient.php" class="btn btn-primary" style="padding: 1.2rem 3rem; font-size: 1.2rem; border-radius: 50px;">🚀 Register Now</a>
            <a href="login.php" class="btn btn-secondary" style="padding: 1.2rem 3rem; font-size: 1.2rem; border-radius: 50px;">🔐 Login</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>🏥 ABC Hospital</h3>
                <p style="margin-top: 1rem; color: #d1d5db; line-height: 1.7;">Your Health, Our Priority. Providing world-class healthcare services since 2000.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>For Patients</h3>
                <ul>
                    <li><a href="register_patient.php">Register</a></li>
                    <li><a href="login.php">Book Appointment</a></li>
                    <li><a href="login.php">View Reports</a></li>
                    <li><a href="login.php">Order Medicines</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>For Doctors</h3>
                <ul>
                    <li><a href="register_doctor.php">Join Our Team</a></li>
                    <li><a href="login.php">Doctor Portal</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Resources</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 ABC Hospital Management System. All rights reserved. Developed by Jannatul Mawa.</p>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-top" id="scrollTop">
        ↑
    </div>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            // Scroll to top button
            const scrollTop = document.getElementById('scrollTop');
            if (window.scrollY > 300) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });

        // Scroll to top functionality
        document.getElementById('scrollTop').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.8s ease forwards';
                }
            });
        }, observerOptions);

        // Observe all feature cards and service items
        document.querySelectorAll('.feature-card, .service-item').forEach(el => {
            observer.observe(el);
        });

        // Slideshow functionality
        let slideIndex = 1;
        let slideTimer;

        // Initialize slideshow
        showSlides(slideIndex);
        autoSlide();

        // Next/previous controls
        function changeSlide(n) {
            clearTimeout(slideTimer);
            showSlides(slideIndex += n);
            autoSlide();
        }

        // Thumbnail image controls
        function currentSlide(n) {
            clearTimeout(slideTimer);
            showSlides(slideIndex = n);
            autoSlide();
        }

        function showSlides(n) {
            let slides = document.getElementsByClassName("slide");
            let dots = document.getElementsByClassName("dot");
            
            if (n > slides.length) {
                slideIndex = 1;
            }
            if (n < 1) {
                slideIndex = slides.length;
            }
            
            // Hide all slides
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active");
            }
            
            // Remove active class from all dots
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove("active");
            }
            
            // Show current slide and dot
            slides[slideIndex - 1].classList.add("active");
            dots[slideIndex - 1].classList.add("active");
        }

        // Auto slide every 5 seconds
        function autoSlide() {
            slideTimer = setTimeout(function() {
                slideIndex++;
                showSlides(slideIndex);
                autoSlide();
            }, 5000);
        }

        // Pause auto-slide on hover
        const slideshowContainer = document.querySelector('.slideshow-container');
        if (slideshowContainer) {
            slideshowContainer.addEventListener('mouseenter', function() {
                clearTimeout(slideTimer);
            });

            slideshowContainer.addEventListener('mouseleave', function() {
                autoSlide();
            });
        }

        // Keyboard navigation for slideshow
        document.addEventListener('keydown', function(event) {
            if (event.key === 'ArrowLeft') {
                changeSlide(-1);
            } else if (event.key === 'ArrowRight') {
                changeSlide(1);
            }
        });
    </script>
</body>
</html>
