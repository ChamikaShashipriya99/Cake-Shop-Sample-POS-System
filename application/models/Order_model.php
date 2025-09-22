<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

	private $orders = 'orders';
	private $items = 'order_items';
	private $payments = 'payments';

	public function create_order_with_items($orderData, $itemsData, $paymentsData = []) {
		$this->db->trans_start();
		// Validate stock availability first
		foreach ($itemsData as $item) {
			$product = $this->db->select('id, stock_qty')->get_where('products', ['id' => (int)$item['product_id']])->row();
			if (!$product || (int)$product->stock_qty < (int)$item['quantity']) {
				$this->db->trans_complete();
				return FALSE;
			}
		}

		$this->db->insert($this->orders, $orderData);
		$orderId = $this->db->insert_id();
		foreach ($itemsData as $item) {
			$item['order_id'] = $orderId;
			$this->db->insert($this->items, $item);
			// decrement stock with guard
			$this->db->set('stock_qty', 'stock_qty - '.(int)$item['quantity'], false)
				->where('id', (int)$item['product_id'])
				->where('stock_qty >=', (int)$item['quantity'])
				->update('products');
			if ($this->db->affected_rows() === 0) {
				$this->db->trans_complete();
				return FALSE;
			}
		}
		foreach ($paymentsData as $pay) {
			$pay['order_id'] = $orderId;
			$this->db->insert($this->payments, $pay);
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		}
		return $orderId;
	}
}


