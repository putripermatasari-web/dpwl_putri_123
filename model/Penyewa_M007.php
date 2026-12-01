<?php
class Penyewa_M007 {
    private $db;

    public function __construct() {
        $this->db = new PDO('mysql:host=localhost;dbname=db_penyewaan_007', 'root', '');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM penyewa ORDER BY id_penyewa DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM penyewa WHERE id_penyewa = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertData($data, $ft_ktp, $ft_sim_a) {
        $sql = "INSERT INTO penyewa (user_plg007, Sandi007, Nik007, nm_lngkp007, no_hp007, almt_lngkp007, ft_ktp, ft_sim_a) 
                VALUES (:user, :sandi, :nik, :nama, :hp, :almt, :ktp, :sim)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user'  => $data['username007'],
            ':sandi' => password_hash($data['sandi007'], PASSWORD_DEFAULT),
            ':nik'   => $data['nik007'],
            ':nama'  => $data['nm_lngkp007'],
            ':hp'    => $data['no_hp007'],
            ':almt'  => $data['almt_lngkp007'],
            ':ktp'   => $ft_ktp,
            ':sim'   => $ft_sim_a
        ]);
    }

    public function updateData($id, $data, $ft_ktp, $ft_sim_a) {
        $oldData = $this->getById($id);

        $ktp = ($ft_ktp !== null) ? $ft_ktp : $oldData['ft_ktp'];
        $sim = ($ft_sim_a !== null) ? $ft_sim_a : $oldData['ft_sim_a'];

        if (!empty($data['sandi007'])) {
            $sandi = password_hash($data['sandi007'], PASSWORD_DEFAULT);
            $sql = "UPDATE penyewa SET user_plg007 = :user, Sandi007 = :sandi, Nik007 = :nik, nm_lngkp007 = :nama, no_hp007 = :hp, almt_lngkp007 = :almt, ft_ktp = :ktp, ft_sim_a = :sim WHERE id_penyewa = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user'  => $data['username007'],
                ':sandi' => $sandi,
                ':nik'   => $data['nik007'],
                ':nama'  => $data['nm_lngkp007'],
                ':hp'    => $data['no_hp007'],
                ':almt'  => $data['almt_lngkp007'],
                ':ktp'   => $ktp,
                ':sim'   => $sim,
                ':id'    => $id
            ]);
        } else {
            $sql = "UPDATE penyewa SET user_plg007 = :user, Nik007 = :nik, nm_lngkp007 = :nama, no_hp007 = :hp, almt_lngkp007 = :almt, ft_ktp = :ktp, ft_sim_a = :sim WHERE id_penyewa = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user'  => $data['username007'],
                ':nik'   => $data['nik007'],
                ':nama'  => $data['nm_lngkp007'],
                ':hp'    => $data['no_hp007'],
                ':almt'  => $data['almt_lngkp007'],
                ':ktp'   => $ktp,
                ':sim'   => $sim,
                ':id'    => $id
            ]);
        }
    }

    public function deleteData($id) {
        $stmt = $this->db->prepare("DELETE FROM penyewa WHERE id_penyewa = ?");
        $stmt->execute([$id]);
    }
}
?>