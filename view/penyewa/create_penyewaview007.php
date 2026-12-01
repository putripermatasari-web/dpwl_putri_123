<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Entri Data Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Entri Data Penyewa</h4>
        <small class="text-muted">Master Penyewa / Entri Penyewa</small>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-2">
            <i class="fas fa-user-plus me-2"></i> Form Entri Data Penyewa
        </div>
        <div class="card-body bg-white">
            <form action="?url=Penyewa_C007/simpan" method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary">Username (User Pelanggan)</label>
                        <input type="text" name="username007" class="form-control" placeholder="Contoh: Budi123" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary">Kata Sandi (Password)</label>
                        <input type="password" name="sandi007" class="form-control" placeholder="Masukkan kata sandi" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">NIK</label>
                        <input type="text" name="nik007" class="form-control" placeholder="Nomor Induk Kependudukan" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                        <input type="text" name="nm_lngkp007" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">No. Handphone</label>
                        <input type="text" name="no_hp007" class="form-control" placeholder="Contoh: 081234567890" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Alamat Lengkap</label>
                    <textarea name="almt_lngkp007" class="form-control" rows="3" placeholder="Masukkan alamat lengkap penyewa" required></textarea>
                </div>

                <hr class="my-4">
                <div class="mb-3">
                    <h6 class="fw-bold"><i class="fas fa-id-card me-2"></i> Dokumen Identitas</h6>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary">Foto KTP (ft_ktp)</label>
                        <input type="file" name="ft_ktp" class="form-control" accept=".jpg,.jpeg,.png" required>
                        <small class="text-muted" style="font-size: 11px;">Format JPG, JPEG atau PNG</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary">Foto SIM A (ft_sim_a)</label>
                        <input type="file" name="ft_sim_a" class="form-control" accept=".jpg,.jpeg,.png" required>
                        <small class="text-muted" style="font-size: 11px;">Format JPG, JPEG atau PNG</small>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="fas fa-save me-1"></i> Simpan</button>
                <a href="?url=Penyewa_C007" class="btn btn-secondary px-4"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>