<?php

require_once __DIR__ . '/../model/Penyewa_M007.php';

class Penyewa_C007
{
    private $model;

    public function __construct()
    {
        $this->model = new Penyewa_M007();
    }

    private function tampilkan($file, $data = [])
    {
        extract($data);

        include 'view/layout/header.php';
        include 'view/layout/sidebar.php';
        include $file;
        include 'view/layout/footer.php';
    }

    // Halaman daftar penyewa
    public function index()
    {
        $data['penyewa'] = $this->model->getAllPenyewa();
        $this->tampilkan('view/penyewa/daftar_penyewaview007.php', $data);
    }

    // Tampilkan form tambah data
    public function tambah()
    {
        $this->tampilkan('view/penyewa/create_penyewaview007.php');
    }

    // Proses simpan data baru
    public function simpan()
    {
        $data = [
            'user_plg'   => trim($_POST['username007'] ?? ''),
            'sandi'      => trim($_POST['sandi007'] ?? ''),
            'nik'        => trim($_POST['nik007'] ?? ''),
            'nm_lngkp'   => trim($_POST['nm_lngkp007'] ?? ''),
            'no_hp'      => trim($_POST['no_hp007'] ?? ''),
            'almt_lngkp' => trim($_POST['almt_lngkp007'] ?? '')
        ];

        foreach ($data as $nilai) {
            if ($nilai === '') {
                die('Semua data penyewa wajib diisi.');
            }
        }

        if ($this->model->cekUser($data['user_plg'])) {
            die('Username sudah digunakan.');
        }

        $data['ft_ktp']   = $this->uploadFoto('ft_ktp');
        $data['ft_sim_a'] = $this->uploadFoto('ft_sim_a');

        $this->model->simpanPenyewa($data);

        header('Location: index.php?url=Penyewa_C007/index');
        exit;
    }

    // Tampilkan form edit berdasarkan username
    public function edit($username = '')
    {
        $username = trim($username !== '' ? $username : ($_GET['user'] ?? ''));

        if ($username === '') {
            die('Username penyewa tidak ditemukan.');
        }

        $row = $this->model->getByUsername($username);

        if (!$row) {
            die('Data penyewa tidak ditemukan.');
        }

        $this->tampilkan('view/penyewa/edit_penyewaview007.php', [
            'row' => $row
        ]);
    }

    // Proses update data berdasarkan username
    public function update($username = '')
    {
        $username = trim($_POST['username007'] ?? $_POST['user_plg'] ?? ($username !== '' ? $username : ($_GET['user'] ?? '')));

        if ($username === '') {
            die('Username penyewa tidak ditemukan.');
        }

        $data = [
            'user_plg'   => $username,
            'nik'        => trim($_POST['nik007'] ?? ''),
            'nm_lngkp'   => trim($_POST['nm_lngkp007'] ?? ''),
            'no_hp'      => trim($_POST['no_hp007'] ?? ''),
            'almt_lngkp' => trim($_POST['almt_lngkp007'] ?? '')
        ];

        foreach ($data as $key => $nilai) {
            if ($key !== 'user_plg' && $nilai === '') {
                die('Semua data penyewa wajib diisi.');
            }
        }

        $data['ft_ktp']   = $this->uploadFoto('ft_ktp');
        $data['ft_sim_a'] = $this->uploadFoto('ft_sim_a');

        $sandi = trim($_POST['sandi007'] ?? '');

        $this->model->updatePenyewa($data, $sandi);

        header('Location: index.php?url=Penyewa_C007/index');
        exit;
    }

    // Proses hapus data berdasarkan username
    public function hapus($username = '')
    {
        $username = trim($username !== '' ? $username : ($_GET['user'] ?? ''));

        if ($username === '') {
            die('Username penyewa tidak ditemukan.');
        }

        $this->model->hapusPenyewa($username);

        header('Location: index.php?url=Penyewa_C007/index');
        exit;
    }

    private function uploadFoto($namaInput)
    {
        if (
            !isset($_FILES[$namaInput]) ||
            $_FILES[$namaInput]['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return '';
        }

        if ($_FILES[$namaInput]['error'] !== UPLOAD_ERR_OK) {
            die('Upload foto gagal: ' . $namaInput);
        }

        $ekstensi = strtolower(
            pathinfo($_FILES[$namaInput]['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($ekstensi, ['jpg', 'jpeg', 'png'], true)) {
            die('Foto harus JPG, JPEG, atau PNG.');
        }

        $folder = __DIR__ . '/../uploads/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $namaFile = uniqid($namaInput . '_') . '.' . $ekstensi;

        if (!move_uploaded_file(
            $_FILES[$namaInput]['tmp_name'],
            $folder . $namaFile
        )) {
            die('Foto gagal disimpan.');
        }

        return $namaFile;
    }
}