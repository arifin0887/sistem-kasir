<?php
$koneksi = new mysqli("localhost", "root", "", "kasir");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$query = $koneksi->query("SELECT * FROM produk ORDER BY id ASC");
?>

<!-- ======= Main Content ======= -->

<section class="section">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Data Stok Produk</h5>

      <!-- Table with stripped rows -->
      <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Menu</th>
            <th scope="col">Stok Tersedia</th>
            
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = $query->fetch_assoc()) {
          ?>
            <tr>
              <th scope="row"><?= $no++; ?></th>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><?= htmlspecialchars($row['stok']); ?></td>
              
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <!-- End Table with stripped rows -->

    </div>
  </div>
</section>
