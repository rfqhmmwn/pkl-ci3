<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_produk extends CI_Model{
	public function get_list_produk()
	{
		$query_get_produk = $this->db->get("produk");

		return $query_get_produk->result();
	}

	public function get_list_produk_by_id($id)
	{
		$this->db->where('id', $id);
		$query_get_produk_by_id = $this->db->get("produk");

		return $query_get_produk_by_id->row();
	}
}

