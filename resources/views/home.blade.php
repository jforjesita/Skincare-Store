<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Skincare Store</title>

<style>
/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* ===== BODY ===== */
body {
    background: linear-gradient(135deg, #FFF1F5, #FDF2F8);
    color: #4A044E;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 240px;
    height: 100vh;
    background: linear-gradient(180deg, #F472B6, #EC4899);
    color: white;
    position: fixed;
    padding: 25px 20px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 35px;
    font-weight: 600;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.25);
    transform: translateX(5px);
}

/* ===== CONTENT ===== */
.content {
    margin-left: 260px;
    padding: 40px;
}

/* ===== HEADER ===== */
.header {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(236, 72, 153, 0.15);
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 35px;
    animation: fadeIn 1s ease;
}

.header h1 {
    color: #BE185D;
    margin-bottom: 10px;
}

.header p {
    color: #6B7280;
    line-height: 1.6;
    max-width: 500px;
}

/* ===== IMAGE ===== */
.skincare-img {
    width: 200px;
    animation: float 4s ease-in-out infinite;
}

/* ===== CARD ===== */
.card {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(236, 72, 153, 0.12);
    animation: fadeIn 1.2s ease;
}

.card h3 {
    color: #BE185D;
    margin-bottom: 15px;
}

.card p {
    color: #374151;
    margin-bottom: 15px;
    line-height: 1.7;
}

.card ul li {
    margin-left: 20px;
    margin-bottom: 10px;
}

/* ===== ANIMATION ===== */
@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0); }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h2>Skincare Store</h2>
    <a href="#">🏠 Home</a>
    <a href="produk">🧴 Produk</a>
    <a href="pelanggan">👥 Pelanggan</a>
    <a href="pembayaran">💳 Pembayaran</a>
    <a href="transaksi">🧾 Transaksi</a>
    <a href="detail_transaksi">📄 Detail Transaksi</a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

    <div class="header">
        <div>
            <h1>Dashboard Skincare Store</h1>
            <p>
                Selamat datang di sistem informasi manajemen toko skincare.
                Gunakan menu di samping untuk mengelola seluruh data dengan mudah.
            </p>
        </div>

        <img src="https://www.shutterstock.com/image-vector/organic-cosmetics-bottles-tubes-skincare-600nw-2667635759.jpg"
             alt="Skincare"
             class="skincare-img">
    </div>

    <div class="card">
        <h3>📊 Ringkasan Sistem</h3>
        <p>
            Dashboard ini dirancang untuk membantu pengelolaan data toko skincare
            secara terstruktur dan efisien.
        </p>

        <ul>
            <li>🧴 Manajemen Produk Skincare</li>
            <li>👥 Data Pelanggan</li>
            <li>💳 Proses & Status Pembayaran</li>
            <li>🧾 Data Transaksi Penjualan</li>
            <li>📄 Detail Transaksi Pembelian</li>
        </ul>
    </div>

</div>

</body>
</html>
