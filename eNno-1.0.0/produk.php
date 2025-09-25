<?php
// Matikan error reporting sementara untuk menghindari output error
error_reporting(0);

// koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "kasir");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Fungsi Tambah Produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori_id = $_POST['kategori_id'];

    $query = $koneksi->prepare("INSERT INTO produk (nama, harga, stok, kategori_id) VALUES (?, ?, ?, ?)");
    $query->bind_param("ssss", $nama, $harga, $stok, $kategori_id);
    $query->execute();

    header("Location: index.php?page=produk");
    exit();  
}

// Fungsi Edit Produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori_id = $_POST['kategori_id'];

    $query = $koneksi->prepare("UPDATE produk SET nama=?, harga=?, stok=?, kategori_id=? WHERE id=?");
    $query->bind_param("sssss", $nama, $harga, $stok, $kategori_id, $id);
    $query->execute();

    header("Location: index.php?page=produk&success=edit");
    exit();
}

// Fungsi Hapus Produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    $query = $koneksi->prepare("DELETE FROM produk WHERE id=?");
    $query->bind_param("s", $id);
    $query->execute();

    header("Location: index.php?page=produk&success=hapus");
    exit();
}
?>

<!-- ======= Main Content ======= -->
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Daftar Menu</h5>
                        <p>Kelola menu makanan, minuman, dan snack yang tersedia</p>

                        <!-- Success Alert -->
                        <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php 
                            switch($_GET['success']) {
                                case 'tambah': echo "Produk berhasil ditambahkan!"; break;
                                case 'edit': echo "Produk berhasil diperbarui!"; break;
                                case 'hapus': echo "Produk berhasil dihapus!"; break;
                            }
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Button to Add New Product -->
                        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahProdukModal">
                            <i class="bi bi-plus-circle"></i> Tambah Menu
                        </button>

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Menu</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Stok</th>
                                        <th scope="col">Kategori</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $query = $koneksi->query("SELECT * FROM produk ORDER BY id ASC");
                                    while ($row = $query->fetch_assoc()) {
                                        // Konversi kategori_id ke nama kategori
                                        $kategori = '';
                                        if ($row['kategori_id'] == 1) {
                                            $kategori = '<span class="badge border-primary border-3 text-success">Makanan</span>';
                                        } elseif ($row['kategori_id'] == 2) {
                                            $kategori = '<span class="badge border-primary border-1 text-primary">Minuman</span>';
                                        } elseif ($row['kategori_id'] == 3) {
                                            $kategori = '<span class="badge border-primary border-1 text-warning">Snack</span>';
                                        } else {
                                            $kategori = '<span class="badge bg-secondary">Lainnya</span>';
                                        }
                                    ?>
                                        <tr>
                                            <th scope="row"><?= $no++; ?></th>
                                            <td><?= htmlspecialchars($row['nama']); ?></td>
                                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                            <td><?= $row['stok']; ?></td>
                                            <td><?= $kategori; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProdukModal<?= $row['id']; ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailProdukModal<?= $row['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                
                                            </td>
                                        </tr>

                                        <!-- Modal Edit Produk -->
                                        <div class="modal fade" id="editProdukModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="editProdukModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title" id="editProdukModalLabel<?= $row['id']; ?>">Edit Menu</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form method="POST" class="row g-3">
                                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                            <div class="col-md-12">
                                                                <label for="nama<?= $row['id']; ?>" class="form-label">Nama Menu</label>
                                                                <input type="text" class="form-control" id="nama<?= $row['id']; ?>" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
                                                            </div>

                                                            <div class="row g-2">
                                                                <div class="col-md-6">
                                                                    <label for="harga<?= $row['id']; ?>" class="form-label">Harga</label>
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="number" class="form-control" id="harga<?= $row['id']; ?>" name="harga" value="<?= $row['harga']; ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="stok<?= $row['id']; ?>" class="form-label">Stok Tersedia</label>
                                                                    <input type="number" class="form-control" id="stok<?= $row['id']; ?>" name="stok" value="<?= $row['stok']; ?>" required>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="col-md-12">
                                                                <label for="kategori_id<?= $row['id']; ?>" class="form-label">Kategori</label>
                                                                <select class="form-select" id="kategori_id<?= $row['id']; ?>" name="kategori_id" required>
                                                                    <option value="1" <?= $row['kategori_id'] == 1 ? 'selected' : ''; ?>>Makanan</option>
                                                                    <option value="2" <?= $row['kategori_id'] == 2 ? 'selected' : ''; ?>>Minuman</option>
                                                                    <option value="3" <?= $row['kategori_id'] == 3 ? 'selected' : ''; ?>>Snack</option>
                                                                </select>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" name="edit" class="btn btn-primary">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Modal Edit Produk -->

                                         <!-- Modal Detail Produk -->
                                        <div class="modal fade" id="detailProdukModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="detailProdukModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title" id="detailProdukModalLabel<?= $row['id']; ?>">Detail Menu</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <ul class="list-group">
                                                            <li class="list-group-item"><strong>Nama Menu:</strong> <?= htmlspecialchars($row['nama']); ?></li>
                                                            <li class="list-group-item"><strong>Harga:</strong> Rp <?= number_format($row['harga'], 0, ',', '.'); ?></li>
                                                            <li class="list-group-item"><strong>Stok:</strong> <?= $row['stok']; ?></li>
                                                            <li class="list-group-item"><strong>Kategori:</strong> <?= strip_tags($kategori); ?></li>
                                                        </ul>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>                                             
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Modal Detail Produk -->
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="tambahProdukModal" tabindex="-1" aria-labelledby="tambahProdukModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tambahProdukModalLabel">Tambah Menu Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form Tambah Produk -->
                    <form method="POST" class="row g-3">
                        <div class="col-md-12">
                            <label for="nama" class="form-label">Nama Menu</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nasi Goreng" required>
                        </div>
                        <div class="col-md-6">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" placeholder="15000" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="stok" class="form-label">Stok Tersedia</label>
                            <input type="number" class="form-control" id="stok" name="stok" placeholder="10" required>
                        </div>
                        <div class="col-md-12">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori_id" name="kategori_id" required>
                                <option value="" selected disabled>---Pilih Kategori---</option>
                                <option value="1">Makanan</option>
                                <option value="2">Minuman</option>
                                <option value="3">Snack</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="tambah" class="btn btn-primary">Simpan Menu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal Tambah Produk -->

</main><!-- End #main -->

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/simple-datatables/simple-datatables.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>

<script>
// Konfirmasi sebelum menghapus
function confirmDelete(id) {
    currentId = id;
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Hapus Menu Restoran Anda!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Proses penghapusan
            fetch(`delete.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire(
                            'Terhapus!',
                            'Menu telah dihapus.',
                            'success'
                        ).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire(
                            'Gagal!',
                            data.message,
                            'error'
                        );
                    }
                })
                .catch(error => {
                    Swal.fire(
                        'Error!',
                        'Terjadi kesalahan saat menghapus.',
                        'error'
                    );
                    console.error('Error:', error);
                });
        }
    });
}
</script>