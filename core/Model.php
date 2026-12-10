<?php
class Model
{
    protected $db;

    public function __construct()
    {
        require_once __DIR__ . '/../config/database.php';

        $dbhost = $host ?? 'localhost';
        $dbuser = $user ?? 'root';
        $dbpass = $password ?? '';
        $dbname = $database ?? 'db_penyewaan_007';
        $dbport = 3306;

        if (isset($conn) && $conn instanceof mysqli) {
            $this->db = $conn;
        } else {
            $this->db = new mysqli($dbhost, $dbuser, $dbpass, $dbname, $dbport);
        }

        if ($this->db->connect_error) {
            die('Koneksi database gagal: ' . $this->db->connect_error);
        }

        $this->db->set_charset('utf8mb4');
    }
}