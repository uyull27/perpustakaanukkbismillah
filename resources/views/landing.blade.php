<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            position: relative;
            overflow-x: hidden;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Animated Background Shapes */
        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 8s ease-in-out infinite;
        }

        .shape1 {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .shape2 {
            width: 200px;
            height: 200px;
            bottom: -50px;
            right: -50px;
            animation-delay: 2s;
        }

        .shape3 {
            width: 150px;
            height: 150px;
            top: 50%;
            right: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0) rotate(0deg);
                opacity: 0.1;
            }
            50% { 
                transform: translateY(-30px) rotate(180deg);
                opacity: 0.2;
            }
        }

        /* Navbar */
        .navbar {
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 28px;
        }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            position: relative;
            z-index: 2;
        }

        .content-wrapper {
            max-width: 1200px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .text-content h1 {
            font-size: 48px;
            margin-bottom: 20px;
            line-height: 1.2;
            font-weight: 700;
            animation: slideRight 1s ease;
        }

        @keyframes slideRight {
            from {
                transform: translateX(-50px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .text-content p {
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 35px;
            opacity: 0.95;
            animation: slideRight 1.2s ease;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 35px;
            animation: slideRight 1.4s ease;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .feature-item i {
            font-size: 24px;
            color: #ffd700;
        }

        .feature-item span {
            font-size: 14px;
            font-weight: 500;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            animation: slideRight 1.6s ease;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 40px;
            background: white;
            color: #667eea;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 40px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        .image-content {
            position: relative;
            animation: slideLeft 1s ease;
        }

        @keyframes slideLeft {
            from {
                transform: translateX(50px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .card-3d {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-3d img {
            transition: transform 0.3s ease;
        }

        .card-3d img:hover {
            transform: scale(1.02);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 30px;
        }

        .stat-item {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
        }

        .stat-item h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-item p {
            font-size: 12px;
            opacity: 0.9;
        }

        footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 10;
        }

        footer i {
            color: #ff6b9d;
        }

        @media (max-width: 968px) {
            .content-wrapper {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .text-content h1 {
                font-size: 36px;
            }

            .navbar {
                padding: 20px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .shape {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Animated Shapes -->
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="shape shape3"></div>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">
            <i class="bi bi-book-fill"></i>
            <span>Perpustakaan Digital</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="content-wrapper">
            <!-- Text Content -->
            <div class="text-content">
                <h1>Jelajahi Dunia Literasi Digital</h1>
                <p>
                    Platform perpustakaan modern yang memudahkan Anda dalam mencari, meminjam, 
                    dan mengelola koleksi buku secara digital dengan sistem yang terintegrasi dan user-friendly.
                </p>

                <!-- Features -->
                <div class="features">
                    <div class="feature-item">
                        <i class="bi bi-search"></i>
                        <span>Pencarian Mudah</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Lengkap</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-shield-check"></i>
                        <span>Sistem Aman</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-star-fill"></i>
                        <span>Review & Rating</span>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="btn-group">
                    <a href="{{ url('/login') }}" class="btn-primary">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk Sekarang
                    </a>
                    <a href="{{ url('/register') }}" class="btn-secondary">
                        <i class="bi bi-person-plus"></i>
                        Daftar
                    </a>
                </div>
            </div>

            <!-- Image Content -->
            <div class="image-content">
                <div class="card-3d">
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600&h=400&fit=crop" alt="Perpustakaan" style="width: 100%; height: auto; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                    <div class="stats">
                        <div class="stat-item">
                            <h3>1000+</h3>
                            <p>Koleksi Buku</p>
                        </div>
                        <div class="stat-item">
                            <h3>500+</h3>
                            <p>Pengguna Aktif</p>
                        </div>
                        <div class="stat-item">
                            <h3>24/7</h3>
                            <p>Akses Online</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © 2026 Perpustakaan Digital | Dibuat dengan <i></i> oleh Uyul
    </footer>

</body>
</html>