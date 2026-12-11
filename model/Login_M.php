<?php
class Login_M extends Model
{
    public function ambildata($email)
    {
        $sql = "SELECT username, password, status_akun
                FROM admin
                WHERE username = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}
