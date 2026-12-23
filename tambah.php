<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama      = $_POST["nama"];
    $deskripsi = $_POST["deskripsi"];
    $image     = $_POST["image"];
    $connection = mysqli_connect("localhost", "root", "", "db_toko");
    $query = "INSERT INTO products (nama, deskripsi, image)
              VALUES ('$nama', '$deskripsi', '$image')";

    mysqli_query($connection, $query);
    mysqli_close($connection);
    header("Location: index.php#produk");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk — Profilku</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="style/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">Profilku</a>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php#beranda">Beranda</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- FORM TAMBAH PRODUK -->
    <main class="flex-grow-1 section-produk py-5">
        <div class="container">
            <h2 class="judul-section mb-4">Tambah Produk</h2>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-custom">
                        <div class="card-body p-4">

                            <form method="post">
                                <div class="mb-3">
                                    <label class="form-label-custom">Nama Produk</label>
                                    <input type="text" name="nama" class="form-control"
                                        placeholder="Contoh: Es Teh Manis" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-custom">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="3"
                                        placeholder="Contoh: Es teh manis segar" required></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label-custom">Alamat Gambar (URL)</label>
                                    <input type="text" name="image" class="form-control"
                                        placeholder="Contoh: https://.../es-teh.jpg" required>
                                </div>

                                <button type="submit" class="btn btn-wa w-100">Simpan Produk</button>
                                <a href="index.php#produk" class="btn btn-batal w-100 mt-2">Batal</a>
                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer-custom py-4 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; 2026 Profilku. Dibuat dengan HTML, CSS, Bootstrap 5, PHP, dan MySQL.</p>
        </div>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>