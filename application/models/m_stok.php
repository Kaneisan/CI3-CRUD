<?php
class m_stok extends CI_Model {

	public function get($id = null)
	{
		// $query = $this->db->query("SELECT * FROM stok");
		// $this->db->select('*');
		// $this->db->from('stok');
		// if($id != null) {
		// 	$this->db->where('id_stok', $id);
		// }
        $sql = "SELECT 
                    * 
                FROM stok";
        $query = $this->db->query($sql);
		return $query;
	}

	public function add($data)
	{
		$param = array(
			'brg_nama' => $data['brg_nama'],
			'jumlah_stok' => $data['jumlah_stok'],
			'status' => $data['status'] == '' ? 'BARU' : $data['status'],
		);
		$this->db->insert('stok', $param);
	}

	public function edit($data)
	{
		$param = array(
            'brg_nama' => $data['brg_nama'],
			'jumlah_stok' => $data['jumlah_stok'],
		);
		$this->db->set($param);
		$this->db->where('id_stok', $data['id']);
		$this->db->update('stok');
	}

	public function del($id)
	{
		$this->db->where('id_stok', $id);
		$this->db->delete('stok');
	}

	public function pengecekkan($nama)
	{
		$sql = "SELECT count(id_stok) as jumlah FROM stok WHERE brg_nama = '$nama'";
		$query = $this->db->query($sql);
		return $query;
	}

}