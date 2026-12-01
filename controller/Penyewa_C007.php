<?php
require_once 'model/Penyewa_M007.php';

class Penyewa_C007 {
    private $model;

    public function __construct() {
        $this->model = new Penyewa_M007();
    }

    public function index() {
        $penyewa = $this->model->getAll();
        require_once 'view/penyewa/daftar_penyewaview007.php';
    }

    public function tambah() {
        require_once 'view/penyewa/create_penyewaview007.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            $nama_ktp = null;
            if (!empty($_FILES['ft_ktp']['name'])) {
                $ext_ktp = pathinfo($_FILES['ft_ktp']['name'], PATHINFO_EXTENSION);
                $nama_ktp = 'ft_ktp_' . uniqid() . '.' . $ext_ktp;
                move_uploaded_file($_FILES['ft_ktp']['tmp_name'], 'uploads/' . $nama_ktp);
            }

            $nama_sim = null;
            if (!empty($_FILES['ft_sim_a']['name'])) {
                $ext_sim = pathinfo($_FILES['ft_sim_a']['name'], PATHINFO_EXTENSION);
                $nama_sim = 'ft_sim_a_' . uniqid() . '.' . $ext_sim;
                move_uploaded_file($_FILES['ft_sim_a']['tmp_name'], 'uploads/' . $nama_sim);
            }

            $this->model->insertData($_POST, $nama_ktp, $nama_sim);
            header('Location: ?url=Penyewa_C007');
            exit;
        }
    }

    public function edit($id) {
        $row = $this->model->getById($id);
        if ($row) {
            require_once 'view/penyewa/edit_penyewaview007.php';
        } else {
            header('Location: ?url=Penyewa_C007');
            exit;
        }
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_ktp = null;
            if (!empty($_FILES['ft_ktp']['name'])) {
                $ext_ktp = pathinfo($_FILES['ft_ktp']['name'], PATHINFO_EXTENSION);
                $nama_ktp = 'ft_ktp_' . uniqid() . '.' . $ext_ktp;
                move_uploaded_file($_FILES['ft_ktp']['tmp_name'], 'uploads/' . $nama_ktp);
            }

            $nama_sim = null;
            if (!empty($_FILES['ft_sim_a']['name'])) {
                $ext_sim = pathinfo($_FILES['ft_sim_a']['name'], PATHINFO_EXTENSION);
                $nama_sim = 'ft_sim_a_' . uniqid() . '.' . $ext_sim;
                move_uploaded_file($_FILES['ft_sim_a']['tmp_name'], 'uploads/' . $nama_sim);
            }

            $this->model->updateData($id, $_POST, $nama_ktp, $nama_sim);
            header('Location: ?url=Penyewa_C007');
            exit;
        }
    }

    public function hapus($id) {
        $this->model->deleteData($id);
        header('Location: ?url=Penyewa_C007');
        exit;
    }
}
?>