<?php
class LoginPlg_M extends Model
{
    public function DataPlg($email)
    {
        $dtplg = $this->db->prepare("SELECT user_plg, sandi, nm_lngkp FROM penyewa WHERE user_plg = ?");
        $dtplg->bind_param("s", $email);
        $dtplg->execute();
        return $dtplg->get_result()->fetch_assoc();
    }
}