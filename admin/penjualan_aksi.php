<?php
session_start();
include '../koneksi.php';

$id_barang = $_POST['id_barang']; // ARRAY
$jumlah    = $_POST['jumlah'];    // ARRAY
$tgl_jual  = $_POST['tgl_jual'];
$user_id   = $_SESSION['user_id'];

for($i = 0; $i < count($id_barang); $i++){

    if(empty($id_barang[$i]) || empty($jumlah[$i])){
        continue;
    }

    $q = mysqli_query($koneksi,"SELECT * FROM barang WHERE id_barang='".$id_barang[$i]."'");
    $b = mysqli_fetch_assoc($q);

    $harga = $b['harga_jual'];
    $stok  = $b['stok'];

    if($jumlah[$i] > $stok){
        echo "<script>alert('Stok barang ".$b['nama_barang']." tidak cukup!');history.back();</script>";
        exit;
    }

    $total_harga = $harga * $jumlah[$i];

    mysqli_query($koneksi,"
        INSERT INTO penjualan (id_barang, tgl_jual, total_harga, user_id)
        VALUES ('".$id_barang[$i]."','$tgl_jual','$total_harga','$user_id')
    ");

    mysqli_query($koneksi,"
        UPDATE barang SET stok = stok - ".$jumlah[$i]."
        WHERE id_barang='".$id_barang[$i]."'
    ");
}

echo "<script>alert('Data berhasil disimpan'); window.location.href='penjualan.php'</script>";
?>