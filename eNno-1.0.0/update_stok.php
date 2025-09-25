<?php
$koneksi = new mysqli("localhost", "root", "", "kasir");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Cek apakah id produk ada di URL
if (isset($_GET['id'])) {
    $id_produk = $_GET['id'];

    // Ambil data produk dari database
    $query = $koneksi->query("SELECT * FROM produk WHERE id = $id_produk");
    $produk = $query->fetch_assoc();

    // Cek jika produk ditemukan
    if ($produk) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jumlah_beli = $_POST['jumlah_beli'];

            // Pastikan stok mencukupi
            if ($produk['stok'] >= $jumlah_beli) {
                // Kurangi stok
                $new_stok = $produk['stok'] - $jumlah_beli;
                $koneksi->query("UPDATE produk SET stok = $new_stok WHERE id = $id_produk");

                echo "<script>alert('Stok berhasil diperbarui!'); window.location.href = 'index.php?page=stok';</script>";
            } else {
                echo "<script>alert('Stok tidak mencukupi!');</script>";
            }
        }
    } else {
        echo "<script>alert('Produk tidak ditemukan!'); window.location.href = 'index.php?page=stok';</script>";
    }
} else {
    echo "<script>alert('ID produk tidak valid!'); window.location.href = 'sindex.php?page=stok';</script>";
}
?>

<!-- Formulir Update Stok -->
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Update Stok Produk</h5>

    <form method="POST">
      <div class="mb-3">
        <label for="produk" class="form-label">Menu</label>
        <input type="text" class="form-control" id="produk" value="<?= htmlspecialchars($produk['nama']); ?>" readonly>
      </div>
      <div class="mb-3">
        <label for="stok" class="form-label">Stok Tersedia</label>
        <input type="number" class="form-control" id="stok" value="<?= htmlspecialchars($produk['stok']); ?>" readonly>
      </div>
      <div class="mb-3">
        <label for="jumlah_beli" class="form-label">Jumlah Pembelian</label>
        <input type="number" class="form-control" id="jumlah_beli" name="jumlah_beli" required min="1" max="<?= htmlspecialchars($produk['stok']); ?>">
      </div>
      <button type="submit" class="btn btn-primary">Update Stok</button>
    </form>
  </div>
</div>
