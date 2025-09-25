<?php
$koneksi = new mysqli("localhost", "root", "", "kasir");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Pagination
$limit = 10;
$page = isset($_GET['page_num']) ? (int) $_GET['page_num'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// Total data
$total_result = $koneksi->query("SELECT COUNT(*) as total FROM detail_transaksi");
$total_row = $total_result->fetch_assoc();
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

// Query dengan limit
$query = "SELECT dt.id, dt.transaksi_id, dt.produk_id, dt.jumlah, dt.subtotal, p.nama AS nama
          FROM detail_transaksi dt
          JOIN produk p ON dt.produk_id = p.id
          ORDER BY dt.transaksi_id ASC
          LIMIT $start, $limit";
$result = $koneksi->query($query);
?>

<!-- ======= Main Content ======= -->
<style>
  @media print {
    .pagetitle, .breadcrumb, .btn-primary, .pagination {
      display: none;
    }
  }
</style>

<section class="section">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Data Laporan Penjualan</h5>

      <!-- Tombol Print -->
      <button class="btn btn-primary mb-3" onclick="window.print();">Cetak Laporan</button>

      <!-- Table with stripped rows -->
      <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">ID Transaksi</th>
            <th scope="col">Nama Produk</th>
            <th scope="col">Jumlah</th>
            <th scope="col">Sub Total</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = $start + 1;
          while ($row = $result->fetch_assoc()) {
          ?>
            <tr>
              <th scope="row"><?= $no++; ?></th>
              <td><?= htmlspecialchars($row['transaksi_id']); ?></td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><?= htmlspecialchars($row['jumlah']); ?></td>
              <td>Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <!-- End Table -->

      <!-- Pagination -->
      <nav>
        <ul class="pagination justify-content-center">
          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Previous">
              <span aria-hidden="true">«</span>
            </a>
          </li>
          <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
              <a class="page-link" href="?page=laporan&page_num=2"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Next">
              <span aria-hidden="true">»</span>
            </a>
          </li>
        </ul>
      </nav>
      
    </div>
  </div>
</section>

<!-- JavaScript untuk fitur cetak -->
<script>
  function printPage() {
    window.print();
  }
</script>
