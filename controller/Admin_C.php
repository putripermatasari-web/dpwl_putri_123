
<?php

class Admin_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode(
            '@',
            $this->session->userdata('emailuser') ?? 'Admin'
        )[0];

        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('dashboard');
        $this->load->view('layout/footer');
    }
}
