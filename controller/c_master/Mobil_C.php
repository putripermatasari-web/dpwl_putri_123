<?php
class Mobil_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? '')[0];
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();

        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? '')[0];
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = trim($_POST['no_plat'] ?? '');

        if ($mobil->cekplat($no_plat)) {
            echo "<script>alert('Nomor plat sudah terdaftar!'); window.history.back();</script>";
            exit;
        }

        $ft_depan = 'Depan' . $no_plat;
        $ft_blkg = 'Belakang' . $no_plat;
        $ft_interior = 'Interior' . $no_plat;
        $target_dir = dirname(__DIR__, 2) . '/img/';

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (!empty($_FILES['ft_depan']['name'])) {
            $nmgambar = $_FILES['ft_depan']['tmp_name'];
            $ekstensi = strtolower(pathinfo($_FILES['ft_depan']['name'], PATHINFO_EXTENSION));
            if (!in_array($ekstensi, ['jpg', 'jpeg', 'png'], true)) {
                echo "<script>alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!'); window.history.back();</script>";
                exit;
            }
            $ft_depan = $ft_depan . '.' . $ekstensi;
            move_uploaded_file($nmgambar, $target_dir . $ft_depan);
        }

        $data = [
            'no_plat'     => $no_plat,
            'nm_mobil'    => trim($_POST['nm_mobil'] ?? ''),
            'nkursi'      => trim($_POST['nkursi'] ?? ''),
            'nbagasi'     => trim($_POST['nbagasi'] ?? ''),
            'jns_mobil'   => trim($_POST['jns_mobil'] ?? ''),
            'transmisi'   => trim($_POST['transmisi'] ?? ''),
            'thn_buat'    => trim($_POST['thn_buat'] ?? ''),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => trim($_POST['hrg_hari'] ?? ''),
            'cttn_unit'   => trim($_POST['cttn_unit'] ?? ''),
            'status_unit' => trim($_POST['status_unit'] ?? '')
        ];

        if ($mobil->simpan($data)) {
            echo "<script>alert('Data mobil berhasil disimpan!'); window.location.href = '" . base_url('Mobil_C/index') . "';</script>";
        } else {
            echo "<script>alert('Data mobil gagal disimpan!'); window.history.back();</script>";
        }
    }
}