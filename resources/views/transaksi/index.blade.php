<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>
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
                <li class="nav-item"><a class="nav-link active" href="/transaksi">Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="/pembayaran">Pembayaran</a></li>
                <li class="nav-item"><a class="nav-link" href="/detail_transaksi">Detail Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <div class="card shadow-sm">
        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background:#F472B6;">
            <h4 class="m-0">Daftar Transaksi</h4>
            <a href="/transaksi/create" class="btn btn-light btn-sm">Tambah Transaksi</a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead style="background:#FCE7F3;">
                    <tr style="color:#9D174D;">
                        <th>ID Transaksi</th>
                        <th>Tanggal Transaksi</th>
                        <th>ID Pelanggan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($transaksi as $t)
                    <tr>
                        <td>{{ $t->id_transaksi }}</td>
                        <td>{{ $t->tgl_transaksi }}</td>
                        <td>{{ $t->id_pelanggan }}</td>

                        <td>
                            <a href="/transaksi/{{ $t->id_transaksi }}/edit" 
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/transaksi/{{ $t->id_transaksi }}" 
                                method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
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
