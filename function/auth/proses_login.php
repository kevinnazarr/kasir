<?php
session_start();
include '../../include/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$query = "SELECT * FROM kasir_user WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == "Admin") {
        header("Location: ../../admin/dashboard_admin.php");
        exit();
    } elseif ($data['level'] == "Kasir") {
        header("Location: ../../kasir/dashboard_kasir.php");
        exit();
    } else {
        header("Location: ../../index.php?pesan=gagal");
        exit();
    }
} else {
    header("Location: ../../index.php?pesan=gagal");
    exit();
}
