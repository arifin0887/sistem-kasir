<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link " href="indexx.php?page=kasir">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>
    <!-- End Dashboard Nav -->

    <li class="nav-heading">Kasir Menu</li>

    <!-- Transaksi -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="indexx.php?page=transaksi">
        <i class="bi bi-cart"></i>
        <span>Transaksi Penjualan</span>
      </a>
    </li>
    <!-- End Transaksi Nav -->

    <!-- Manajemen Toko -->
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#toko-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-shop"></i><span>Manajemen Toko</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="toko-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li>
          <a href="indexx.php?page=laporan">
            <i class="bi bi-circle"></i><span>Laporan Penjualan</span>
          </a>
        </li>
      </ul>
    </li>
    <!-- End Manajemen Toko Nav -->

  </ul>
</aside><!-- End Sidebar -->

<script>
  const currentPath = window.location.search; // Mengambil query string (misalnya ?page=transaksi)
  const menuItems = document.querySelectorAll('#sidebar a');

  menuItems.forEach(item => {
    const itemPath = item.getAttribute('href');
    if (itemPath.includes(currentPath)) {
      item.classList.add('active');

      const parentCollapse = item.closest('.collapse');
      if (parentCollapse) {
        parentCollapse.classList.add('show');
        const parentLink = parentCollapse.previousElementSibling;
        if (parentLink) {
          parentLink.classList.remove('collapsed');
        }
      }
    }
  });
</script>