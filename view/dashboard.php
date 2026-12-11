
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-primary card-outline">
            <div class="card-body">
                <h3>Selamat Datang di Sistem Rental Mobil</h3>

                <p class="text-muted mb-0">
                    Sistem Informasi Rental Mobil digunakan untuk
                    membantu pengelolaan data mobil, data penyewa,
                    transaksi penyewaan, dan laporan.
                </p>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-6 col-md-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>Data Mobil</h4>
                        <p>Kelola informasi dan daftar kendaraan rental.</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <a href="<?= base_url('index.php?url=Mobil_C/index') ?>"
                       class="small-box-footer">
                        Buka Data Mobil
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4>Data Penyewa</h4>
                        <p>Kelola informasi dan identitas penyewa.</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="<?= base_url('index.php?url=Penyewa_C007/index') ?>"
                       class="small-box-footer">
                        Buka Data Penyewa
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Informasi Sistem
                </h3>
            </div>
            <div class="card-body">
                <p>
                    Silakan gunakan menu navigasi di sebelah kiri
                    untuk mengakses setiap bagian sistem Rental Mobil.
                </p>
            </div>
        </div>

    </div>
</section>
