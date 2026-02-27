<?php
include "koneksi.php";

// Deklarasi variabel
$nama = "";
$harga = "";
$deskripsi = "";
$kategori = "";
$pesan = "";

// ================= TAMBAH PRODUK =================
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];

    if ($nama == "" || $harga == "" || $deskripsi == "" || $kategori == "") {
        $pesan = "Semua field harus diisi!";
    } elseif (!is_numeric($harga)) {
        $pesan = "Harga harus berupa angka!";
    } else {

        $query = "INSERT INTO products (nama_produk, harga, deskripsi, kategori)
                  VALUES ('$nama', '$harga', '$deskripsi', '$kategori')";

        if (mysqli_query($conn, $query)) {
            $pesan = "Produk berhasil ditambahkan!";
            $nama = $harga = $deskripsi = $kategori = "";
        } else {
            $pesan = "Gagal menambahkan produk!";
        }
    }
}

// ================= FILTER PRODUK =================
$filter_kategori = "";

if (isset($_GET['filter'])) {
    $filter_kategori = $_GET['kategori'];
}

if ($filter_kategori != "") {
    $ambilProduk = mysqli_query($conn, "SELECT * FROM products WHERE kategori='$filter_kategori'");
} else {
    $ambilProduk = mysqli_query($conn, "SELECT * FROM products");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4 text-center">Manajemen Produk</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?php echo $pesan; ?>
        </div>
    <?php endif; ?>

    <!-- ================= FORM TAMBAH PRODUK ================= -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Tambah Produk
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $nama; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="text" name="harga" class="form-control" value="<?php echo $harga; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Pakaian">Pakaian</option>
                        <option value="Makanan">Makanan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"><?php echo $deskripsi; ?></textarea>
                </div>

                <button type="submit" name="submit" class="btn btn-success">
                    Simpan
                </button>
            </form>
        </div>
    </div>

    <!-- ================= FILTER ================= -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            Filter Produk
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Pakaian">Pakaian</option>
                        <option value="Makanan">Makanan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="filter" class="btn btn-primary">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= TABEL PRODUK ================= -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Daftar Produk
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($ambilProduk)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama_produk']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['kategori']; ?></td>
                        <td><?php echo $row['deskripsi']; ?></td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>