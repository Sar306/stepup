<?php
include('koneksi.php');

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$no_hp    = $_POST['no_hp'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$cek = $conn->prepare("SELECT id_user FROM pembeli WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo "<script>alert('Email sudah terdaftar!'); window.location='../registrasi.php';</script>";
    exit;
}

$stmt = $conn->prepare("INSERT INTO pembeli (nama, email, password, no_telp) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama, $email, $password, $no_hp);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil, silakan login'); window.location='../login.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal!'); window.location='../registrasi.php';</script>";
}
$conn->close();
?>