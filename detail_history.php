<?php
include 'conn.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM analisis_keamanan WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!');window.location='history.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Riwayat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-lg mx-auto">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Detail Riwayat Prediksi</h2>
            <div class="mb-2"><span class="font-semibold">Waktu:</span> <?= date("d M Y, H:i", strtotime($data['waktu'])) ?></div>
            <div class="mb-2"><span class="font-semibold">IP Address:</span> <?= htmlspecialchars($data['ip_address']) ?></div>
            <div class="mb-2"><span class="font-semibold">Payload (KB):</span> <?= htmlspecialchars($data['payload_kb']) ?> KB</div>
            <div class="mb-2"><span class="font-semibold">Status:</span> <?= htmlspecialchars($data['status']) ?></div>
            <a href="history.php" class="mt-6 inline-block bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Kembali</a>
        </div>
    </div>
</body>
</html>