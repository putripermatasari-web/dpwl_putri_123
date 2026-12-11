
<div class="container-fluid pt-3">

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus mr-2"></i>
                Form Tambah Data Penyewa
            </h3>
        </div>

        <form action="<?= base_url('index.php?url=Penyewa_C007/simpan') ?>"
              method="POST"
              enctype="multipart/form-data">

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Username</label>
                        <input type="text" name="username007"
                               class="form-control" maxlength="50" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Kata Sandi</label>
                        <input type="password" name="sandi007"
                               class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>NIK</label>
                        <input type="text" name="nik007"
                               class="form-control" maxlength="20" required>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nm_lngkp007"
                               class="form-control" required>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>No. Handphone</label>
                        <input type="text" name="no_hp007"
                               class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="almt_lngkp007"
                              class="form-control" rows="3" required></textarea>
                </div>

                <hr>

                <h6 class="font-weight-bold">
                    <i class="fas fa-id-card mr-2"></i>
                    Dokumen Identitas
                </h6>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Foto KTP</label>
                        <input type="file" name="ft_ktp"
                               class="form-control"
                               accept=".jpg,.jpeg,.png" required>
                        <small class="text-muted">Format JPG, JPEG, PNG.</small>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Foto SIM A</label>
                        <input type="file" name="ft_sim_a"
                               class="form-control"
                               accept=".jpg,.jpeg,.png" required>
                        <small class="text-muted">Format JPG, JPEG, PNG.</small>
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>

                <a href="<?= base_url('index.php?url=Penyewa_C007/index') ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>
