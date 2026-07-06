<?php
$host     = "localhost";
$user     = "root";
$password = "kevinnazar"; 
$database = "db_kasir";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($conn, "utf8mb4");
    
} catch (mysqli_sql_exception $e) {
    error_log("Koneksi Gagal: " . $e->getMessage());
    die("Mohon maaf, koneksi database terganggu. Silakan coba lagi nanti.");
}
?>