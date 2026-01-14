<?php
require 'config.php';

// Ambil data profil lengkap termasuk foto
$profile = query("SELECT * FROM profile WHERE id = 1")[0];

// Format nomor WhatsApp menggunakan fungsi helper
$phone = formatWhatsAppPhone($profile['phone']);

// Ambil parameter dari GET
$type = isset($_GET['type']) ? $_GET['type'] : ''; // 'service' atau 'product'
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$name = isset($_GET['name']) ? $_GET['name'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';

// Buat pesan berdasarkan tipe
if ($type === 'service' && $id > 0) {
    $pesan = "Halo, saya ingin memesan layanan:\n"
           . "Nama Layanan: $name\n"
           . "Harga: $price\n"
           . "Apakah bisa dibantu?";
} elseif ($type === 'product' && $id > 0) {
    $pesan = "Halo, saya ingin membeli produk:\n"
           . "Produk: $name\n"
           . "Harga: $price\n"
           . "Stok tersedia?\n"
           . "Terima kasih";
} else {
    $pesan = "Halo, saya ingin mengetahui lebih lanjut tentang layanan Anda. Terima kasih";
}

// Encode pesan untuk URL
$pesan_encode = urlencode($pesan);

// Link ke WhatsApp
$wa_url = "https://wa.me/$phone?text=$pesan_encode";
$wa_app = "whatsapp://send?phone=$phone&text=$pesan_encode";

// Tentukan foto profil
$profile_image = !empty($profile['image']) ? 'assets/img/profile/' . htmlspecialchars($profile['image']) : 'assets/img/profile/default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat on WhatsApp - <?= htmlspecialchars($profile['name']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 15px;
            margin: 0;
        }

        .wa-preview-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        .wa-header {
            background: linear-gradient(135deg, #25D366 0%, #20BA5A 100%);
            color: #fff;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .wa-header::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
        }

        .wa-logo {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .wa-title {
            font-size: 1.3rem;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .wa-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 5px;
        }

        .wa-content {
            padding: 30px 20px;
        }

        .owner-info {
            text-align: center;
            margin-bottom: 25px;
            animation: fadeInDown 0.6s ease-out 0.1s both;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .owner-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #25D366;
            margin: 0 auto 15px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
            animation: scaleBounce 0.6s ease-out 0.2s both;
            transition: transform 0.3s ease;
        }

        .owner-avatar:hover {
            transform: scale(1.05);
        }

        .owner-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .owner-phone {
            font-size: 0.95rem;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .message-preview {
            background: #f0f0f0;
            border-left: 4px solid #25D366;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            animation: fadeInUp 0.6s ease-out 0.2s both;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 0.95rem;
            color: #333;
            line-height: 1.6;
        }

        .wa-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            animation: fadeInUp 0.6s ease-out 0.3s both;
        }

        .wa-btn {
            padding: 15px 20px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center;
        }

        .wa-btn-app {
            background: linear-gradient(135deg, #25D366 0%, #20BA5A 100%);
            color: #fff;
        }

        .wa-btn-app:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }

        .wa-btn-web {
            background: #fff;
            color: #25D366;
            border: 2px solid #25D366;
        }

        .wa-btn-web:hover {
            background: #f9f9f9;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.2);
        }

        .wa-footer {
            padding: 15px 20px;
            background: #f9f9f9;
            text-align: center;
            font-size: 0.85rem;
            color: #999;
            border-top: 1px solid #eee;
        }

        .back-link {
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid #eee;
            background: #f9f9f9;
        }

        .back-link a {
            color: #fff;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 25px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .back-link a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        }

        .back-link a:active {
            transform: translateY(0);
        }

        /* Tablet/Landscape (600px - 900px) */
        @media (max-width: 900px) and (min-width: 480px) {
            .wa-preview-container {
                max-width: 450px;
            }

            .wa-header {
                padding: 20px;
            }

            .wa-title {
                font-size: 1.2rem;
            }

            .owner-avatar {
                width: 75px;
                height: 75px;
            }

            .owner-name {
                font-size: 1.1rem;
            }

            .message-preview {
                font-size: 0.9rem;
                padding: 12px;
                margin-bottom: 20px;
            }

            .wa-btn {
                padding: 13px 18px;
                font-size: 0.95rem;
            }

            .back-link {
                padding: 12px 15px;
            }

            .back-link a {
                font-size: 0.9rem;
            }
        }

        /* Mobile phones (360px - 480px) */
        @media (max-width: 480px) {
            * {
                box-sizing: border-box;
            }

            body {
                padding: 0;
                min-height: 100vh;
            }

            .wa-preview-container {
                border-radius: 0;
                box-shadow: 0 5px 30px rgba(0, 0, 0, 0.2);
                width: 100%;
                max-width: 100%;
                margin: 0;
                animation: fadeInUp 0.5s ease-out;
            }

            .wa-header {
                padding: 18px 15px;
            }

            .wa-logo {
                font-size: 2rem;
                margin-bottom: 8px;
            }

            .wa-title {
                font-size: 1.1rem;
                font-weight: bold;
                letter-spacing: 0.3px;
            }

            .wa-subtitle {
                font-size: 0.85rem;
                opacity: 0.95;
                margin-top: 3px;
            }

            .wa-content {
                padding: 18px 15px;
            }

            .owner-info {
                margin-bottom: 20px;
                text-align: center;
            }

            .owner-avatar {
                width: 65px;
                height: 65px;
                border-width: 3px;
                margin: 0 auto 12px;
                box-shadow: 0 3px 10px rgba(37, 211, 102, 0.25);
            }

            .owner-name {
                font-size: 1rem;
                font-weight: bold;
                color: #333;
                margin-bottom: 4px;
            }

            .owner-phone {
                font-size: 0.9rem;
                color: #666;
                gap: 4px;
            }

            .message-preview {
                background: #f5f5f5;
                border-left: 4px solid #25D366;
                padding: 12px;
                border-radius: 6px;
                margin-bottom: 18px;
                font-size: 0.85rem;
                color: #333;
                line-height: 1.5;
                white-space: pre-wrap;
                word-wrap: break-word;
                word-break: break-word;
                animation: fadeInUp 0.5s ease-out 0.15s both;
            }

            .wa-buttons {
                display: flex;
                flex-direction: column;
                gap: 10px;
                animation: fadeInUp 0.5s ease-out 0.25s both;
            }

            .wa-btn {
                padding: 14px 16px;
                border: none;
                border-radius: 22px;
                font-size: 0.95rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.25s ease;
                text-decoration: none;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                text-align: center;
                width: 100%;
                box-sizing: border-box;
            }

            .wa-btn-app {
                background: linear-gradient(135deg, #25D366 0%, #20BA5A 100%);
                color: #fff;
                box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
            }

            .wa-btn-app:active {
                transform: scale(0.98);
                box-shadow: 0 2px 6px rgba(37, 211, 102, 0.2);
            }

            .wa-btn-web {
                background: #fff;
                color: #25D366;
                border: 2px solid #25D366;
                box-shadow: 0 2px 8px rgba(37, 211, 102, 0.15);
            }

            .wa-btn-web:active {
                background: #f5f5f5;
                transform: scale(0.98);
            }

            .wa-footer {
                padding: 12px 15px;
                background: #f9f9f9;
                text-align: center;
                font-size: 0.8rem;
                color: #999;
                border-top: 1px solid #eeeeee;
            }

            .wa-footer a {
                color: #25D366;
                text-decoration: none;
                font-weight: 600;
            }

            .back-link {
                display: flex;
                justify-content: center;
                margin-top: 15px;
                padding: 0 15px;
            }

            .back-link a {
                color: #fff;
                text-decoration: none;
                font-size: 0.9rem;
                padding: 10px 16px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.15);
                transition: all 0.3s ease;
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .back-link a:active {
                background: rgba(255, 255, 255, 0.25);
                transform: scale(0.98);
            }
        }

        /* Extra Small phones (< 360px) */
        @media (max-width: 360px) {
            .wa-preview-container {
                border-radius: 0;
            }

            .wa-header {
                padding: 15px 12px;
            }

            .wa-logo {
                font-size: 1.8rem;
                margin-bottom: 6px;
            }

            .wa-title {
                font-size: 1rem;
            }

            .wa-subtitle {
                font-size: 0.8rem;
            }

            .wa-content {
                padding: 15px 12px;
            }

            .owner-avatar {
                width: 60px;
                height: 60px;
                border-width: 3px;
                margin: 0 auto 10px;
            }

            .owner-name {
                font-size: 0.95rem;
            }

            .owner-phone {
                font-size: 0.85rem;
            }

            .message-preview {
                font-size: 0.8rem;
                padding: 10px;
                margin-bottom: 15px;
            }

            .wa-btn {
                padding: 12px 14px;
                font-size: 0.9rem;
            }

            .wa-footer {
                font-size: 0.75rem;
                padding: 10px 12px;
            }

            .back-link {
                padding: 10px 12px;
            }

            .back-link a {
                font-size: 0.85rem;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleBounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
    </style>
</head>
<body>
    <div class="wa-preview-container">
        <!-- Header WhatsApp -->
        <div class="wa-header">
            <div class="wa-logo">💬</div>
            <div class="wa-title">Chat on WhatsApp</div>
            <div class="wa-subtitle">dengan <?= htmlspecialchars($profile['name']); ?></div>
        </div>

        <!-- Content -->
        <div class="wa-content">
            <!-- Owner Info -->
            <div class="owner-info">
                <img src="<?= htmlspecialchars($profile_image); ?>" alt="<?= htmlspecialchars($profile['name']); ?>" class="owner-avatar" onerror="this.src='https://via.placeholder.com/80?text=<?= urlencode($profile['name']); ?>'">
                <div class="owner-name"><?= htmlspecialchars($profile['name']); ?></div>
                <div class="owner-phone">📞 <?= htmlspecialchars($profile['phone']); ?></div>
            </div>

            <!-- Message Preview -->
            <div class="message-preview"><?= htmlspecialchars($pesan); ?></div>

            <!-- Buttons -->
            <div class="wa-buttons">
                <a href="<?= $wa_app; ?>" class="wa-btn wa-btn-app">
                    <span>📱</span> Open App
                </a>
                <a href="<?= $wa_url; ?>" class="wa-btn wa-btn-web">
                    <span>🌐</span> Continue to WhatsApp Web
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="wa-footer">
            Don't have the app? <a href="https://www.whatsapp.com/download" style="color: #25D366; text-decoration: none; font-weight: bold;" target="_blank">Download it now</a>
        </div>

        <!-- Back Link -->
        <div class="back-link">
            <a href="index.php">← Kembali ke Website</a>
        </div>
    </div>
</body>
</html>
