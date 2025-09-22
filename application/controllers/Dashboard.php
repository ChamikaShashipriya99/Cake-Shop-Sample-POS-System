<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Auth_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) {
			redirect('auth/login');
		}
	}

	public function index() {
		$this->load->view('layouts/header');
		$this->load->view('dashboard/index');
		$this->load->view('layouts/footer');
	}
}


