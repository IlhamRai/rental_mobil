<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Penjualan - Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 75, 145, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(138, 43, 226, 0.2) 0%, transparent 50%);
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            33% {
                transform: translate(5%, 5%) rotate(120deg);
            }

            66% {
                transform: translate(-5%, 5%) rotate(240deg);
            }
        }

        /* Floating particles */
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        .container {
            max-width: 520px;
            width: 100%;
            position: relative;
            z-index: 10;
        }

        /* Glassmorphism Card */
        .menu {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 45px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.1);
            animation: slideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-40px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            background: linear-gradient(135deg, #ffffff 0%, #a8a8a8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            font-weight: 300;
        }

        .menu-grid {
            display: grid;
            gap: 16px;
        }

        /* Glass Menu Items */
        .menu-item {
            display: flex;
            align-items: center;
            padding: 20px 22px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: white;
            text-decoration: none;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        /* Hover glow effect */
        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.2),
                    transparent);
            transition: left 0.6s ease;
        }

        .menu-item:hover::before {
            left: 100%;
        }

        /* Gradient border on hover */
        .menu-item::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            padding: 1px;
            background: linear-gradient(135deg,
                    rgba(255, 255, 255, 0.4),
                    rgba(255, 255, 255, 0.1));
            -webkit-mask: linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .menu-item:hover {
            transform: translateY(-6px) scale(1.02);
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4),
                0 0 40px rgba(255, 255, 255, 0.1);
        }

        .menu-item:hover::after {
            opacity: 1;
        }

        .menu-item:active {
            transform: translateY(-3px) scale(1.01);
        }

        .icon {
            font-size: 36px;
            margin-right: 20px;
            min-width: 45px;
            text-align: center;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
            transition: transform 0.4s ease;
        }

        .menu-item:hover .icon {
            transform: scale(1.1) rotate(5deg);
        }

        .menu-content {
            flex: 1;
        }

        .menu-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .menu-desc {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 300;
        }

        .arrow {
            font-size: 24px;
            color: rgba(255, 255, 255, 0.5);
            transition: all 0.4s ease;
        }

        .menu-item:hover .arrow {
            transform: translateX(8px);
            color: rgba(255, 255, 255, 0.9);
        }

        /* Gradient colors for each menu */
        .menu-item:nth-child(1):hover {
            box-shadow: 0 12px 40px rgba(120, 119, 198, 0.4),
                0 0 40px rgba(120, 119, 198, 0.2);
        }

        .menu-item:nth-child(2):hover {
            box-shadow: 0 12px 40px rgba(255, 75, 145, 0.4),
                0 0 40px rgba(255, 75, 145, 0.2);
        }

        .menu-item:nth-child(3):hover {
            box-shadow: 0 12px 40px rgba(75, 172, 254, 0.4),
                0 0 40px rgba(75, 172, 254, 0.2);
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        /* Glow text animation */
        @keyframes glow {

            0%,
            100% {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
            }

            50% {
                text-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
            }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .menu {
                padding: 35px 25px;
            }

            .header h1 {
                font-size: 26px;
            }

            .menu-title {
                font-size: 16px;
            }

            .icon {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>
    <!-- Floating particles -->
    <div class="particle" style="width: 10px; height: 10px; left: 10%; animation-delay: 0s; animation-duration: 15s;"></div>
    <div class="particle" style="width: 6px; height: 6px; left: 25%; animation-delay: 2s; animation-duration: 18s;"></div>
    <div class="particle" style="width: 8px; height: 8px; left: 50%; animation-delay: 4s; animation-duration: 20s;"></div>
    <div class="particle" style="width: 12px; height: 12px; left: 70%; animation-delay: 1s; animation-duration: 16s;"></div>
    <div class="particle" style="width: 7px; height: 7px; left: 85%; animation-delay: 3s; animation-duration: 19s;"></div>
    <div class="particle" style="width: 9px; height: 9px; left: 40%; animation-delay: 5s; animation-duration: 17s;"></div>

    <div class="container">
        <div class="menu">
            <div class="header">
                <h1>🛒 Aplikasi Penjualan</h1>
                <p>Sistem Manajemen Penjualan Terpadu</p>
            </div>

            <div class="menu-grid">
                <a href="master_barang.php" class="menu-item">
                    <div class="icon">📦</div>
                    <div class="menu-content">
                        <div class="menu-title">Master Barang</div>
                        <div class="menu-desc">Kelola data barang</div>
                    </div>
                    <div class="arrow">›</div>
                </a>

                <a href="tambah_barang.php" class="menu-item">
                    <div class="icon">➕</div>
                    <div class="menu-content">
                        <div class="menu-title">Tambah Barang</div>
                        <div class="menu-desc">Tambah barang baru</div>
                    </div>
                    <div class="arrow">›</div>
                </a>

                <a href="penjualan.php" class="menu-item">
                    <div class="icon">🧾</div>
                    <div class="menu-content">
                        <div class="menu-title">Transaksi Penjualan</div>
                        <div class="menu-desc">Proses penjualan barang</div>
                    </div>
                    <div class="arrow">›</div>
                </a>
            </div>
        </div>

        <div class="footer">
            © 2025 Aplikasi Penjualan - All Rights Reserved
        </div>
    </div>

</body>

</html>