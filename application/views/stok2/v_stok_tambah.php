<div style="margin-bottom: 20px;">
	<h3>Tambah Stoks</h3>
</div>

<?php echo form_open('stok2/proses'); ?>
<?php echo $this->session->flashdata('success'); ?>
	<table>
		<tr>
			<td>Nama Barang</td>
			<td>:</td>
			<td>
				<input type="text" name="brg_nama" required autofocus>
			</td>
		</tr>
		<tr>
			<td>Jumlah Stok</td>
			<td>:</td>
			<td>
				<?php echo form_input('jumlah_stok', '', 'required="required"'); ?>
			</td>
		</tr>
		<tr>
			<td></td>
			<td></td>
			<td>
				<button type="submit" name="add">Simpan</button>
				<a href="<?=site_url('stok');?>"><button type="button">Kembali</button></a>
			</td>
		</tr>
	</table>
<?php echo form_close(); ?>