<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stok2 extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('m_stok2', 'stok');
		$this->load->library('session');
	}

	public function index()
	{
		$query = $this->stok->get();
		// $data['header'] = 'Tampil Data Buku';
		// $data['buku'] = $query->result();
		$data = array(
			'header' => 'STOK - CRUD CI3 ',
			'stok' => $query->result(),
		);
		$this->load->view('_header', $data);
		$this->load->view('/stok2/v_stok');
		$this->load->view('_footer');
	}

	public function add()
	{
		// $this->session->unset_userdata('success');
		

		$data = array(
			'header' => 'Tambah STOK - CRUD CI3 '
		);
		$this->load->view('_header', $data);
		$this->load->view('/stok2/v_stok_tambah');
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
		$this->load->view('/stok2/v_stok_edit');
		$this->load->view('_footer');
	}

	public function proses()
	{
		if (isset($_POST['add'])) {
			$inputan = $this->input->post(null, TRUE);
			$pengecekkan = $this->stok->pengecekkan($inputan['brg_nama']);
			//pengecekkan jika SKU sama
			if ($pengecekkan->row()->jumlah > 0) {
				$this->session->set_flashdata('success', 'Nama Barang sudah ada!');
				return redirect('stok2/add');
			}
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
