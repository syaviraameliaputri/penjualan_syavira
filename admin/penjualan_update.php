<?php
include "../koneksi.php";

$id_jual         = $_POST['id_jual'];
$id_barang_baru  = $_POST['id_barang'];
$id_barang_lama  = $_POST['id_barang_lama'];
$jumlah_baru     = $_POST['jumlah'];
$jumlah_lama     = $_POST['jumlah_lama'];
$tgl_jual        = $_POST['tgl_jual'];

$barang = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM barang WHERE id_barang='$id_barang_baru'"));

$harga = $barang['harga_jual'];
$total_harga = $jumlah_baru * $harga;

mysqli_query($koneksi,"UPDATE penjualan SET id_barang='$id_barang_baru', tgl_jual='$tgl_jual', total_harga='$total_harga' WHERE id_jual='$id_jual'");

mysqli_query($koneksi,"UPDATE barang SET stok = stok + $jumlah_lama WHERE id_barang='$id_barang_lama'");

mysqli_query($koneksi,"UPDATE barang SET stok = stok - $jumlah_baru WHERE id_barang='$id_barang_baru'");

header("location:penjualan.php");