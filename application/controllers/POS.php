<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class POS extends Auth_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('user_id')) {
			redirect('auth/login');
		}
		$this->load->model(['Product_model', 'Order_model']);
	}

	public function index() {
		$data['products'] = $this->Product_model->all();
		$data['cart'] = $this->session->userdata('cart') ?: [];
		$this->load->view('layouts/header');
		$this->load->view('pos/index', $data);
		$this->load->view('layouts/footer');
	}

	public function add() {
		$productId = (int)$this->input->post('product_id');
		$qty = max(1, (int)$this->input->post('quantity'));
		$product = $this->Product_model->find($productId);
		if (!$product) { return redirect('pos'); }
		$cart = $this->session->userdata('cart') ?: [];
		if (!isset($cart[$productId])) {
			$cart[$productId] = [
				'id' => $product->id,
				'name' => $product->name,
				'sku' => $product->sku,
				'price' => (float)$product->price,
				'tax_rate' => (float)$product->tax_rate,
				'quantity' => 0
			];
		}
		$cart[$productId]['quantity'] += $qty;
		$this->session->set_userdata('cart', $cart);
		redirect('pos');
	}

	public function remove($productId) {
		$cart = $this->session->userdata('cart') ?: [];
		unset($cart[(int)$productId]);
		$this->session->set_userdata('cart', $cart);
		redirect('pos');
	}

	public function checkout() {
		$cart = $this->session->userdata('cart') ?: [];
		if (empty($cart)) { return redirect('pos'); }
		$subtotal = 0; $tax = 0; $items = [];
		foreach ($cart as $c) {
			$line = $c['price'] * $c['quantity'];
			$lineTax = $line * ($c['tax_rate'] / 100);
			$subtotal += $line;
			$tax += $lineTax;
			$items[] = [
				'product_id' => $c['id'],
				'product_name' => $c['name'],
				'sku' => $c['sku'],
				'quantity' => $c['quantity'],
				'unit_price' => $c['price'],
				'tax_rate' => $c['tax_rate'],
				'line_total' => $line + $lineTax
			];
		}
		$discount = (float)$this->input->post('discount_amount');
		if ($discount < 0) { $discount = 0; }
		if ($discount > $subtotal) { $discount = $subtotal; }
		$totalBeforeDiscount = $subtotal + $tax;
		$total = $totalBeforeDiscount - $discount;

		$method = $this->input->post('payment_method');
		$validMethods = ['cash','card','mobile'];
		if (!in_array($method, $validMethods, true)) { $method = 'cash'; }
		$amountPaid = (float)$this->input->post('amount_paid');
		if ($amountPaid <= 0) { $amountPaid = $total; }

		$orderCode = function_exists('random_bytes') ? strtoupper(bin2hex(random_bytes(4))) : 'ORD'.time();
		$orderData = [
			'order_code' => $orderCode,
			'user_id' => (int)$this->session->userdata('user_id'),
			'customer_id' => NULL,
			'subtotal' => $subtotal,
			'discount_amount' => $discount,
			'tax_amount' => $tax,
			'total_amount' => $total,
			'status' => 'paid'
		];
		$payments = [[
			'method' => $method,
			'amount' => $amountPaid
		]];
		$orderId = $this->Order_model->create_order_with_items($orderData, $items, $payments);
		if ($orderId) {
			$this->session->unset_userdata('cart');
			return redirect('pos/receipt/'.$orderId);
		} else {
			$this->session->set_flashdata('success', null);
			$this->session->set_flashdata('error', 'Checkout failed: insufficient stock for one or more items.');
		}
		redirect('pos');
	}

	public function receipt($orderId) {
		$order = $this->db->get_where('orders', ['id' => (int)$orderId])->row();
		if (!$order) { show_404(); }
		$items = $this->db->get_where('order_items', ['order_id' => (int)$orderId])->result();
		$payments = $this->db->get_where('payments', ['order_id' => (int)$orderId])->result();
		$data = [
			'order' => $order,
			'items' => $items,
			'payments' => $payments
		];
		$this->load->view('pos/receipt', $data);
	}
}


