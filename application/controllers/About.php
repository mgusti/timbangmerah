<?php
defined('BASEPATH') or exit('No direct script access allowed');

class About extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }
        $this->load->model('mProfil');
    }

    public function index()
    {
        $email_login = $this->session->userdata('email');
        $data = $this->mProfil->get_user_login($email_login);
        $data['tittle'] = 'Tentang Kami';

        $readme_path = FCPATH . 'README.md';
        $data['readme_content'] = '';

        if (file_exists($readme_path)) {
            $data['readme_content'] = file_get_contents($readme_path);
        }

        $this->load->view('temp/dash_header', $data);
        $this->load->view('about/index', $data);
        $this->load->view('temp/dash_footer', $data);
    }
}
