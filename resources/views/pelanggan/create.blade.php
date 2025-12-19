<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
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

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #f3b6d4;
            outline: none;
            font-family: inherit;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        input:focus, textarea:focus {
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
    <h2>Tambah Pelanggan</h2>

    <form action="/pelanggan" method="POST">
        @csrf

        <label>Nama Pelanggan</label>
        <input type="text" name="nama" placeholder="Nama pelanggan">

        <label>Alamat</label>
        <textarea name="alamat" placeholder="Alamat lengkap"></textarea>

        <label>Nomor HP</label>
        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx">

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>
