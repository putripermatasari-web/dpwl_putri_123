<?php
$nama_user = $nm_user ?? 'Admin';
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="<?= base_url('index.php?url=Admin_C/index') ?>"
       class="brand-link">
        <span class="brand-text font-weight-light ml-3">
            RENTAL MOBIL
        </span>
    </a>

    <div class="sidebar">

        <!-- PROFIL -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('AdminLTE-3.2.0/dist/img/user2-160x160.jpg') ?>"
                     class="img-circle elevation-2"
                     alt="User Image"
                     style="width:35px;height:35px;object-fit:cover;">
            </div>

            <div class="info">
                <a href="<?= base_url('index.php?url=Admin_C/index') ?>"
                   class="d-block">
                    <?= htmlspecialchars($nama_user) ?>
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="<?= base_url('index.php?url=Admin_C/index') ?>"
                       class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard / Beranda</p>
                    </a>
                </li>

                <!-- MASTER DATA -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                            Master Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Mobil_C/index') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Mobil</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Penyewa_C007/index') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Penyewa</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- TRANSAKSI -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-exchange-alt"></i>
                        <p>
                            Transaksi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Sewa_C/index') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Sewa</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Bayar_C/index') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Pembayaran</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Kembali_C/index') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Kembali</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Denda_C/index') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Denda</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- LAPORAN -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>
                            Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('index.php?url=Laporan_C/kembali') ?>"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Kembali</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a href="<?= base_url('index.php?url=Login_C/index') ?>"
                       class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>

<!-- CONTENT WRAPPER -->
<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">