<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

require_once "koneksi.php";

$id            = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$no_anggota    = isset($_POST["no_anggota"]) ? trim($_POST["no_anggota"]) : "";
$nama_lengkap  = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
$email         = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$no_hp         = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
$alamat        = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

$sql = "UPDATE anggota SET 
            no_anggota = ?, 
            nama_lengkap = ?, 
            email = ?, 
            no_hp = ?, 
            jenis_anggota = ?, 
            alamat = ? 
        WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssssi", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        header("Location: data.php");
        exit;
    } else {
        die("Gagal mengupdate data: " . htmlspecialchars(mysqli_stmt_error($stmt)));
    }
} else {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}