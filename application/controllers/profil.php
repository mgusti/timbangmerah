<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('email')) {
        } else {
            redirect('auth');
        }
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
            'email' => $this->input->post('email'),
            'alamat' => $this->input->post('alamat'),
            // 'image' => $default_img
        ];
        $config['upload_path']   = './src/img/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size']      = 500;
        $this->load->library('upload', $config);

        // if (empty($_FILES['profil_image']['name']) or strlen($_FILES['profil_image']['name']) > 0) {
        //     $fileUploaded = $this->upload->data();
        //     $data['image'] = $fileUploaded['file_name'];
        //     echo 'ok';
        //     var_dump($data);
        // }

        if (!$this->upload->do_upload('profil_image')) {
            if (empty($_FILES['profil_image']['name'])) {
                // $data['image'] = 'default.png';
                $this->mProfil->update_profil($data, $where);
                $json = [
                    'status' => 'success',
                    'img_status' => 'unchange'
                ];
                $this->output->set_content_type('application/json')->set_output(json_encode($json));
            } else {
                // echo $this->upload->display_errors();
                $json = [
                    'status' => 'failed',
                    'msg' => strip_tags($this->upload->display_errors())
                ];
                $this->output->set_content_type('application/json')->set_output(json_encode($json));
            }
        } else {
            $fileUploaded = $this->upload->data();
            $data['image'] = $fileUploaded['file_name'];
            $this->mProfil->update_profil($data, $where);
            $json = [
                'status' => 'success',
                'img_status' => 'changed'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }

        // else {
        //     $data = $this->upload->data();
        //     $json = [
        //         'status' => 'success',
        //         'file' => $data['file_name'],
        //     ];
        //     echo json_encode($json);
        // }

        // $data['image'] = $_FILES['profil_image']['name'];
        // var_dump($data);die;
    }

    public function switch_mode()
    {
        if ($this->input->post('mode') == 'on') {
            $data = [
                'mode' => 'dark'
            ];
        } else {
            $data = [
                'mode' => 'light'
            ];
        }

        $where = [
            'email' => $this->session->userdata('email')
        ];

        $query = $this->db->update('user', $data, $where);
        if ($query) {
            $data['status'] = 'success';
            $this->output->set_content_type('application/json')->set_output(json_encode($data));
        } else {
            echo 'error database';
        }
        // var_dump($where, $mode);die;
        // $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function confirm_password()
    {
        $where = $this->session->userdata('email');
        $this->db->select('password');
        $row =  $this->db->get_where('user', ['email' => $where])->row_array();

        if (password_verify($this->input->post('pw'), $row['password'])) {
            $json = [
                'status' => 'success',
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $json = [
                'status' => 'failed',
                'error_msg' => 'Password salah!'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function change_password()
    {
        $new_password = $this->input->post('newPw');
        $where = [
            'email' => $this->session->userdata('email')
        ];
        $data = [
            'password' => password_hash($new_password, PASSWORD_DEFAULT)
        ];

        $query = $this->db->update('user', $data, $where);

        if ($query) {
            $this->session->unset_userdata('email');
            $json = [
                'status' => 'success',
                'success_msg' => 'Password diperbarui'
            ];
        } else {
            $json = [
                'status' => 'failed',
                'error_msg' => 'error database'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }
}
