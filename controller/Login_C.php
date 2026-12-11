
<?php
class Login_C extends Controller
{
    public function index()
    {
        $isipsn['psn'] = $this->session->flashdata('pesan');

        $this->load->view('login', $isipsn);
    }

    public function CekLogin()
    {
        // Mengambil data dari form login
        $email = trim($this->post('email'));
        $password = $this->post('pass');

        // Mengambil data admin dari database
        $cekdata = $this->load->model('Login_M');
        $datauser = $cekdata->ambildata($email);

        // Memeriksa username dan password
        if (
            $datauser &&
            hash_equals(
                hash('sha256', $password),
                $datauser['password']
            )
        ) {
            // Menyimpan sesi admin
            $this->session->set_userdata('emailuser', $email);

            // Mengarahkan ke halaman data mobil
            echo '<script>
                alert("Login berhasil!");
               window.location.href = "/dpwl_putri_123/index.php?url=Mobil_C/index";
            </script>';

        } else {
            // Menyimpan pesan kegagalan
            $this->session->set_flashdata(
                'pesan',
                'Login gagal! Periksa email dan password Anda.'
            );

            // Kembali ke halaman login
            echo '<script>
                alert("Login gagal! Periksa email dan password Anda.");
                window.location.href = "/dpwl_putri_123/index.php?url=Mobil_C/index";
            </script>';
        }
    }
}
