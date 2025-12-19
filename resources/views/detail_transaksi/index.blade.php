<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background:#EC4899;">
    <div class="container">
        <a class="navbar-brand" href="#">Skincare Store</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="/pelanggan">Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link" href="/transaksi">Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="/pembayaran">Pembayaran</a></li>
                <li class="nav-item"><a class="nav-link active" href="/detail_transaksi">Detail Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <div class="card shadow-sm">
        <div class="card-header text-white d-flex justify-content-between align-items-center"
     style="background:#F472B6;">
    <h4 class="m-0">Detail Transaksi</h4>
    <a href="/detail_transaksi/create" class="btn btn-light btn-sm">
        Tambah Detail Transaksi
    </a>
</div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead style="background:#FCE7F3;">
                    <tr style="color:#9D174D;">
                        <th>ID Transaksi</th>
                        <th>Kode Produk</th>
                        <th>Jumlah Beli</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detail as $d)
                    <tr>
                        <td>{{ $d->id_transaksi }}</td>
                        <td>{{ $d->kode_produk }}</td>
                        <td>{{ $d->jumlah_beli }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
