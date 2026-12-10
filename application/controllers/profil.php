<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_login();
        $this->load->model('mProfil');
    }

    function get_user_session()
    {
        $email_login =  $this->session->userdata('email');
        $data = $this->mProfil->get_user_login($email_login);

        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function index()
    {
        $email_login =  $this->session->userdata('email');
        $data = $this->mProfil->get_user_login($email_login);
        $data['tittle'] = 'Profil';

        $this->load->view('temp/dash_header', $data);
        $this->load->view('profil');
        $this->load->view('temp/dash_footer');
    }

    public function edit_profil()
    {
        // if (empty($_FILES['profil_image']['name'])) {
        //     $default_img = 'default.png';
        // }
        $where = [
            'id' => $this->input->post('id_user')

        ];
        $data = [
            'nama_depan' => $this->input->post('nama_depan'),
            'nama_belakang' => $this->input->post('nama_belakang'),
            'jk' => $this->input->post('jk'),
            'tgl_lahir' => $this->input->post('tgl_lahir'),
            'alamat' => $this->input->post('alamat')
        ];
        $this->mProfil->update_profil($data, $where);
        redirect('profil');
    }

    public function update_image()
    {
        $where = [
            'id' => $this->input->post('id_user')
        ];

        $config['upload_path']          = 'src/img/';
        $config['allowed_types']        = 'jpg|png';
        $config['max_size']             = 10000;
        $config['file_name']             = round(microtime(true) * 1000);
        $config['overwrite'] = TRUE;
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('profil_image')) {
            $pesan = [
                'status' => 'error',
                'pesan' => $this->upload->display_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($pesan));
        } else {
            $curent_img = $this->input->post('current_image');
            $data = array('upload_data' => $this->upload->data());
            $data = [
                'image' => $data['upload_data']['file_name']
            ];
            if ($curent_img !== 'user_default_img.png') {
                unlink(FCPATH . 'src/img/' . $curent_img);
            }
            $this->mProfil->update_profil($data, $where);
            $pesan = [
                'status' => 'sukses'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($pesan));
        }
    }
}
