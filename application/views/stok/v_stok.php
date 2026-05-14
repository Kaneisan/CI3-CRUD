<div style="margin-bottom: 20px;">
	<a href="<?=site_url('stok/add');?>"><button>Tambah Stok Report 1</button></a>
	<a href="<?=site_url('stok2/add');?>"><button>Tambah Stok Report 2</button></a>
</div>

<table class="data" border="1">
	<tr>
		<th colspan="5">Report 1</th>
	</tr>
	<tr>
		<th>No.</th>
		<th>Nama Barang</th>
		<th>Jumlah Stok</th>
		<th>Status</th>
		<th>Opsi</th>
	</tr>
	<?php
	$no = 1;
	foreach ($stok as $b => $row) { ?>
		<tr>
			<td><?=$no++;?></td>
			<td><?=$row->brg_nama;?></td>
			<td><?=$row->jumlah_stok;?></td>
			<td><?=$row->status;?></td>
			<td>
				<a href="<?=site_url('stok/edit/'.$row->id_stok);?>"><button>Edit</button></a>
				<a href="<?=site_url('stok/del/'.$row->id_stok);?>" onclick="return confirm('Yakin akan menghapus data?')"><button>Hapus</button></a>
			</td>
		</tr>
	<?php	
	} ?>
</table>
<table class="data" border="1">
	<tr>
		<th colspan="5">Report 2</th>
	</tr>
	<tr>
		<th>No.</th>
		<th>Nama Barang</th>
		<th>Jumlah Stok</th>
		<th>Status</th>
		<th>Opsi</th>
	</tr>
	<?php
	$no = 1;
	foreach ($stok2 as $b => $row) { ?>
		<tr>
			<td><?=$no++;?></td>
			<td><?=$row->brg_nama;?></td>
			<td><?=$row->jumlah_stok;?></td>
			<td><?=$row->status;?></td>
			<td>
				<a href="<?=site_url('stok/edit/'.$row->id_stok);?>"><button>Edit</button></a>
				<a href="<?=site_url('stok/del/'.$row->id_stok);?>" onclick="return confirm('Yakin akan menghapus data?')"><button>Hapus</button></a>
			</td>
		</tr>
	<?php	
	} ?>
</table>