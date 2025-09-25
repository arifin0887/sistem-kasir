<?php
$koneksi = new mysqli("localhost", "root", "", "kasir");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>

<!-- ======= Main Content ======= -->
  <section class="section">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Data Transaksi Penjualan</h5>

        <!-- Table with stripped rows -->
        <table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">ID Kasir</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Total</th>
              <th scope="col">Bayar</th>
              <th scope="col">Kembalian</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $query = $koneksi->query("SELECT * FROM transaksi ORDER BY tanggal DESC");
            while ($row = $query->fetch_assoc()) {
            ?>
              <tr>
                <th scope="row"><?= $no++; ?></th>
                <td><?= htmlspecialchars($row['user_id']); ?></td>
                <td><?= htmlspecialchars($row['tanggal']); ?></td>
                <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($row['bayar'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($row['kembalian'], 0, ',', '.'); ?></td>
                <td>
                  <?php if ($row['status'] == 'selesai') { ?>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Lunas</span>
                  <?php } else { ?>
                    <span class="badge bg-warning text-dark">Belum </span>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
        <!-- End Table with stripped rows -->

      </div>
    </div>
  </section>
