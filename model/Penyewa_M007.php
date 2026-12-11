
<?php

class Penyewa_M007
{
    private $db;

    public function __construct()
    {
        $this->db = new mysqli(
            "localhost",
            "root",
            "",
            "rental_mobil"
        );

        if ($this->db->connect_error) {
            die("Koneksi database gagal: " . $this->db->connect_error);
        }

        $this->db->set_charset("utf8mb4");
    }

    // MENAMPILKAN SEMUA PENYEWA
    public function getAllPenyewa()
    {
        $sql = "SELECT * FROM penyewa";
        $result = $this->db->query($sql);

        if (!$result) {
            die("Gagal mengambil data: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // CEK USERNAME
    public function cekUser($username)
    {
        $stmt = $this->db->prepare(
            "SELECT user_plg FROM penyewa WHERE user_plg = ?"
        );

        if (!$stmt) {
            die("Query cek username gagal: " . $this->db->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $hasil = $stmt->get_result()->num_rows > 0;

        $stmt->close();

        return $hasil;
    }

    // SIMPAN PENYEWA BARU
    public function simpanPenyewa($data)
    {
        $sql = "INSERT INTO penyewa
        (user_plg, sandi, nik, nm_lngkp, no_hp,
         almt_lngkp, ft_ktp, ft_sim_a)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            die("Query simpan gagal: " . $this->db->error);
        }

        $stmt->bind_param(
            "ssssssss",
            $data['user_plg'],
            $data['sandi'],
            $data['nik'],
            $data['nm_lngkp'],
            $data['no_hp'],
            $data['almt_lngkp'],
            $data['ft_ktp'],
            $data['ft_sim_a']
        );

        if (!$stmt->execute()) {
            die("Gagal menyimpan data: " . $stmt->error);
        }

        $stmt->close();

        return true;
    }

    // MENGAMBIL DATA BERDASARKAN USERNAME
    public function getByUsername($username)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM penyewa WHERE user_plg = ?"
        );

        if (!$stmt) {
            die("Query edit gagal: " . $this->db->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $hasil;
    }

    // UPDATE PENYEWA
    public function updatePenyewa($data, $sandi = '')
    {
        if ($sandi !== '') {
            $sql = "UPDATE penyewa SET
                sandi = ?,
                nik = ?,
                nm_lngkp = ?,
                no_hp = ?,
                almt_lngkp = ?,
                ft_ktp = IF(? = '', ft_ktp, ?),
                ft_sim_a = IF(? = '', ft_sim_a, ?)
                WHERE user_plg = ?";

            $stmt = $this->db->prepare($sql);

            if (!$stmt) {
                die("Query update gagal: " . $this->db->error);
            }

            $stmt->bind_param(
                "ssssssssss",
                $sandi,
                $data['nik'],
                $data['nm_lngkp'],
                $data['no_hp'],
                $data['almt_lngkp'],
                $data['ft_ktp'],
                $data['ft_ktp'],
                $data['ft_sim_a'],
                $data['ft_sim_a'],
                $data['user_plg']
            );

        } else {
            $sql = "UPDATE penyewa SET
                nik = ?,
                nm_lngkp = ?,
                no_hp = ?,
                almt_lngkp = ?,
                ft_ktp = IF(? = '', ft_ktp, ?),
                ft_sim_a = IF(? = '', ft_sim_a, ?)
                WHERE user_plg = ?";

            $stmt = $this->db->prepare($sql);

            if (!$stmt) {
                die("Query update gagal: " . $this->db->error);
            }

            $stmt->bind_param(
                "sssssssss",
                $data['nik'],
                $data['nm_lngkp'],
                $data['no_hp'],
                $data['almt_lngkp'],
                $data['ft_ktp'],
                $data['ft_ktp'],
                $data['ft_sim_a'],
                $data['ft_sim_a'],
                $data['user_plg']
            );
        }

        if (!$stmt->execute()) {
            die("Gagal mengubah data: " . $stmt->error);
        }

        $stmt->close();

        return true;
    }

    // HAPUS PENYEWA
    public function hapusPenyewa($username)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM penyewa WHERE user_plg = ?"
        );

        if (!$stmt) {
            die("Query hapus gagal: " . $this->db->error);
        }

        $stmt->bind_param("s", $username);

        if (!$stmt->execute()) {
            die("Gagal menghapus data: " . $stmt->error);
        }

        $stmt->close();

        return true;
    }
}
