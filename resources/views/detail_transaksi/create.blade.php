<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Detail Transaksi</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fff0f5;
            padding: 40px;
        }

        .card {
            max-width: 400px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #d63384;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            color: #555;
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #f3b6d4;
            outline: none;
            font-family: inherit;
        }

        input:focus {
            border-color: #d63384;
            box-shadow: 0 0 5px rgba(214,51,132,0.3);
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background-color: #f8a1c4;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #d63384;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Tambah Detail Transaksi</h2>

    <form action="/detail-transaksi" method="POST">
        @csrf

        <label>ID Transaksi</label>
        <input type="number" name="id_transaksi" placeholder="Contoh: 1">

        <label>Kode Produk</label>
        <input type="text" name="kode_produk" placeholder="Contoh: PRD001">

        <label>Jumlah Beli</label>
        <input type="number" name="jumlah_beli" placeholder="Contoh: 2" min="1">

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>
