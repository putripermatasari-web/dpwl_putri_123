
<!-- Judul halaman -->
<div class="content-header">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Data Mobil</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item active">Data Mobil</li>
            </ol>
        </div>
    </div>
</div>

<!-- Daftar Data Mobil -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Data Mobil</h3>

        <div class="card-tools">
            <a href="<?= base_url('index.php?url=Mobil_C/create_mobil') ?>"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Mobil
            </a>
        </div>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Plat</th>
                    <th>Nama Mobil</th>
                    <th>Jenis Mobil</th>
                    <th>Transmisi</th>
                    <th>Tahun</th>
                    <th>Harga/Hari</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($dtmobil)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($dtmobil as $mobil): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($mobil['no_plat']) ?></td>
                            <td><?= htmlspecialchars($mobil['nm_mobil']) ?></td>
                            <td><?= htmlspecialchars($mobil['jns_mobil']) ?></td>
                            <td><?= htmlspecialchars($mobil['transmisi']) ?></td>
                            <td><?= htmlspecialchars($mobil['thn_buat']) ?></td>
                            <td>Rp <?= number_format((float)$mobil['hrg_hari'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($mobil['status_unit']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data mobil.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
