
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Data Penyewa</h4>
        <small class="text-muted">Master Penyewa / Edit Penyewa</small>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-2">
            <i class="fas fa-user-edit me-2"></i>
            Form Edit Data Penyewa
        </div>

        <div class="card-body bg-white">

            <form action="index.php?url=Penyewa_C007/update/<?= rawurlencode($row['user_plg'] ?? '') ?>"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text"
                               name="username007"
                               class="form-control"
                               value="<?= htmlspecialchars($row['user_plg'] ?? '') ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kata Sandi</label>
                        <input type="password"
                               name="sandi007"
                               class="form-control"
                               placeholder="Kosongkan jika tidak diubah">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">NIK</label>
                        <input type="text"
                               name="nik007"
                               class="form-control"
                               value="<?= htmlspecialchars($row['nik'] ?? '') ?>"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text"
                               name="nm_lngkp007"
                               class="form-control"
                               value="<?= htmlspecialchars($row['nm_lngkp'] ?? '') ?>"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nomor Handphone</label>
                        <input type="text"
                               name="no_hp007"
                               class="form-control"
                               value="<?= htmlspecialchars($row['no_hp'] ?? '') ?>"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Alamat Lengkap</label>
                    <textarea name="almt_lngkp007"
                              class="form-control"
                              rows="3"
                              required><?= htmlspecialchars($row['almt_lngkp'] ?? '') ?></textarea>
                </div>

                <hr>

                <h6 class="fw-bold mb-3">
                    <i class="fas fa-id-card me-2"></i>
                    Dokumen Identitas
                </h6>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Foto KTP</label>

                        <?php if (!empty($row['ft_ktp'])): ?>
                            <p class="text-primary small">
                                File saat ini:
                                <?= htmlspecialchars($row['ft_ktp']) ?>
                            </p>
                        <?php else: ?>
                            <p class="text-muted small">Belum ada foto KTP</p>
                        <?php endif; ?>

                        <input type="file"
                               name="ft_ktp"
                               class="form-control"
                               accept=".jpg,.jpeg,.png">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Foto SIM A</label>

                        <?php if (!empty($row['ft_sim_a'])): ?>
                            <p class="text-primary small">
                                File saat ini:
                                <?= htmlspecialchars($row['ft_sim_a']) ?>
                            </p>
                        <?php else: ?>
                            <p class="text-muted small">Belum ada foto SIM A</p>
                        <?php endif; ?>

                        <input type="file"
                               name="ft_sim_a"
                               class="form-control"
                               accept=".jpg,.jpeg,.png">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti.
                        </small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-sync-alt me-1"></i>
                    Update Data
                </button>

                <a href="index.php?url=Penyewa_C007/index"
                   class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>
