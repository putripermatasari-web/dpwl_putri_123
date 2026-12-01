<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Data Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="mb-4">DAFTAR DATA PENYEWA</h2>

    <a href="?url=Penyewa_C007/tambah" class="btn btn-success mb-3">+ Tambah Penyewa</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Username</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Foto KTP</th>
                        <th>Foto SIM A</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($penyewa)): ?>
                        <?php $no = 1; foreach ($penyewa as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['user_plg007']); ?></td>
                            <td><?= htmlspecialchars($row['Nik007']); ?></td>
                            <td><?= htmlspecialchars($row['nm_lngkp007']); ?></td>
                            <td><?= htmlspecialchars($row['no_hp007']); ?></td>
                            <td><?= htmlspecialchars($row['almt_lngkp007']); ?></td>
                            <td>
                                <?php if (!empty($row['ft_ktp'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['ft_ktp']); ?>" width="80" alt="KTP" class="img-thumbnail">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($row['ft_sim_a'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['ft_sim_a']); ?>" width="80" alt="SIM A" class="img-thumbnail">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?url=Penyewa_C007/edit/<?= $row['id_penyewa']; ?>" class="btn btn-warning btn-sm text-white">Edit</a>
                                <a href="?url=Penyewa_C007/hapus/<?= $row['id_penyewa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data penyewa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>