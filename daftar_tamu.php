<?php
include 'koneksi.php';

$cari = "";

if(isset($_GET['cari']))
{
    $cari = $_GET['cari'];

    $query = mysqli_query($conn,
    "SELECT * FROM buku_tamu
     WHERE nama LIKE '%$cari%'
     OR instansi LIKE '%$cari%'
     ORDER BY id DESC");
}
else
{
    $query = mysqli_query($conn,
    "SELECT * FROM buku_tamu
     ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tamu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Daftar Tamu Sekolah</h3>
        </div>

        <div class="card-body">

            <form method="GET" class="row mb-3">

                <div class="col-md-10">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari nama atau instansi..."
                           value="<?= $cari ?>">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>

            </form>

            <table class="table table-striped table-hover table-bordered">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>Tujuan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $no=1;

                while($data=mysqli_fetch_array($query))
                {
                ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['instansi'] ?></td>
                    <td><?= $data['tujuan'] ?></td>
                    <td><?= $data['tanggal'] ?></td>
                    <td><?= $data['waktu'] ?></td>
                </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

            <a href="index.php" class="btn btn-secondary">
                Kembali ke Form
            </a>

        </div>

    </div>

</div>

</body>
</html>