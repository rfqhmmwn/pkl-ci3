<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->database();
		$this->load->model('M_produk','produk');

	}

	public function index()
	{

		$get_produk = $this->produk->get_list_produk();

		$data = array(
			'title' => 'produk page',
			'list_produk' => $get_produk
		);
		$this->load->view('inc/header.php');
		$this->load->view('v_produk', $data);
		$this->load->view('inc/footer.php');
	}
	public function detail($id)
	{
		$get_produk = $this->produk->get_list_produk_by_id($id);

		$data = array(
			'title' => 'produk detail',
			'list_produk' => $get_produk
		);
		$this->load->view('inc/header.php');
		$this->load->view('v_produk_detail', $data);
		$this->load->view('inc/footer.php');
	}
}


