<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu Digital Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h3>Buku Tamu Digital Sekolah</h3>
                </div>

                <div class="card-body">

                    <form action="simpan.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Instansi</label>
                            <input type="text" name="instansi" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tujuan Kedatangan</label>
                            <textarea name="tujuan" rows="4" class="form-control" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Simpan Data
                        </button>

                        <a href="daftar_tamu.php" class="btn btn-primary">
                            Lihat Daftar Tamu
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>