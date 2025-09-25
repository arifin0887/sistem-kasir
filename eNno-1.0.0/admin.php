<?php
$koneksi = new mysqli("localhost", "root", "", "kasir");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$user_id = $_SESSION['user_id'];

// Total transaksi hari ini
// $query_transaksi_hari_ini = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE user_id AND DATE(tanggal)");
// $data_transaksi = mysqli_fetch_assoc($query_transaksi_hari_ini);

// Total pendapatan hari ini
// $query_pendapatan_hari_ini = mysqli_query($koneksi, "SELECT SUM(total) as total FROM transaksi WHERE user_id AND DATE(tanggal)");
// $data_pendapatan = mysqli_fetch_assoc($query_pendapatan_hari_ini);

// Total produk terjual
// $query_produk_bulan_ini = mysqli_query($koneksi, "SELECT SUM(jumlah) as jumlah FROM detail_transaksi WHERE transaksi_id");
// $data_produk = mysqli_fetch_assoc($query_produk_bulan_ini);

// Produk paling laris bulan ini
$query_produk_laris = mysqli_query($koneksi, "SELECT p.nama, SUM(dt.jumlah) as total_terjual 
FROM detail_transaksi dt 
JOIN produk p ON dt.produk_id = p.id 
JOIN transaksi t ON dt.transaksi_id = t.id 
WHERE t.user_id AND DATE_FORMAT(t.tanggal, '%Y-%m')
GROUP BY dt.produk_id 
ORDER BY total_terjual DESC 
LIMIT 6");
?>

<section class="section dashboard">
    <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-8">
            <div class="row">
                
                <!-- Transaksi Card -->
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card sales-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start"><h6>Filter</h6></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('transaksi', 'harian')">Hari Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('transaksi', 'bulanan')">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('transaksi', 'tahunan')">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Transaksi <span id="label-transaksi">| Hari Ini</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 id="transaksi-total">0</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pendapatan Card -->
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card revenue-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start"><h6>Filter</h6></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('pendapatan', 'harian')">Hari Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('pendapatan', 'bulanan')">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('pendapatan', 'tahunan')">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pendapatan <span id="label-pendapatan">| Hari Ini</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 id="pendapatan-total">Rp 0</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produk Terjual Card -->
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card customers-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start"><h6>Filter</h6></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('produk', 'harian')">Hari Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('produk', 'bulanan')">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahStatistik('produk', 'tahunan')">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Produk Terjual <span id="label-produk">| Hari Ini</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 id="produk-total">0</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Transaksi Hari Ini Card -->
                <!-- <div class="col-xxl-4 col-md-6">
                    <div class="card info-card sales-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Hari Ini</a></li>
                                <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Transaksi <span>| Hari Ini</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?= $data_transaksi['total'] ?></h6>
                                    <span class="text-success small pt-1 fw-bold">12%</span> 
                                    <span class="text-muted small pt-2 ps-1">peningkatan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <!-- End Transaksi Card -->

                <!-- Pendapatan Hari Ini Card -->
                <!-- <div class="col-xxl-4 col-md-6">
                    <div class="card info-card revenue-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Hari Ini</a></li>
                                <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pendapatan <span>| Hari Ini</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>Rp <?= number_format($data_pendapatan['total'] ?? 0, 0, ',', '.') ?></h6>
                                    <span class="text-success small pt-1 fw-bold">8%</span> 
                                    <span class="text-muted small pt-2 ps-1">peningkatan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <!-- End Pendapatan Card -->

                <!-- Produk Terjual Card -->
                <!-- <div class="col-xxl-4 col-md-6">
                    <div class="card info-card customers-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Hari Ini</a></li>
                                <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Produk Terjual <span>| Bulan Ini</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?= $data_produk['jumlah'] ?></h6>
                                    <span class="text-success small pt-1 fw-bold">5%</span> 
                                    <span class="text-muted small pt-2 ps-1">peningkatan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <!-- End Produk Terjual Card -->

                <!-- Grafik Pendapatan Harian -->
                <div class="col-12">
                    <div class="card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#" onclick="ubahGrafikPendapatan('mingguan')">Minggu Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahGrafikPendapatan('bulanan')">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#" onclick="ubahGrafikPendapatan('tahunan')">Tahun Ini</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Grafik Pendapatan <span id="label-grafik">/Minggu Ini</span></h5>
                            <div id="reportsChart"></div>
                            <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    new ApexCharts(document.querySelector("#reportsChart"), {
                                        series: [{
                                            name: 'Pendapatan',
                                            data: [450000, 520000, 380000, 610000, 490000, 750000, 680000],
                                        }],
                                        chart: {
                                            height: 350,
                                            type: 'area',
                                            toolbar: {
                                                show: false
                                            },
                                        },
                                        markers: {
                                            size: 4
                                        },
                                        colors: ['#4154f1'],
                                        fill: {
                                            type: "gradient",
                                            gradient: {
                                                shadeIntensity: 1,
                                                opacityFrom: 0.3,
                                                opacityTo: 0.4,
                                                stops: [0, 90, 100]
                                            }
                                        },
                                        dataLabels: {
                                            enabled: false
                                        },
                                        stroke: {
                                            curve: 'smooth',
                                            width: 2
                                        },
                                        xaxis: {
                                            type: 'category',
                                            categories: ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"]
                                        },
                                        tooltip: {
                                            y: {
                                                formatter: function (val) {
                                                    return "Rp " + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                                }
                                            }
                                        }
                                    }).render();
                                });
                            </script>
                        </div>
                    </div>
                </div>
                <!-- End Grafik Pendapatan -->
            </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">
            <!-- Produk Paling Laris -->
            <div class="card">
                <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                            <h6>Filter</h6>
                        </li>
                        <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                        <li><a class="dropdown-item" href="#">Tahun Ini</a></li>
                    </ul>
                </div>
                <div class="card-body pb-0">
                    <h5 class="card-title">Produk Paling Laris <span>| Bulan Ini</span></h5>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($produk = mysqli_fetch_assoc($query_produk_laris)): ?>
                                <tr>
                                    <td><?= $produk['nama'] ?></td>
                                    <td class="fw-bold"><?= $produk['total_terjual'] ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- End Produk Paling Laris -->

            <!-- Transaksi Terakhir -->
            <div class="card">
                <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                            <h6>Filter</h6>
                        </li>
                        <li><a class="dropdown-item" href="#">5 Terakhir</a></li>
                        <li><a class="dropdown-item" href="#">10 Terakhir</a></li>
                    </ul>
                </div>
                <div class="card-body pb-0">
                    <h5 class="card-title">Transaksi Terakhir</h5>
                    
                    <?php 
                    $query_transaksi_terakhir = mysqli_query($koneksi, "SELECT * FROM transaksi 
                    WHERE user_id 
                    ORDER BY tanggal DESC LIMIT 5");
                    ?>
                    
                    <div class="news">
                        <?php while($transaksi = mysqli_fetch_assoc($query_transaksi_terakhir)): ?>
                        <div class="post-item clearfix">
                            <div class="post-content">
                                <h6>#<?= $transaksi['id'] ?></h6>
                                <p class="text-muted small">
                                    <?= date('d M Y H:i', strtotime($transaksi['tanggal'])) ?>
                                    <span class="float-end fw-bold">Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span>
                                </p>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div><!-- End Transaksi Terakhir -->
        </div><!-- End Right side columns -->
    </div>
</section>

<script>
function ubahStatistik(tipe, filter) {
    fetch('get_statistik.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `tipe=${tipe}&filter=${filter}`
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById(`label-${tipe}`).textContent = '| ' + data.label;
        document.getElementById(`${tipe}-total`).textContent = data.nilai;
    })
    .catch(err => console.error('Gagal ambil data:', err));
}
</script>

<script>
let chart; // global variable

document.addEventListener("DOMContentLoaded", () => {
    ubahGrafikPendapatan('mingguan'); // default
});

function ubahGrafikPendapatan(filter) {
    fetch(`ambil_grafik.php?filter=${filter}`)
        .then(response => response.json())
        .then(data => {
            const label = filter === 'mingguan' ? '/Minggu Ini' :
                          filter === 'bulanan' ? '/Bulan Ini' : '/Tahun Ini';
            document.getElementById('label-grafik').textContent = label;

            if (chart) {
                chart.updateOptions({
                    xaxis: {
                        categories: data.kategori
                    },
                    series: [{
                        name: 'Pendapatan',
                        data: data.nilai
                    }]
                });
            } else {
                chart = new ApexCharts(document.querySelector("#reportsChart"), {
                    series: [{
                        name: 'Pendapatan',
                        data: data.nilai
                    }],
                    chart: {
                        height: 350,
                        type: 'area',
                        toolbar: { show: false }
                    },
                    markers: { size: 4 },
                    colors: ['#4154f1'],
                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.3,
                            opacityTo: 0.4,
                            stops: [0, 90, 100]
                        }
                    },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: {
                        type: 'category',
                        categories: data.kategori
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return "Rp " + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                });
                chart.render();
            }
        });
}
</script>