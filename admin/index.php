<?php
include '../conn.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: formlogin.php');
    exit;
}
// Statistik singkat
$sqlTotal = "SELECT COUNT(*) FROM analisis_keamanan";
$resTotal = mysqli_query($conn, $sqlTotal);
$totalSerangan = mysqli_fetch_row($resTotal)[0];

$sqlBlocked = "SELECT COUNT(*) FROM analisis_keamanan WHERE diblokir = 1";
$resBlocked = mysqli_query($conn, $sqlBlocked);
$totalBlocked = mysqli_fetch_row($resBlocked)[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SecuritySky - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 max-w-lg w-full text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Selamat Datang di SecuritySky</h1>
        <p class="text-gray-600 mb-6">Platform monitoring dan mitigasi serangan siber secara real time.</p>
        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="bg-gray-100 rounded-lg p-4">
                <h3 class="text-gray-400 text-sm mb-1">Total Serangan</h3>
                <p class="text-2xl font-bold text-red-500"><?= $totalSerangan ?></p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4">
                <h3 class="text-gray-400 text-sm mb-1">Diblokir</h3>
                <p class="text-2xl font-bold text-green-500"><?= $totalBlocked ?></p>
            </div>
        </div>
        <a href="formlogin.php" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">Masuk Dashboard</a>
    </div>
</body>
</html>