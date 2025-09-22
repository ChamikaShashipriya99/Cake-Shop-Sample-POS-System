<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends Admin_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) { redirect('auth/login'); }
		$this->load->database();
	}

	public function daily() {
		$today = date('Y-m-d');
		$query = $this->db->query(
			"SELECT DATE(created_at) as day, COUNT(*) as orders_count, SUM(total_amount) as total_sales
			 FROM orders WHERE DATE(created_at)=? GROUP BY DATE(created_at)",
			[$today]
		);
		$data['summary'] = $query->row();
		$items = $this->db->query(
			"SELECT oi.product_name, SUM(oi.quantity) as qty, SUM(oi.line_total) as sales
			 FROM order_items oi JOIN orders o ON o.id=oi.order_id
			 WHERE DATE(o.created_at)=? GROUP BY oi.product_id, oi.product_name ORDER BY sales DESC",
			[$today]
		)->result();
		$data['items'] = $items;
		$this->load->view('layouts/header');
		$this->load->view('reports/daily', $data);
		$this->load->view('layouts/footer');
	}
}


