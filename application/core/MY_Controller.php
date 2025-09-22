<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_Controller extends CI_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) {
			redirect('auth/login');
		}
	}
}

class Admin_Controller extends Auth_Controller {

	public function __construct() {
		parent::__construct();
		if ($this->session->userdata('user_role') !== 'admin') {
			show_error('You do not have permission to access this page.', 403);
		}
	}
}


