<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('User_model');
	}

	public function index() {
		return $this->login();
	}

	public function login() {
		if ($this->session->userdata('user_id')) {
			return redirect('dashboard');
		}

		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE) {
			return $this->load->view('auth/login');
		}

		$email = $this->input->post('email');
		$password = $this->input->post('password');
		$user = $this->User_model->find_by_email($email);

		if (!$user || !password_verify($password, $user->password_hash)) {
			$this->session->set_flashdata('error', 'Invalid credentials');
			return redirect('auth/login');
		}

		$this->session->set_userdata([
			'user_id' => $user->id,
			'user_name' => $user->name,
			'user_role' => $user->role,
		]);

		return redirect('dashboard');
	}

	public function logout() {
		$this->session->sess_destroy();
		return redirect('auth/login');
	}

	// DEVELOPMENT ONLY: seed/reset the admin user to password 'admin123'
	public function dev_seed_admin() {
		if (ENVIRONMENT === 'production') { show_404(); }
		$hash = password_hash('admin123', PASSWORD_BCRYPT);
		$existing = $this->User_model->find_by_email('admin@cake.local');
		$data = [
			'name' => 'Admin',
			'email' => 'admin@cake.local',
			'password_hash' => $hash,
			'role' => 'admin'
		];
		if ($existing) {
			$this->db->where('id', (int)$existing->id)->update('users', $data);
		} else {
			$this->db->insert('users', $data);
		}
		echo 'Admin user is ready. Email: admin@cake.local, Password: admin123';
	}

	// DEVELOPMENT ONLY: generate a bcrypt hash for a given password
	public function dev_hash($plain = 'admin123') {
		if (ENVIRONMENT === 'production') { show_404(); }
		echo password_hash($plain, PASSWORD_BCRYPT);
	}
}


