
<div class="container-fluid">
    <h3 class="mb-4 text-dark fw-bold">DATA PENYEWA</h3>

    <div class="mb-3">
        <a href="index.php?url=Penyewa_C007/tambah"
           class="btn btn-primary fw-bold px-3 py-2">
            <i class="fas fa-user-plus me-1"></i> Tambah Data Penyewa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Username</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>No. HP</th>
                    <th>Alamat Lengkap</th>
                    <th>Foto Identitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $dataPenyewa = $penyewa ?? []; ?>

                <?php if (!empty($dataPenyewa)): ?>
                    <?php foreach ($dataPenyewa as $row): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($row['user_plg'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nik'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nm_lngkp'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['no_hp'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['almt_lngkp'] ?? '') ?>
                        </td>

                        <td>
                            <div class="mb-2">
                                <strong>KTP:</strong><br>

                                <?php if (!empty($row['ft_ktp'])): ?>
                                    <img
                                        src="uploads/<?= htmlspecialchars($row['ft_ktp']) ?>"
                                        width="90"
                                        class="border rounded"
                                        alt="Foto KTP">
                                <?php else: ?>
                                    <small class="text-muted">Tidak ada</small>
                                <?php endif; ?>
                            </div>

                            <div>
                                <strong>SIM A:</strong><br>

                                <?php if (!empty($row['ft_sim_a'])): ?>
                                    <img
                                        src="uploads/<?= htmlspecialchars($row['ft_sim_a']) ?>"
                                        width="90"
                                        class="border rounded"
                                        alt="Foto SIM A">
                                <?php else: ?>
                                    <small class="text-muted">Tidak ada</small>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td>
                            <?php
                            $username = rawurlencode($row['user_plg']);
                            ?>

                            <a href="index.php?url=Penyewa_C007/edit/<?= $username ?>"
                               class="btn btn-warning btn-sm mb-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="index.php?url=Penyewa_C007/hapus/<?= $username ?>"
                               class="btn btn-danger btn-sm mb-1"
                               onclick="return confirm('Yakin ingin menghapus data penyewa ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data penyewa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
