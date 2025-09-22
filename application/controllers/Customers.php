<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends Admin_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) { redirect('auth/login'); }
		$this->load->model('Customer_model');
		$this->load->library('form_validation');
	}

	public function index() {
		$data['customers'] = $this->Customer_model->all();
		$this->load->view('layouts/header');
		$this->load->view('customers/index', $data);
		$this->load->view('layouts/footer');
	}

	public function create() {
		$this->load->view('layouts/header');
		$this->load->view('customers/form', ['customer' => null]);
		$this->load->view('layouts/footer');
	}

	public function store() {
		$this->form_validation->set_rules('name', 'Name', 'required');
		if ($this->form_validation->run() === FALSE) { return $this->create(); }
		$this->Customer_model->create([
			'name' => $this->input->post('name'),
			'phone' => $this->input->post('phone'),
			'email' => $this->input->post('email')
		]);
		redirect('customers');
	}

	public function edit($id) {
		$customer = $this->Customer_model->find($id);
		if (!$customer) { show_404(); }
		$this->load->view('layouts/header');
		$this->load->view('customers/form', ['customer' => $customer]);
		$this->load->view('layouts/footer');
	}

	public function update($id) {
		$this->form_validation->set_rules('name', 'Name', 'required');
		if ($this->form_validation->run() === FALSE) { return $this->edit($id); }
		$this->Customer_model->update($id, [
			'name' => $this->input->post('name'),
			'phone' => $this->input->post('phone'),
			'email' => $this->input->post('email')
		]);
		redirect('customers');
	}

	public function delete($id) {
		$this->Customer_model->delete($id);
		redirect('customers');
	}
}


