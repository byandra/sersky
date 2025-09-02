<?php

include 'conn.php';
$sql = "SELECT * FROM analisis_keamanan ORDER BY waktu DESC";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    echo "<script>alert('Data berhasil dihapus!');</script>";
}
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = $search ? "WHERE ip_address LIKE '%$search%' OR status LIKE '%$search%'" : '';
$sql = "SELECT * FROM analisis_keamanan $where ORDER BY waktu DESC";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    echo "<script>alert('Data berhasil dihapus!');</script>";
}
// Pagination setup
$perPage = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = $search ? "WHERE ip_address LIKE '%$search%' OR status LIKE '%$search%'" : '';

// Hitung total data
$sqlCount = "SELECT COUNT(*) FROM analisis_keamanan $where";
$resCount = mysqli_query($conn, $sqlCount);
$totalData = mysqli_fetch_row($resCount)[0];
$totalPages = ceil($totalData / $perPage);

// Ambil data sesuai halaman
$offset = ($page - 1) * $perPage;
$sql = "SELECT * FROM analisis_keamanan $where ORDER BY waktu DESC LIMIT $perPage OFFSET $offset";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    echo "<script>alert('Data berhasil dihapus!');</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Prediksi Serangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-gray-800 text-white shadow-lg">
            <div class="container mx-auto px-4 py-6 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-700 rounded-full flex items-center justify-center mr-3 shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 5.522 4.477 10 10 10s10-4.478 10-10c0-5.523-4.477-10-10-10zm-1.5 5a1.5 1.5 0 113 0v4.5a1.5 1.5 0 01-3 0V7zm1.5 10a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-red-500 to-orange-500">SERVER SECURITY SKY</h1>
                </div>
                <nav>
                    <ul class="flex space-x-6">
                        <li><a href="admin/dashboard.php" class="hover:text-red-400">Dashboard</a></li>
                        <li><a href="prediction.php" class="hover:text-red-400">Prediction</a></li>
                        <li><a href="history.php" class="text-red-400 font-semibold">History</a></li>
                        <li><a href="about.php" class="hover:text-red-400">About</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 bg-gray-800 text-white">
                    <h2 class="text-xl font-semibold">Riwayat Prediksi Serangan</h2>
                    <p class="mt-2 text-gray-300">Berikut adalah hasil-hasil prediksi serangan yang telah dilakukan oleh sistem.</p>
                </div>

                <div class="p-6">
                    <form method="get" class="mb-4 flex items-center gap-2">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari IP atau Status..." class="border border-gray-300 rounded px-3 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Cari</button>
                    </form>
                </div>

                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full table-auto text-sm">   
                            <tr>
                                <th class="py-3 px-6 text-left">Waktu</th>
                                <th class="py-3 px-6 text-left">IP Address</th>
                                <th class="py-3 px-6 text-left">Payload (KB)</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <?php
                            // Dummy data array
                            $datas = $data;
                            if (count($datas) == 0) {
                                echo "<tr class='border-b border-gray-200 hover:bg-gray-50'>
                                        <td class='py-3 px-6 text-center' colspan='5'>Tidak Ada Data</td>
                                     </tr>";
                            }else{
                                foreach ($datas as $row) {
                                    $statusColor = [
                                        "Danger" => "text-red-600 font-bold",
                                        "Moderate" => "text-yellow-600 font-semibold",
                                        "Safe" => "text-green-600 font-semibold",
                                    ][$row['status']];
                                    $timestamp = strtotime($row['waktu']);
                                    $date = date("d M Y, H:i", $timestamp);
                                    echo "<tr class='border-b border-gray-200 hover:bg-gray-50'>
                                            <td class='py-3 px-6'>{$date}</td>
                                            <td class='py-3 px-6'>{$row['ip_address']}</td>
                                            <td class='py-3 px-6'>{$row['payload_kb']} KB</td>
                                            <td class='py-3 px-6 {$statusColor}'>{$row['status']}</td>
                                            <td class='py-3 px-6'>
                                                <a href='detail_history.php?id={$row['id']}'>
                                                <button  class='bg-blue-500 hover:bg-blue-600 text-white text-xs py-1 px-3 rounded'>Detail</button>
                                                <a href='deleted_history.php?id={$row['id']}' 
                                                   onclick=`return confirm('Yakin ingin menghapus data ini?');`>
                                                   <button class='bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-3 rounded ml-2' >
                                                    Hapus
                                                   </button>
                                                </a>
                                            </td>
                                        </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
  <!-- Slide Navigation -->
                <div class="flex justify-center items-center gap-2 py-6">
                    <?php if ($page > 1): ?>
                        <a href="?search=<?= urlencode($search) ?>&page=<?= $page-1 ?>" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Sebelumnya</a>
                    <?php endif; ?>
                    <span class="px-4 py-2 text-gray-700 font-semibold">Halaman <?= $page ?> / <?= $totalPages ?></span>
                    <?php if ($page < $totalPages): ?>
                        <a href="?search=<?= urlencode($search) ?>&page=<?= $page+1 ?>" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </div>
<?php

include 'conn.php';
$sql = "SELECT * FROM analisis_keamanan";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Statistik real time
$totalRiwayat = mysqli_num_rows($result);

$sqlSerangan = "SELECT COUNT(*) FROM analisis_keamanan WHERE status = 'Danger'";
$resSerangan = mysqli_query($conn, $sqlSerangan);
$seranganTerdeteksi = mysqli_fetch_row($resSerangan)[0];

$sqlAman = "SELECT COUNT(*) FROM analisis_keamanan WHERE status = 'Safe'";
$resAman = mysqli_query($conn, $sqlAman);
$statusAman = mysqli_fetch_row($resAman)[0];

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    echo "<script>alert('Data berhasil dihapus!');</script>";
}

?>

            <!-- Statistik Ringkasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-gray-600 text-sm mb-2">Total Riwayat</h3>
                    <p class="text-3xl font-bold text-gray-800"><?= $totalRiwayat ?></p>
                </div>
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-gray-600 text-sm mb-2">Serangan Terdeteksi</h3>
                    <p class="text-3xl font-bold text-red-500"><?= $seranganTerdeteksi ?></p>
                </div>
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-gray-600 text-sm mb-2">Status Aman</h3>
                    <p class="text-3xl font-bold text-green-500"><?= $statusAman ?></p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <h2 class="text-lg font-semibold">WebShield AI</h2>
                        <p class="text-gray-400 mt-1">Riwayat Aktivitas Deteksi Serangan Web Server</p>
                    </div>
                    <div class="text-gray-400 text-sm">
                        <p>© 2023 WebShield AI - Semua data tersimpan aman</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
