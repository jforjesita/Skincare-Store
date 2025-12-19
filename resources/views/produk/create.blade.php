<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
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
    <h2>Tambah Produk</h2>

    <form action="/produk" method="POST">
        @csrf

        <label>Kode Produk</label>
        <input type="text" name="kode_produk" placeholder="PRD001">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" placeholder="Nama produk">

        <label>Harga (Rp)</label>
        <input type="text" name="harga" id="harga" placeholder="34.000">

        <label>Stok</label>
        <input type="number" name="stok" placeholder="10">

        <button type="submit">Simpan</button>
    </form>
</div>

<script>
    const hargaInput = document.getElementById('harga');

    hargaInput.addEventListener('input', function () {
        let value = this.value.replace(/\D/g, '');
        this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
</script>

</body>
</html>
