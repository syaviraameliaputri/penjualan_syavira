<?php
session_start();
include '../koneksi.php';

if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
    die("<script>alert('Akses ilegal / double submit!'); window.location.href='penjualan.php';</script>");
}

unset($_SESSION['token']);

$id_barang = $_POST['id_barang'];
$jumlah    = $_POST['jumlah'];
$tgl_jual  = $_POST['tgl_jual'];
$user_id   = $_SESSION['user_id'] ?? 1;

$data = [];
for ($i = 0; $i < count($id_barang); $i++) {
    $id  = (int) $id_barang[$i];
    $qty = (int) $jumlah[$i];

    if ($id <= 0 || $qty <= 0) continue;

    if (!isset($data[$id])) {
        $data[$id] = 0;
    }
    $data[$id] += $qty;
}

foreach ($data as $id => $qty) {
    $q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang = '$id'");
    $b = mysqli_fetch_assoc($q);

    $harga = $b['harga_jual'];
    $stok  = $b['stok'];

    if ($qty > $stok) {
        echo "<script>alert('Stok barang ".$b['nama_barang']." tidak cukup!');history.back();</script>";
        exit;
    }

    $total_harga = $harga * $qty;

    mysqli_query($koneksi, "
        INSERT INTO penjualan (id_barang, tgl_jual, total_harga, user_id)
        VALUES ('$id', '$tgl_jual', '$total_harga', '$user_id')
    ");

    mysqli_query($koneksi, "
        UPDATE barang 
        SET stok = stok - $qty
        WHERE id_barang = '$id'
    ");
}

echo "<script>alert('Data berhasil disimpan'); window.location.href='penjualan.php'</script>";
?>
