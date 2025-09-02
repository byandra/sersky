<?php
include 'conn.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: formlogin.php');
    exit;
}
$ip_address = $_POST['ip_address'];
$payload_kb = floatval($_POST['payload_kb']);
$jenis_serangan = $_POST['jenis_serangan'] ?? '-';
$lokasi = $_POST['lokasi'] ?? '-';

// Logika analisis sederhana
if ($payload_kb >= 500) {
    $status = "Danger";
    $rekomendasi = "Blokir IP segera dan lakukan audit keamanan.";
    $level = 'HIGH';
    $diblokir = 1;
} elseif ($payload_kb >= 250) {
    $status = "Moderate";
    $rekomendasi = "Pantau aktivitas IP dan lakukan validasi tambahan.";
    $level = 'MED';
    $diblokir = 0;
} else {
    $status = "Safe";
    $rekomendasi = "Tidak ada tindakan diperlukan.";
    $level = 'LOW';
    $diblokir = 0;
}

$query = "INSERT INTO analisis_keamanan (ip_address, payload_kb, status, rekomendasi,jenis_serangan, lokasi, level, diblokir) VALUES (? ,?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param(
    'sdsssssi',
    $ip_address,
    $payload_kb,
    $status,
    $rekomendasi,
    $jenis_serangan,
    $lokasi,
    $level,
    $diblokir
);

if ($stmt->execute()) {
    echo "sukses";
} else {
    echo "gagal";
}
?>
