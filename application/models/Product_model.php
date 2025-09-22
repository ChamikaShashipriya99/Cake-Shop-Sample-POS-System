<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

	private $table = 'products';

	public function all() {
		return $this->db->order_by('name', 'asc')->get($this->table)->result();
	}

	public function find($id) {
		return $this->db->get_where($this->table, ['id' => $id])->row();
	}

	public function find_by_sku($sku) {
		return $this->db->get_where($this->table, ['sku' => $sku])->row();
	}

	public function create($data) {
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($id, $data) {
		$this->db->where('id', $id)->update($this->table, $data);
		return $this->db->affected_rows() > 0;
	}

	public function delete($id) {
		$this->db->where('id', $id)->delete($this->table);
		return $this->db->affected_rows() > 0;
	}
}


