<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stok extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('m_stok', 'stok');
		$this->load->model('m_stok2', 'stok2');
		$this->load->library('session');
	}

	public function index()
	{
		$this->session->set_flashdata('success', '');
		$query = $this->stok->get();
		$query2 = $this->stok2->get();
		// $query = $this->stok2->get();
		// $data['header'] = 'Tampil Data Buku';
		// $data['buku'] = $query->result();
		$data = array(
			'header' => 'STOK - CRUD CI3 ',
			'stok' => $query->result(),
			'stok2' => $query2->result(),
		);
		$this->load->view('_header', $data);
		$this->load->view('/stok/v_stok');
		$this->load->view('_footer');
	}

	public function add()
	{
		$data = array(
			'header' => 'Tambah STOK - CRUD CI3 '
		);
		$this->load->view('_header', $data);
		$this->load->view('/stok/v_stok_tambah');
		$this->load->view('_footer');
	}

	public function edit($id = null)
	{
		$query = $this->stok->get($id);
		$data = array(
			'header' => 'Edit Buku - CRUD CI3 ',
			'stok' => $query->row()
		);
		$this->load->view('_header', $data);
		$this->load->view('/stok/v_stok_edit');
		$this->load->view('_footer');
	}

	public function proses()
	{
		if (isset($_POST['add'])) {
			$inputan = $this->input->post(null, TRUE);
			//pengecekkan data if exist
			$pengecekkan = $this->stok->pengecekkan($inputan['brg_nama']);
			if ($pengecekkan->row()->jumlah > 0) {
				foreach ($inputan as $key => $value) {
					$inputan['status'] = 'DUPLIKAT';
				}
			}
			// die(var_export($inputan));
			$this->stok->add($inputan);
		} else if (isset($_POST['edit'])) {
			$inputan = $this->input->post(null, TRUE);
			$this->stok->edit($inputan);
		}
		redirect('stok');
	}

	public function del($id)
	{
		$this->stok->del($id);
		redirect('stok');
	}
}
