<?php
ob_start();
// koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "kasir");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if (isset($_POST['updatePetugas'])) {
  $id = $_POST['id'];
  $username = $_POST['username'];
  $role = $_POST['role'];
  $password = $_POST['password'];

  if (!empty($password)) {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $koneksi->prepare("UPDATE users SET username = ?, role = ?, password = ? WHERE id = ?");
      $stmt->bind_param("sssi", $username, $role, $hashed, $id);
  } else {
      $stmt = $koneksi->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
      $stmt->bind_param("ssi", $username, $role, $id);
  }

  if ($stmt->execute()) {
      echo json_encode([
          "success" => true,
          "message" => "Data petugas berhasil diperbarui."
      ]);
  } else {
      echo json_encode([
          "success" => false,
          "message" => "Gagal update data: " . $stmt->error
      ]);
  }
  exit;
}

//tambah petugas baru
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  // Cek apakah username sudah ada
  $cek = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
  $cek->bind_param("s", $username);
  $cek->execute();
  $cek->store_result();

  if ($cek->num_rows > 0) {
    echo json_encode(["success" => "Petugas Berhasil Ditambahkan!"]);
    exit;
  }

  $query = $koneksi->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
  $query->bind_param("sss", $username, $password, $role);

  if ($query->execute()) {
    echo json_encode(["success" => true]);
  } else {
    echo json_encode(["success" => false, "message" => "Gagal menambahkan data!"]);
  }
}

ob_end_flush();
?>

<!-- ======= Main Content ======= -->
<section class="section">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Manajemen Petugas Kasir</h5>
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php?page=admin">Dashboard</a></li>
          <li class="breadcrumb-item active" aria-current="page">Petugas Kasir</li>
        </ol>
      </nav>

      <!-- Button to Add New Petugas with icon -->
      <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahPetugasModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Petugas
      </button>

      <!-- Table with hover effect and better spacing -->
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th scope="col" width="5%">#</th>
              <th scope="col">Username</th>
              <th scope="col">Role</th>
              <th scope="col" width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $query = $koneksi->query("SELECT * FROM users ORDER BY id ASC");
            while ($row = $query->fetch_assoc()) {
            ?>
              <tr>
                <th scope="row"><?= $no++; ?></th>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td>
                  <span class="badge bg-<?= $row['role'] == 'Admin' ? 'primary' : 'success' ?>">
                    <?= htmlspecialchars($row['role']); ?>
                  </span>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary btnEditPetugas" data-id="<?= $row['id'] ?>" data-username="<?= $row['username'] ?>"data-role="<?= $row['role'] ?>">
                      <i class="bi bi-pencil"></i>
                    </button>

                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailPetugasModal<?= $row['id']; ?>">
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Modal Detail Petugas -->
        <div class="modal fade" id="detailPetugasModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="detailPetugasModalLabel<?= $row['id']; ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="detailPetugasModalLabel<?= $row['id']; ?>">Detail Petugas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <ul class="list-group">
                  <li class="list-group-item"><strong>ID:</strong> <?= $row['id']; ?></li>
                  <li class="list-group-item"><strong>Username:</strong> <?= htmlspecialchars($row['username']); ?></li>
                  <li class="list-group-item">
                    <strong>Role:</strong>
                    <span class="badge bg-<?= $row['role'] == 'Admin' ? 'primary' : 'success' ?>">
                      <?= htmlspecialchars($row['role']); ?>
                    </span>
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>
        <!-- End Modal Detail Petugas -->
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Edit Modal -->
<div class="modal fade" id="editPetugasModal" tabindex="-1" aria-labelledby="editPetugasModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="formEditPetugas" method="POST">
        <div class="modal-header bg-primary text-light">
          <h5 class="modal-title" id="editPetugasModalLabel">Edit Data Petugas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editIdPetugas">
          <input type="hidden" name="updatePetugas" value="1">

          <div class="mb-3">
            <label for="editUsername" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="editUsername" required>
          </div>

          <div class="mb-3">
            <label for="editLevel" class="form-label">Level</label>
            <select class="form-select" name="role" id="editRole" required>
              <option value="admin">Admin</option>
              <option value="kasir">Kasir</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="editPassword" class="form-label">Password (kosongkan jika tidak diubah)</label>
            <input type="password" class="form-control" name="password" id="editPassword">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah Petugas -->
<div class="modal fade" id="tambahPetugasModal" tabindex="-1" aria-labelledby="tambahPetugasModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="tambahPetugasModalLabel">Tambah Petugas Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" id="tambahPetugasForm">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="password" name="password" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <div class="form-text">Minimal 8 karakter</div>
          </div>
          <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select class="form-select" id="role" name="role" required>
              <option value="" selected disabled>--- Pilih Role ---</option>
              <option value="Kasir">Kasir</option>
              <option value="Admin">Admin</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" id="submitTambahPetugas" class="btn btn-primary">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Variable untuk menyimpan ID yang dipilih
let currentId = null;

//tambah petugas
document.getElementById("submitTambahPetugas").addEventListener("click", function () {
  const form = document.getElementById("tambahPetugasForm");
  const formData = new FormData(form);

  fetch("petugas.php", {
    method: "POST",
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data petugas berhasil ditambahkan.',
        timer: 2000,
        showConfirmButton: false
      }).then(() => {
        location.reload();
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: data.message || 'Terjadi kesalahan saat menambahkan petugas.'
      });
    }
  })
});

//alert edit
document.getElementById("formEditPetugas").addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch("petugas.php", {
    method: "POST",
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        Swal.fire("Berhasil!", data.message, "success").then(() => {
          location.reload();
        });
      } else {
        Swal.fire("Gagal!", data.message, "error");
      }
    })
    .catch(error => {
      console.error("Error:", error);
      Swal.fire("Error!", "Terjadi kesalahan saat menyimpan.", "error");
    });
});

//edit
document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".btnEditPetugas");

  buttons.forEach(button => {
    button.addEventListener("click", function () {
      document.getElementById("editIdPetugas").value = this.dataset.id;
      document.getElementById("editUsername").value = this.dataset.username;
      document.getElementById("editRole").value = this.dataset.role;

      const modal = new bootstrap.Modal(document.getElementById("editPetugasModal"));
      modal.show();
    });
  });
});

// Fungsi untuk konfirmasi hapus
function confirmDelete(id) {
    currentId = id;
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data petugas akan dihapus permanen!",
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
                            'Data petugas telah dihapus.',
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

// Event listener untuk tombol hapus di modal
document.getElementById('deleteBtn').addEventListener('click', function() {
    if (currentId) {
        confirmDelete(currentId);
    }
});

// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
</script>