<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends Admin_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) {
			redirect('auth/login');
		}
		$this->load->model('Category_model');
		$this->load->library('form_validation');
	}

	public function index() {
		$data['categories'] = $this->Category_model->all();
		$this->load->view('layouts/header');
		$this->load->view('categories/index', $data);
		$this->load->view('layouts/footer');
	}

	public function create() {
		$this->load->view('layouts/header');
		$this->load->view('categories/form', ['category' => null]);
		$this->load->view('layouts/footer');
	}

	public function store() {
		$this->form_validation->set_rules('name', 'Name', 'required');
		if ($this->form_validation->run() === FALSE) {
			return $this->create();
		}
		$this->Category_model->create([
			'name' => $this->input->post('name')
		]);
		redirect('categories');
	}

	public function edit($id) {
		$category = $this->Category_model->find($id);
		if (!$category) { show_404(); }
		$this->load->view('layouts/header');
		$this->load->view('categories/form', ['category' => $category]);
		$this->load->view('layouts/footer');
	}

	public function update($id) {
		$this->form_validation->set_rules('name', 'Name', 'required');
		if ($this->form_validation->run() === FALSE) {
			return $this->edit($id);
		}
		$this->Category_model->update($id, [
			'name' => $this->input->post('name')
		]);
		redirect('categories');
	}

	public function delete($id) {
		$this->Category_model->delete($id);
		redirect('categories');
	}
}


