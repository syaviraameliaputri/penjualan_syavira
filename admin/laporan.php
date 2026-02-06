<?php
include 'header.php';
include '../koneksi.php';

if(isset($_GET['invoice'])){

	$id = $_GET['invoice'];

	$data = mysqli_query($koneksi,"SELECT penjualan.*, user.user_nama, barang.nama_barang FROM penjualan JOIN user ON penjualan.user_id = user.user_id JOIN barang ON penjualan.id_barang = barang.id_barang WHERE penjualan.id_jual = '$id'");

	$d = mysqli_fetch_assoc($data);
	?>

	<!DOCTYPE html>
	<html>
	<head>
		<title>Invoice Penjualan</title>
		<style>
			body { font-family: Arial; }
			.invoice { width: 600px; margin: auto; }
			h2 { text-align: center; }
			table { width: 100%; }
			td { padding: 6px; }
		</style>
	</head>
	<body onload="window.print()">

	<div class="invoice">
		<h2>INVOICE PENJUALAN</h2>
		<hr>
		<table>
			<tr>
				<td>ID Jual</td>
				<td>: <?= $d['id_jual']; ?></td>
			</tr>
			<tr>
				<td>Tanggal</td>
				<td>: <?= $d['tgl_jual']; ?></td>
			</tr>
			<tr>
				<td>Nama User</td>
				<td>: <?= $d['user_nama']; ?></td>
			</tr>
			<tr>
				<td>Nama Barang</td>
				<td>: <?= $d['nama_barang']; ?></td>
			</tr>
			<tr>
				<td>Total Harga</td>
				<td>: Rp <?= number_format($d['total_harga']); ?></td>
			</tr>
		</table>
		<hr>
		<p align="right">Terima kasih</p>
	</div>

	</body>
	</html>

	<?php
	exit;
}
?>

<div class="container">
	<div class="panel panel-primary">
		<div class="panel-heading">
			<h4>Laporan Penjualan</h4>
		</div>

		<div class="panel-body">
			<table class="table table-bordered table-striped">
				<tr>
					<th>No</th>
					<th>ID Jual</th>
					<th>Tanggal</th>
					<th>Nama User</th>
					<th>Nama Barang</th>
					<th>Total Harga</th>
					<th>Invoice</th>
				</tr>

				<?php
				$no = 1;
				$total = 0;

				$data = mysqli_query($koneksi,"SELECT penjualan.*, user.user_nama, barang.nama_barang FROM penjualan JOIN user ON penjualan.user_id = user.user_id JOIN barang ON penjualan.id_barang = barang.id_barang ORDER BY penjualan.id_jual DESC");

				while($d = mysqli_fetch_array($data)){
					$total += $d['total_harga'];
				?>
				<tr>
					<td><?= $no++; ?></td>
					<td><?= $d['id_jual']; ?></td>
					<td><?= $d['tgl_jual']; ?></td>
					<td><?= $d['user_nama']; ?></td>
					<td><?= $d['nama_barang']; ?></td>
					<td>Rp <?= number_format($d['total_harga']); ?></td>
					<td>
						<a href="?invoice=<?= $d['id_jual']; ?>" target="_blank" class="btn btn-success btn-sm">
							Invoice
						</a>
					</td>
				</tr>
				<?php } ?>

				<tr>
					<th colspan="5" class="text-right">Total Penjualan</th>
					<th colspan="2">Rp <?= number_format($total); ?></th>
				</tr>
			</table>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>