<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php
require_once "koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$produkList = $pdo->query("SELECT produk.*, kategori.nama as kategori_nama FROM produk JOIN kategori ON produk.kategori_id = kategori.id")->fetchAll(PDO::FETCH_ASSOC);
$kategoriList = $pdo->query("SELECT * FROM kategori")->fetchAll(PDO::FETCH_ASSOC);

// DEBUG LOG
error_log("Data POST: " . print_r($_POST, true));
error_log("SESSION: " . print_r($_SESSION, true));

if (isset($_POST['saveTransaksi'])) {
    if (!isset($_POST['grandTotal'], $_POST['amountPaid'], $_POST['cart'], $_POST['tanggalTransaksi'], $_POST['customerName'], $_POST['transaksiId'])) {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Data transaksi tidak lengkap'
                });
              </script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $tanggal = date('Y-m-d H:i:s', strtotime(str_replace('T', ' ', $_POST['tanggalTransaksi'])));
    $total = (float) $_POST['grandTotal'];
    $bayar = (float) $_POST['amountPaid'];
    $kembalian = $bayar - $total;
    $status = 'selesai';

    $cart = json_decode($_POST['cart'], true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($cart)) {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Format keranjang tidak valid.'
                });
              </script>";
        exit;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO transaksi (user_id, tanggal, total, bayar, kembalian, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $tanggal, $total, $bayar, $kembalian, $status]);
        $transaksi_id = $pdo->lastInsertId();

        $detailStmt = $pdo->prepare("INSERT INTO detail_transaksi (transaksi_id, produk_id, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        
        foreach ($cart as $item) {
    $subtotal = $item['harga'] * $item['qty'];

    // Simpan ke tabel detail_transaksi
    $detailStmt->execute([
        $transaksi_id,
        $item['id'],
        $item['qty'],
        $subtotal
    ]);

    // Kurangi stok produk
    $updateStok = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?");
    $updateStok->execute([$item['qty'], $item['id'], $item['qty']]);

    // Jika stok tidak cukup (update gagal), rollback dan beri error
    if ($updateStok->rowCount() === 0) {
        $pdo->rollBack();
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Stok tidak mencukupi untuk produk: " . htmlspecialchars($item['nama']) . "'
            });
        </script>";
        exit;
    }
}
        $pdo->commit();

        echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Transaksi berhasil disimpan',
                        showConfirmButton: true
                    }).then(() => {
                        window.location.href = 'indexx.php?page=kasir';
                    });
                </script>";
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("PDO Error: " . $e->getMessage());
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan: " . addslashes($e->getMessage()) . "'
                });
              </script>";
    }
    exit;
}
?>

<!-- Transaksi Header -->
<section class="section">
  <div class="row gx-4">

    <!-- Daftar Menu -->
    <div class="col-lg-8">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
          <span class="h5 mb-0"><i class="bi bi-menu-up me-2"></i>Daftar Menu</span>
          <div class="d-flex align-items-center">
            <!-- Filter Kategori -->
            <select id="filterKategori" class="form-select form-select-sm me-2" style="width: 150px;">
              <option value="all">Semua Kategori</option>
              <?php foreach($kategoriList as $kat): ?>
                <option value="<?= htmlspecialchars($kat['nama']) ?>"><?= htmlspecialchars($kat['nama']) ?></option>
              <?php endforeach; ?>
            </select>
            <!-- Pencarian Menu -->
            <div class="input-group input-group-sm" style="width: 200px;">
              <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
              <input type="text" id="searchMenu" class="form-control" placeholder="Cari menu...">
            </div>
          </div>
        </div>
        <div class="card-body p-3">
          <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-4 g-3" id="menuContainer">
            <?php foreach($produkList as $row): ?>
            <?php $stok = (int)$row['stok']; ?>
            <div class="col menu-item" data-kategori="<?= htmlspecialchars($row['kategori_nama']) ?>">
              <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                <div class="card-body p-2 text-center">
                  <h6 class="card-title mb-1 fw-bold"><?= htmlspecialchars($row['nama']) ?></h6>
                  <small class="text-muted d-block mb-1"><?= htmlspecialchars($row['kategori_nama']) ?></small>
                  <p class="text-success fw-bold mb-1">Rp<?= number_format($row['harga'], 0, ',', '.') ?></p>
                  <small class="text-secondary d-block mb-2">Stok: <?= $stok ?></small>
                  <button class="btn btn-primary btn-sm w-100 add-to-cart py-1"
                          data-id="<?= $row['id'] ?>"
                          data-nama="<?= htmlspecialchars($row['nama']) ?>"
                          data-harga="<?= $row['harga'] ?>"
                          <?= $stok < 1 ? 'disabled' : '' ?>>
                    <i class="bi bi-cart-plus me-1"></i> Tambah
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Keranjang -->
    <div class="col-lg-4">
      <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
          <span class="h5 mb-0"><i class="bi bi-cart3 me-2"></i>Keranjang</span>
          <button id="clearCart" class="btn btn-sm btn-outline-light">
            <i class="bi bi-trash"></i> Kosongkan
          </button>
        </div>
        <div class="card-body p-3">
          <form id="formTransaksi" method="POST">
            <input type="hidden" name="cart" id="cartData">
        
            <div class="mb-3">
              <label for="transaksiId" class="form-label small fw-bold">No. Transaksi</label>
              <input type="text" id="transaksiId" name="transaksiId" class="form-control form-control-sm" 
                     value="FG-<?= date('YmdHis') ?>"/>
            </div>
            <div class="mb-3">
              <label for="customerName" class="form-label small fw-bold">Nama Pelanggan</label>
              <input type="text" id="customerName" name="customerName" class="form-control form-control-sm" 
                     placeholder="Nama pelanggan" required>
            </div>
            <div class="mb-3">
              <label for="tanggalTransaksi" class="form-label small fw-bold">Tanggal</label>
              <input type="hidden date-local" id="tanggalTransaksi" name="tanggalTransaksi" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>
            
            <div class="table-responsive mb-3" style="max-height: 250px; overflow-y: auto;">
              <table class="table table-sm mb-0">
                <thead class="sticky-top bg-light">
                  <tr>
                    <th width="5%">#</th>
                    <th width="45%">Menu</th>
                    <th width="20%" name="jumlah">Qty</th>
                    <th width="20%">Subtotal</th>
                    <th width="10%"></th>
                  </tr>
                </thead>
                <tbody id="cartBody" class="border-top-0"></tbody>
              </table>
            </div>
            
            <div class="border-top pt-2 mb-2">
              <div class="d-flex justify-content-between">
                <span class="small">Sub Total:</span>
                <span class="fw-bold">Rp <span id="subTotal">0</span></span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="small">Diskon:</span>
                <div class="input-group input-group-sm" style="width: 100px;">
                  <input type="number" id="diskon" name="diskon" class="form-control text-end" value="0" min="0" max="100">
                  <span class="input-group-text">%</span>
                </div>
              </div>
            </div>

            <!-- Payment Input Section -->
            <div class="mb-3">
              <label for="amountPaid" class="form-label small fw-bold">Jumlah Bayar</label>
              <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" id="amountPaid" name="amountPaid" class="form-control" placeholder="Masukkan jumlah bayar" min="0" required>
              </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center fs-5 fw-bold mb-3 py-2 border-top border-bottom">
              <span>Kembalian:</span>
              <span class="text-success">Rp <span id="changeAmount">0</span></span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center fs-5 fw-bold mb-3 py-2 border-top border-bottom">
              <span>TOTAL:</span>
              <input type="hidden" id="grandTotalInput" name="grandTotal" value="0">
              <span class="text-primary">Rp <span id="grandTotal">0</span></span>
            </div>
            
            <div class="d-grid gap-2">
              <button type="submit" name="saveTransaksi" id="saveTransaksi" class="btn btn-success py-2">
                <i class="bi bi-save me-2"></i> Simpan Transaksi
              </button>
              <button type="button" id="printStruk" class="btn btn-outline-primary py-2">
                <i class="bi bi-printer me-2"></i> Cetak Struk
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
</section>

<!-- Struk Cetak -->
<div id="receipt" class="d-none">
  <div class="receipt-container p-3" style="width: 280px; font-family: 'Courier New', monospace;">
    <div class="text-center mb-2">
      <h4 class="mb-0 fw-bold">CAFE KITA</h4>
      <p class="small mb-1">Jl. Magelang-Kopeng KM. 11,5, Kabupaten Magelang</p>
      <p class="small mb-1">Telp: 0812-3456-7890</p>
    </div>
    
    <div class="border-top border-bottom py-2 my-2">
      <div class="d-flex justify-content-between small">
        <span>Tanggal:</span>
        <span id="rDate"></span>
      </div>
      <div class="d-flex justify-content-between small">
        <span>Jam:</span>
        <span id="rTime"></span>
      </div>
      <div class="d-flex justify-content-between small">
        <span>No. Trans:</span>
        <span id="rTrans"></span>
      </div>
      <div class="d-flex justify-content-between small">
        <span>Pelanggan:</span>
        <span id="rCust"></span>
      </div>
    </div>
    
    <table class="table table-borderless mb-2" style="font-size: 12px;">
      <thead>
        <tr class="border-bottom border-top border-dark">
          <th class="ps-0">ITEM</th>
          <th class="text-end">QTY</th>
          <th class="text-end pe-0">SUB</th>
        </tr>
      </thead>
      <tbody id="rItems"></tbody>
    </table>
    
    <div class="border-top border-bottom py-2 my-2">
      <div class="d-flex justify-content-between">
        <span>Subtotal:</span>
        <span>Rp<span id="rSub"></span></span>
      </div>
      <div class="d-flex justify-content-between">
        <span>Diskon:</span>
        <span><span id="rDisc"></span>%</span>
      </div>
      <div class="d-flex justify-content-between fw-bold">
        <span>TOTAL:</span>
        <span>Rp<span id="rGrand"></span></span>
      </div>
      <!-- Tambahan informasi pembayaran -->
      <div class="d-flex justify-content-between">
        <span>Bayar:</span>
        <span>Rp<span id="rBayar"></span></span>
      </div>
      <div class="d-flex justify-content-between fw-bold">
        <span>Kembali:</span>
        <span>Rp<span id="rKembali"></span></span>
      </div>
    </div>
    
    <div class="text-center mt-3">
      <p class="mb-1">Terima kasih atas kunjungan Anda</p>
      <p class="small mb-0">Barang yang sudah dibeli tidak dapat dikembalikan</p>
    </div>
  </div>
</div>

<style>
/* General Styling */
.hover-shadow {
  transition: transform 0.2s, box-shadow 0.2s;
}
.hover-shadow:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
}
.sticky-top {
  position: sticky;
  top: 0;
  z-index: 1;
}

/* Print Styles */
@media print {
  body * {
    visibility: hidden;
  }
  #receipt, #receipt * {
    visibility: visible;
  }
  #receipt {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: white;
    padding: 20px;
    margin: 0;
    display: flex !important;
    justify-content: center;
    align-items: center;
  }
  .receipt-container {
    width: 280px !important;
    border: 1px dashed #ccc;
    padding: 15px !important;
  }
}

/* Scrollbar styling */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}
::-webkit-scrollbar-track {
  background: #f1f1f1;
}
::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>

<script>
  let cart = [];

  document.getElementById('cartData').value = JSON.stringify(cart);

  function renderCart() {
    const tbody = document.getElementById('cartBody');
    tbody.innerHTML = '';

    let subTotal = 0;

    cart.forEach((item, index) => {
      const subtotal = item.harga * item.qty;
      subTotal += subtotal;

      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${index + 1}</td>
        <td>${item.nama}</td>
        <td>
          <input type="number" class="form-control form-control-sm text-end qty-input" data-id="${item.id}" value="${item.qty}" min="1">
        </td>
        <td class="text-end">Rp${subtotal.toLocaleString('id-ID')}</td>
        <td>
          <button class="btn btn-sm btn-danger btn-remove" data-id="${item.id}">
            <i class="bi bi-x"></i>
          </button>
        </td>
      `;
      tbody.appendChild(row);
    });

    document.getElementById('subTotal').innerText = subTotal.toLocaleString('id-ID');
    updateGrandTotal();
    document.getElementById('cartData').value = JSON.stringify(cart);
  }

  document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const nama = btn.dataset.nama;
      const harga = parseFloat(btn.dataset.harga);

      const existing = cart.find(item => item.id === id);
      if (existing) {
        existing.qty++;
      } else {
        cart.push({ id, nama, harga, qty: 1 });
      }

      renderCart();
    });
  });

  document.getElementById('cartBody').addEventListener('input', e => {
    if (e.target.classList.contains('qty-input')) {
      const id = e.target.dataset.id;
      const qty = parseInt(e.target.value);
      const item = cart.find(i => i.id === id);
      if (item && qty > 0) {
        item.qty = qty;
        renderCart();
      }
    }
  });

  document.getElementById('cartBody').addEventListener('click', e => {
    if (e.target.closest('.btn-remove')) {
      const id = e.target.closest('.btn-remove').dataset.id;
      cart = cart.filter(item => item.id !== id);
      renderCart();
    }
  });

  document.getElementById('clearCart').addEventListener('click', () => {
    if (confirm("Yakin ingin mengosongkan keranjang?")) {
      cart = [];
      renderCart();
    }
  });

  document.getElementById('diskon').addEventListener('input', updateGrandTotal);
  document.getElementById('amountPaid').addEventListener('input', updateGrandTotal);

  function calculateChange() {
    const grandTotal = parseFloat(document.getElementById('grandTotalInput').value) || 0;
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const change = amountPaid - grandTotal;
    
    document.getElementById('changeAmount').innerText = change >= 0 ? change.toLocaleString('id-ID') : '0';
    document.getElementById('saveTransaksi').disabled = change < 0;
  }

  function updateGrandTotal() {
    const diskon = parseFloat(document.getElementById('diskon').value) || 0;
    const subTotal = cart.reduce((acc, item) => acc + item.harga * item.qty, 0);
    const grandTotal = subTotal - (subTotal * diskon / 100);
    document.getElementById('grandTotal').innerText = grandTotal.toLocaleString('id-ID');
    document.getElementById('grandTotalInput').value = grandTotal;

    calculateChange(); // Panggil hitung kembalian juga
  }

  function fillReceipt() {
    const now = new Date();
    const transDate = document.getElementById('tanggalTransaksi').value || now.toISOString().slice(0, 16);

    document.getElementById('rDate').innerText = transDate.split('T')[0];
    document.getElementById('rTime').innerText = transDate.split('T')[1]?.substring(0, 5) || '-';
    document.getElementById('rCust').innerText = document.getElementById('customerName').value || '-';
    document.getElementById('rTrans').innerText = document.getElementById('transaksiId').value;

    const rItems = document.getElementById('rItems');
    rItems.innerHTML = '';
    cart.forEach(item => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="ps-0">${item.nama}</td>
        <td class="text-end">${item.qty}</td>
        <td class="text-end pe-0">Rp${(item.harga * item.qty).toLocaleString('id-ID')}</td>
      `;
      rItems.appendChild(tr);
    });

    document.getElementById('rSub').innerText = document.getElementById('subTotal').innerText;
    document.getElementById('rDisc').innerText = document.getElementById('diskon').value || '0';
    document.getElementById('rGrand').innerText = document.getElementById('grandTotal').innerText;

    const bayar = document.getElementById('amountPaid').value;
    document.getElementById('rBayar').innerText = bayar ? parseFloat(bayar).toLocaleString('id-ID') : document.getElementById('grandTotal').innerText;
    document.getElementById('rKembali').innerText = document.getElementById('changeAmount').innerText;
  }

  document.getElementById('printStruk').addEventListener('click', () => {
    fillReceipt();
    window.print();
  });

  function filterMenu() {
    const cat = document.getElementById('filterKategori').value.toLowerCase();
    const keyword = document.getElementById('searchMenu').value.toLowerCase();

    document.querySelectorAll('.menu-item').forEach(item => {
      const nama = item.querySelector('.card-title').innerText.toLowerCase();
      const kategori = item.getAttribute('data-kategori').toLowerCase();
      const matchCategory = cat === 'all' || kategori.includes(cat);
      const matchKeyword = nama.includes(keyword);
      item.style.display = (matchCategory && matchKeyword) ? 'block' : 'none';
    });
  }

  document.getElementById('searchMenu').addEventListener('input', filterMenu);
  document.getElementById('filterKategori').addEventListener('change', filterMenu);

  document.getElementById('formTransaksi').addEventListener('submit', function (e) {
    if (cart.length === 0) {
      e.preventDefault();
      Swal.fire('Error', 'Keranjang belanja kosong', 'error');
      return;
    }

    document.getElementById('grandTotalInput').value =
      parseFloat(document.getElementById('grandTotal').textContent.replace(/[^\d]/g, '') || 0).toFixed(2);
    document.getElementById('cartData').value = JSON.stringify(cart);
  });

  // Init cart
  renderCart();
</script>