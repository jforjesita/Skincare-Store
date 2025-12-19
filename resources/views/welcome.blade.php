<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skincare Store</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #FFF1F5;
        }

        .header {
            background: #EC4899;
            padding: 20px;
            color: white;
            text-align: center;
        }

        .hero {
            padding: 80px 20px;
            text-align: center;
            background: white;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px;
            color: #BE185D;
        }

        .hero p {
            font-size: 20px;
            color: #6B7280;
        }

        .btn {
            margin-top: 20px;
            padding: 12px 25px;
            background: #EC4899;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 18px;
            display: inline-block;
        }

        /* ===== PRODUK ===== */
        .products {
            padding: 60px 20px;
            background: #FDF2F8;
            text-align: center;
        }

        .products h2 {
            font-size: 32px;
            margin-bottom: 40px;
            color: #BE185D;
        }

        .product-list {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .product-card {
            background: white;
            width: 220px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(236, 72, 153, 0.15);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .product-card h4 {
            margin: 0;
            font-size: 18px;
            color: #4A044E;
        }

        .product-card p {
            color: #EC4899;
            font-weight: bold;
            margin-top: 8px;
        }

        .footer {
            background: #BE185D;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Skincare Store</h2>
    </div>

    <div class="hero">
        <h1>Selamat Datang di Website Kami</h1>
        <p>Ini adalah website Skincare Store.</p>

        <a href="/home" class="btn">Mulai Sekarang</a>
    </div>

    <!-- ===== PRODUK UNGGULAN ===== -->
    <div class="products">
        <h2>Produk Skincare Simpel untuk Remaja</h2>

        <div class="product-list">
            <div class="product-card">
                <img src="https://imgcdn.femaledaily.com/2020/07/Skincare-Rutin-Simpel-untuk-Remaja-5.jpg" alt="Toner">
                <h4>Emina</h4>
            </div>

            <div class="product-card">
                <img src="https://d2jlkn4m127vak.cloudfront.net/medias/products/brand-logo-1724393168.webp" alt="Toner">
                <h4>Wardah</h4>
            </div>

            <div class="product-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTXfvKv2HmHvKaGg4ffh3Okc0Dl57Z-FgZ5FA&s" alt="Toner">
                <h4>Glad2Glow</h4>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 My Website | All Rights Reserved</p>
    </div>

</body>
</html>
