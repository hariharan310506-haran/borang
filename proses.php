<?php

session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "db_permohonan");

// Semak sambungan
if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

// Ambil data daripada borang
$nama = $_POST['nama'];
$no_ic = $_POST['no_ic'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];
$tujuan = $_POST['tujuan'];

// Simpan dalam SESSION
$_SESSION['permohonan'] = [
    'nama' => $nama,
    'no_ic' => $no_ic,
    'email' => $email,
    'telefon' => $telefon,
    'tujuan' => $tujuan
];

// Simpan dalam COOKIES
setcookie("nama_permohonan", $nama, time() + 86400, "/");

// Simpan dalam MYSQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan
    (nama, no_ic, email, telefon, tujuan)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssss",
    $nama,
    $no_ic,
    $email,
    $telefon,
    $tujuan
);

$stmt->execute();

$stmt->close();
$conn->close();

// Kembali ke index.php
header("Location: index.php");
exit();

?>