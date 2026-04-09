<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>POS - Point of Sale System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Figtree', sans-serif;
                background: linear-gradient(135deg, #FFFAF0 0%, #FFF8F0 100%);
                color: #333;
            }

            header {
                background: white;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                position: sticky;
                top: 0;
                z-index: 100;
            }

            nav {
                max-width: 1200px;
                margin: 0 auto;
                padding: 1.5rem 2rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .logo {
                font-size: 1.5rem;
                font-weight: 700;
                color: #6B8E23;
            }

            .nav-links {
                display: flex;
                gap: 2rem;
                list-style: none;
            }

            .nav-links a {
                text-decoration: none;
                color: #333;
                font-weight: 500;
                transition: color 0.3s;
            }

            .nav-links a:hover {
                color: #6B8E23;
            }

            .btn {
                padding: 0.75rem 1.5rem;
                border: none;
                border-radius: 8px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
                text-decoration: none;
                display: inline-block;
                font-size: 1rem;
            }

            .btn-primary {
                background: linear-gradient(135deg, #6B8E23 0%, #8FBC8F 100%);
                color: white;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 16px rgba(107, 142, 35, 0.3);
            }

            .btn-secondary {
                background: #FFB3D9;
                color: white;
                border: 2px solid #FFB3D9;
            }

            .btn-secondary:hover {
                background: #FFB6D9;
                border-color: #FFB6D9;
                transform: translateY(-2px);
                box-shadow: 0 8px 16px rgba(255, 179, 217, 0.3);
            }

            .btn-outline {
                background: transparent;
                border: 2px solid #6B8E23;
                color: #6B8E23;
            }

            .btn-outline:hover {
                background: #6B8E23;
                color: white;
            }

            .hero {
                max-width: 1200px;
                margin: 0 auto;
                padding: 4rem 2rem;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 4rem;
                align-items: center;
            }

            .hero-content h1 {
                font-size: 3.5rem;
                margin-bottom: 1.5rem;
                color: #6B8E23;
                line-height: 1.2;
            }

            .hero-content p {
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 2rem;
                line-height: 1.6;
            }

            .hero-buttons {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .hero-image {
                background: linear-gradient(135deg, #FFB3D9 0%, #FFB6D9 100%);
                border-radius: 20px;
                padding: 3rem;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 400px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            }

            .hero-image svg {
                width: 100%;
                max-width: 300px;
            }

            .features {
                max-width: 1200px;
                margin: 4rem auto;
                padding: 0 2rem;
            }

            .features h2 {
                text-align: center;
                font-size: 2.5rem;
                color: #6B8E23;
                margin-bottom: 3rem;
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2rem;
            }

            .feature-card {
                background: white;
                padding: 2rem;
                border-radius: 16px;
                text-align: center;
                box-shadow: 0 5px 15px rgba(0,0,0,0.08);
                transition: all 0.3s;
                border-top: 4px solid #6B8E23;
            }

            .feature-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            }

            .feature-card.pink {
                border-top-color: #FFB3D9;
            }

            .feature-card svg {
                width: 60px;
                height: 60px;
                margin: 0 auto 1rem;
            }

            .feature-card h3 {
                font-size: 1.3rem;
                color: #6B8E23;
                margin-bottom: 0.75rem;
            }

            .feature-card.pink h3 {
                color: #FFB3D9;
            }

            .feature-card p {
                color: #666;
                line-height: 1.6;
            }

            .cta-section {
                background: linear-gradient(135deg, #6B8E23 0%, #8FBC8F 100%);
                color: white;
                padding: 4rem 2rem;
                margin: 4rem 0;
                border-radius: 20px;
                text-align: center;
                max-width: 1200px;
                margin-left: auto;
                margin-right: auto;
            }

            .cta-section h2 {
                font-size: 2.5rem;
                margin-bottom: 1rem;
            }

            .cta-section p {
                font-size: 1.1rem;
                margin-bottom: 2rem;
                opacity: 0.95;
            }

            footer {
                background: white;
                padding: 2rem;
                text-align: center;
                color: #666;
                margin-top: 4rem;
                border-top: 2px solid #f0f0f0;
            }

            @media (max-width: 768px) {
                .hero {
                    grid-template-columns: 1fr;
                    padding: 2rem 1rem;
                }

                .hero-content h1 {
                    font-size: 2.5rem;
                }

                .nav-links {
                    gap: 1rem;
                    display: none;
                }

                .features h2 {
                    font-size: 2rem;
                }

                .cta-section h2 {
                    font-size: 2rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <header>
            <nav>
                <div class="logo">💼 POS System</div>
                <ul class="nav-links">
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="#about">Tentang</a></li>
                </ul>
                <div style="display: flex; gap: 1rem;">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary">Daftar</a>
                    @endauth
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Sistem POS Terpadu</h1>
                <p>Solusi manajemen penjualan dan inventori yang mudah digunakan untuk bisnis retail dan F&B Anda. Kelola produk, kategori, dan transaksi dengan efisien dalam satu platform.</p>
                <div class="hero-buttons">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">Mulai Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    @endauth
                </div>
            </div>
            <div class="hero-image">
                <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="20" y="30" width="160" height="140" rx="10" fill="white" stroke="white" stroke-width="2"/>
                    <rect x="30" y="40" width="140" height="30" rx="5" fill="#8FBC8F" opacity="0.8"/>
                    <circle cx="50" cy="55" r="4" fill="white"/>
                    <circle cx="90" cy="55" r="4" fill="white"/>
                    <circle cx="130" cy="55" r="4" fill="white"/>
                    <line x1="30" y1="85" x2="170" y2="85" stroke="#E0E0E0" stroke-width="1"/>
                    <line x1="30" y1="100" x2="170" y2="100" stroke="#E0E0E0" stroke-width="1"/>
                    <line x1="30" y1="115" x2="170" y2="115" stroke="#E0E0E0" stroke-width="1"/>
                    <line x1="30" y1="130" x2="170" y2="130" stroke="#E0E0E0" stroke-width="1"/>
                    <rect x="30" y="145" width="140" height="15" rx="3" fill="#FFB3D9" opacity="0.8"/>
                </svg>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features">
            <h2>Fitur Unggulan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="2"/>
                        <path d="M50 30V50L65 65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <h3>Manajemen Kategori</h3>
                    <p>Atur kategori produk dengan mudah. Tambah, edit, dan hapus kategori sesuai kebutuhan bisnis Anda.</p>
                </div>

                <div class="feature-card pink">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 40H80M30 20V70C30 73.3 32.7 76 36 76H64C67.3 76 70 73.3 70 70V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M40 30V70M60 30V70" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <h3>Manajemen Produk</h3>
                    <p>Kelola inventori produk lengkap dengan harga, stok, dan deskripsi detail untuk setiap item.</p>
                </div>

                <div class="feature-card">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="35" stroke="currentColor" stroke-width="2"/>
                        <path d="M50 25V75M25 50H75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <h3>Transaksi Penjualan</h3>
                    <p>Proses penjualan cepat dan akurat dengan pencatatan otomatis setiap transaksi dan pembayaran.</p>
                </div>

                <div class="feature-card pink">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="20" y="30" width="60" height="50" rx="3" stroke="currentColor" stroke-width="2"/>
                        <path d="M30 45L40 55L50 40L65 60" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    <h3>Laporan & Analitik</h3>
                    <p>Dapatkan insight bisnis dengan laporan penjualan, analisis inventori, dan data pelanggan.</p>
                </div>

                <div class="feature-card">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="30" cy="40" r="15" stroke="currentColor" stroke-width="2"/>
                        <path d="M48 60C50 50 55 45 65 50C75 55 70 70 60 75C50 80 45 75 50 65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <h3>Manajemen Pengguna</h3>
                    <p>Kelola akun karyawan dengan berbagai level akses: Admin, Manager, Cashier, dan Staff.</p>
                </div>

                <div class="feature-card pink">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="25" y="20" width="50" height="60" rx="5" stroke="currentColor" stroke-width="2"/>
                        <circle cx="50" cy="35" r="4" fill="currentColor"/>
                        <path d="M30 52L50 60L70 50" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    <h3>Interface Intuitif</h3>
                    <p>Desain yang user-friendly membuat operasional bisnis menjadi lebih cepat dan efisien.</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <h2>Siap Mengembangkan Bisnis Anda?</h2>
            <p>Bergabunglah dengan ribuan pengusaha yang telah mempercayai sistem POS kami</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-secondary">Buat Akun Gratis</a>
            @endguest
        </section>

        <!-- Footer -->
        <footer>
            <p>&copy; 2026 POS System. Solusi Manajemen Penjualan Terpadu. All rights reserved.</p>
        </footer>
    </body>
</html>
