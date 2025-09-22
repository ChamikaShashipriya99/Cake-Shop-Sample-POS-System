<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends Admin_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) {
			redirect('auth/login');
		}
		$this->load->model(['Product_model', 'Category_model']);
		$this->load->library('form_validation');
	}

	public function index() {
		$data['products'] = $this->Product_model->all();
		$this->load->view('layouts/header');
		$this->load->view('products/index', $data);
		$this->load->view('layouts/footer');
	}

	public function create() {
		$data['product'] = null;
		$data['categories'] = $this->Category_model->all();
		$this->load->view('layouts/header');
		$this->load->view('products/form', $data);
		$this->load->view('layouts/footer');
	}

	public function store() {
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('sku', 'SKU', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required|numeric');
		$this->form_validation->set_rules('stock_qty', 'Stock', 'required|integer');
		if ($this->form_validation->run() === FALSE) {
			return $this->create();
		}
		$imagePath = NULL;
		if (!empty($_FILES['image']['name'])) {
			$this->load->library('upload');
			$uploadPath = FCPATH.'assets/uploads/products';
			if (!is_dir($uploadPath)) { @mkdir($uploadPath, 0777, true); }
			$config = [
				'upload_path' => $uploadPath,
				'allowed_types' => 'jpg|jpeg|png|gif',
				'file_ext_tolower' => TRUE,
				'encrypt_name' => TRUE,
				'max_size' => 4096
			];
			$this->upload->initialize($config);
			if ($this->upload->do_upload('image')) {
				$data = $this->upload->data();
				$imagePath = 'assets/uploads/products/'.$data['file_name'];
			}
		}
		$this->Product_model->create([
			'category_id' => $this->input->post('category_id') ?: null,
			'sku' => $this->input->post('sku'),
			'name' => $this->input->post('name'),
			'image_path' => $imagePath,
			'price' => $this->input->post('price'),
			'tax_rate' => $this->input->post('tax_rate') ?: 0,
			'stock_qty' => $this->input->post('stock_qty')
		]);
		redirect('products');
	}

	public function edit($id) {
		$product = $this->Product_model->find($id);
		if (!$product) { show_404(); }
		$data['product'] = $product;
		$data['categories'] = $this->Category_model->all();
		$this->load->view('layouts/header');
		$this->load->view('products/form', $data);
		$this->load->view('layouts/footer');
	}

	public function update($id) {
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('sku', 'SKU', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required|numeric');
		$this->form_validation->set_rules('stock_qty', 'Stock', 'required|integer');
		if ($this->form_validation->run() === FALSE) {
			return $this->edit($id);
		}
		$update = [
			'category_id' => $this->input->post('category_id') ?: null,
			'sku' => $this->input->post('sku'),
			'name' => $this->input->post('name'),
			'price' => $this->input->post('price'),
			'tax_rate' => $this->input->post('tax_rate') ?: 0,
			'stock_qty' => $this->input->post('stock_qty')
		];
		if (!empty($_FILES['image']['name'])) {
			$this->load->library('upload');
			$uploadPath = FCPATH.'assets/uploads/products';
			if (!is_dir($uploadPath)) { @mkdir($uploadPath, 0777, true); }
			$config = [
				'upload_path' => $uploadPath,
				'allowed_types' => 'jpg|jpeg|png|gif',
				'file_ext_tolower' => TRUE,
				'encrypt_name' => TRUE,
				'max_size' => 4096
			];
			$this->upload->initialize($config);
			if ($this->upload->do_upload('image')) {
				$data = $this->upload->data();
				$update['image_path'] = 'assets/uploads/products/'.$data['file_name'];
			}
		}
		$this->Product_model->update($id, $update);
		redirect('products');
	}

	public function delete($id) {
		$this->Product_model->delete($id);
		redirect('products');
	}
}


