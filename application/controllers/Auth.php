<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->helper('form');
		$this->_ensure_default_user();
	}

	private function _ensure_default_user()
	{
		$default_email = 'srulle94@gmail.com';
		$user = $this->db->get_where('user', ['email' => $default_email])->row_array();

		if (!$user) {
			$this->db->insert('user', [
				'nama_depan' => 'Super',
				'nama_belakang' => 'Admin',
				'email' => $default_email,
				'image' => 'user_default_img.png',
				'password' => password_hash('123456', PASSWORD_DEFAULT),
				'role_id' => 1,
				'is_active' => 1,
				'date_created' => time(),
			]);
		}
	}

	public function index()
	{
		if ($this->session->userdata('email')) {
			redirect(first_allowed_url());
		}
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required|trim');
		if ($this->form_validation->run() == false) {
			$data['tittle'] = 'Login';
			$this->load->view('Temp/Auth_header', $data);
			$this->load->view('Auth/login');
		} else {
			$this->_login();
		}
	}

	private function _login()
	{
		$email = $this->input->post('email');
		$password =  $this->input->post('password');

		$user = $this->db->get_where('user', ['email' => $email])->row_array();
		if (($user)) {
			if ($user['is_active'] == 1) {
				if (password_verify($password, $user['password'])) {
					$data = [
						'email' => $user['email'],
						'role_id' => $user['role_id'],
					];
					$this->session->set_userdata($data);
					$this->session->unset_userdata('role_permissions');
					redirect(first_allowed_url());
				} else {
					$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Password salah! </div>');
					redirect('auth');
				}
			} else {
				$this->session->set_flashdata('pesan', '<div class="alert alert-warning" role="alert">Akun anda belum di aktivasi! </div>');
				redirect('auth');
			}
		} else {
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Email anda tidak terdaftar!</div>');
			redirect('auth');
		}
	}

	public function daftar()
	{
		$this->session->set_flashdata('pesan', '<div class="alert alert-info" role="alert">Pendaftaran akun baru dilakukan oleh admin melalui menu User Management.</div>');
		redirect('auth');
	}

	public function logout()
	{
		$this->session->unset_userdata('email');
		$this->session->unset_userdata('role_id');
		$this->session->unset_userdata('role_permissions');
		redirect('auth');
	}
}
