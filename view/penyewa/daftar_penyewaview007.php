<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Data Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white p-4">
<div class="container-fluid">
    <h3 class="mb-4 text-dark fw-bold">DATA PENYEWA</h3>

    <div class="mb-3">
        <a href="?url=Penyewa_C007/tambah" class="btn btn-primary fw-bold px-3 py-2">
            <i class="fas fa-user-plus me-1"></i> Tambah Data Penyewa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Username</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>No. HP</th>
                    <th>Alamat Lengkap</th>
                    <th>Foto Identitas<br><small class="text-muted">(KTP & SIM A)</small></th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $dataPenyewa = $penyewa ?? [];
                ?>

                <?php if (!empty($dataPenyewa)): ?>
                    <?php foreach ($dataPenyewa as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['user_plg007']); ?></td>
                        <td><?= htmlspecialchars($row['Nik007']); ?></td>
                        <td><?= htmlspecialchars($row['nm_lngkp007']); ?></td>
                        <td><?= htmlspecialchars($row['no_hp007']); ?></td>
                        <td><?= htmlspecialchars($row['almt_lngkp007']); ?></td>
                        <td>
                            <div class="mb-1">
                                <span class="fw-bold text-secondary" style="font-size: 12px;">KTP:</span><br>
                                <?php if (!empty($row['ft_ktp'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['ft_ktp']); ?>" width="90" alt="KTP" class="border rounded">
                                <?php else: ?>
                                    <small class="text-muted">Tidak ada</small>
                                <?php endif; ?>
                            </div>
                            <div>
                                <span class="fw-bold text-secondary" style="font-size: 12px;">SIM A:</span><br>
                                <?php if (!empty($row['ft_sim_a'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['ft_sim_a']); ?>" width="90" alt="SIM A" class="border rounded">
                                <?php else: ?>
                                    <small class="text-muted">Tidak ada</small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <a href="?url=Penyewa_C007/edit/<?= $row['id_penyewa']; ?>" class="btn btn-warning btn-sm text-dark fw-bold px-3">Edit</a>
                            <a href="?url=Penyewa_C007/hapus/<?= $row['id_penyewa']; ?>" class="btn btn-danger btn-sm text-white fw-bold px-2" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data penyewa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>