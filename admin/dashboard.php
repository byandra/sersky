<?php

include '../conn.php';
// Cek apakah user sudah login sebagai admin
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: formlogin.php');
    exit;
}
// Total Serangan
$sqlTotal = "SELECT COUNT(*) FROM analisis_keamanan WHERE diblokir = 1";
$resTotal = mysqli_query($conn, $sqlTotal);
$totalSerangan = mysqli_fetch_row($resTotal)[0];

// Total Diblokir
$sqlBlocked = "SELECT COUNT(*) FROM analisis_keamanan WHERE diblokir = 0";
$resBlocked = mysqli_query($conn, $sqlBlocked);
$totalBlocked = mysqli_fetch_row($resBlocked)[0];

// Jenis Serangan (pie chart)
$sqlJenis = "SELECT jenis_serangan, COUNT(*) as jumlah FROM analisis_keamanan GROUP BY jenis_serangan";
$resJenis = mysqli_query($conn, $sqlJenis);
$jenisLabels = [];
$jenisCounts = [];
while ($row = mysqli_fetch_assoc($resJenis)) {
    $jenisLabels[] = $row['jenis_serangan'] ?: 'Lainnya';
    $jenisCounts[] = $row['jumlah'];
}
// Timeline Serangan 24 Jam Terakhir (line chart)
$timelineLabels = [];
$timelineCounts = [];
for ($i = 0; $i < 24; $i++) {
    $hour = str_pad($i, 2, '0', STR_PAD_LEFT);
    $timelineLabels[] = "$hour:00";
    $sqlHour = "SELECT COUNT(*) FROM analisis_keamanan WHERE HOUR(waktu) = $i AND DATE(waktu) = CURDATE()";
    $resHour = mysqli_query($conn, $sqlHour);
    $timelineCounts[] = $resHour ? mysqli_fetch_row($resHour)[0] : 0;
}

// Alert Panel (serangan terbaru yang belum diblokir)
$sqlAlert = "SELECT * FROM analisis_keamanan WHERE diblokir = 0 ORDER BY waktu DESC LIMIT 5";
$resAlert = mysqli_query($conn, $sqlAlert);
$alerts = [];
while ($row = mysqli_fetch_assoc($resAlert)) {
    $alerts[] = $row;
}

// Ambil 10 serangan aktif terbaru beserta lokasi
$sqlMap = "SELECT lokasi, jenis_serangan, waktu FROM analisis_keamanan WHERE lokasi IS NOT NULL AND lokasi != '' ORDER BY waktu DESC LIMIT 10";
$resMap = mysqli_query($conn, $sqlMap);
$attackLocations = [];
while ($row = mysqli_fetch_assoc($resMap)) {
    $attackLocations[] = $row;
}
// Hitung serangan aktif 30 menit terakhir
$sqlSeverity = "SELECT COUNT(*) FROM analisis_keamanan WHERE diblokir = 0 AND waktu >= (NOW() - INTERVAL 30 MINUTE)";
$resSeverity = mysqli_query($conn, $sqlSeverity);
$activeAttacks = mysqli_fetch_row($resSeverity)[0];

// Tentukan level severity
if ($activeAttacks >= 10) {
    $severityLevel = 'HIGH ALERT';
    $severityColor = 'text-red-400';
} elseif ($activeAttacks >= 5) {
    $severityLevel = 'MEDIUM ALERT';
    $severityColor = 'text-yellow-400';
} else {
    $severityLevel = 'LOW ALERT';
    $severityColor = 'text-green-400';
}
// Ambil waktu respon rata-rata
$sqlRespon = "SELECT AVG(TIMESTAMPDIFF(SECOND, waktu, waktu_blokir)) as avg_respon FROM analisis_keamanan WHERE waktu_blokir IS NOT NULL";
$resRespon = mysqli_query($conn, $sqlRespon);
$rowRespon = mysqli_fetch_assoc($resRespon);
$avgRespon = $rowRespon['avg_respon'] ? round($rowRespon['avg_respon'], 2) : 0;
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Security Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #1a2035;
            --secondary: #2a304f;
            --danger: #ff4757;
            --warning: #eccc68;
            --success: #2ed573;
            --info: #1e90ff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--primary);
            color: white;
        }

        .glow {
            box-shadow: 0 0 15px rgba(46, 213, 115, 0.5);
        }

        .card {
            background: var(--secondary);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .attack-map {
            background-image: url('https://placehold.co/800x400/2a304f/white?text=World+Attack+Map');
            background-size: cover;
            background-position: center;
        }

        .severity-bar {
            height: 8px;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--success) 60%, var(--warning) 60% 100%);
        }

        .alert-item {
            border-left: 4px solid var(--danger);
        }

        .nav-item.active {
            border-bottom: 3px solid var(--info);
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <div class="flex items-center space-x-4">
                <i class="fas fa-shield-alt text-3xl text-blue-400"></i>
                <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-red-500 to-orange-500">SERVER SECURITY SKY</h1>
            </div>
            <div class="flex items-center space-x-6">
                <div class="text-right">
                    <div id="datetime" class="text-sm"></div>
                    <div class="flex items-center text-green-400">
                        <div class="w-3 h-3 rounded-full bg-green-400 mr-2 glow"></div>
                        <span>SERVER ONLINE</span>
                    </div>
                </div>
                <button    class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg"
                     onclick="window.location.reload();"
                        title="Refresh Dashboard">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="mb-8">
            <ul class="flex space-x-8">
                <li class="nav-item active font-semibold pb-2">
                <a href="dashboard.php" class="text-white">Dashboard</a>
                </li>
                <li class="nav-item text-gray-400 hover:text-white cursor-pointer pb-2">
                <a href="../prediction.php" class="text-gray-400 hover:text-white">Prediction</a>
                </li>
                <li class="nav-item text-gray-400 hover:text-white cursor-pointer pb-2">
                <a href="../history.php" class="text-gray-400 hover:text-white">History</a>
                </li>
                <li class="nav-item text-gray-400 hover:text-white cursor-pointer pb-2">
                <a href="../about.php" class="text-gray-400 hover:text-white">About</a>
                <li><a href="logout.php" class="hover:text-red-400">Logout</a></li>
                </li>
            </ul>
        </nav>

       <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Serangan -->
        <div class="card p-6 flex flex-col justify-between h-40">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-gray-400 mb-1">Total Serangan</h3>
                    <p class="text-3xl font-bold"><?= $totalSerangan ?></p>
                </div>
                <i class="fas fa-fire text-red-400 text-2xl"></i>
            </div>
            <span class="mt-2 text-sm text-red-400"><?= $totalSerangan ?> aktif</span>
        </div>
        <!-- Diblokir -->
        <div class="card p-6 flex flex-col justify-between h-40">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-gray-400 mb-1">Serangan Diblokir</h3>
                    <p class="text-3xl font-bold"><?= $totalBlocked ?></p>
                </div>
                <i class="fas fa-shield-alt text-green-400 text-2xl"></i>
            </div>
            <span class="mt-2 text-sm text-green-400"><?= $totalBlocked ?> sudah diblokir</span>
        </div>
        <!-- Jenis Serangan -->
        <div class="card p-6 flex flex-col justify-between h-40">
            <h3 class="text-gray-400 mb-1">Jenis Serangan</h3>
            <div class="flex flex-wrap gap-2 mt-2">
                <?php foreach ($jenisLabels as $i => $label): ?>
                    <span class="bg-gray-700 text-white px-2 py-1 rounded text-xs"><?= $label ?>: <?= $jenisCounts[$i] ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- Waktu Respon -->
        <div class="card p-6 flex flex-col justify-between h-40">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-gray-400 mb-1">Waktu Respon</h3>
                    <p class="text-3xl font-bold"><?= $avgRespon ?> <small class="text-sm">detik</small></p>
                </div>
                <i class="fas fa-stopwatch text-blue-400 text-2xl"></i>
            </div>
            <span class="mt-2 text-blue-400 text-sm">Rata-rata respon blokir</span>
        </div>
    </div>

    <!-- Main Content: Chart & Map -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Attack Map -->
        <div class="card p-0 rounded-xl attack-map h-80 relative overflow-hidden lg:col-span-1">
            <img src="https://placehold.co/800x400/2a304f/white?text=World+Attack+Map"
                 alt="Peta serangan dunia"
                 class="absolute inset-0 w-full h-full object-cover rounded-xl" />
            <?php foreach ($attackLocations as $loc): ?>
                <div class="absolute" style="top:<?= rand(10,70) ?>%; left:<?= rand(10,90) ?>%;">
                    <span class="block w-4 h-4 bg-red-500 rounded-full border-2 border-white shadow-lg"></span>
                    <span class="text-xs text-white bg-black bg-opacity-60 px-2 py-1 rounded absolute left-5 top-0"><?= htmlspecialchars($loc['lokasi']) ?> (<?= htmlspecialchars($loc['jenis_serangan']) ?>)</span>
                </div>
            <?php endforeach; ?>
            <div class="relative z-10 text-center p-4 bg-black bg-opacity-60 rounded-lg absolute bottom-4 left-1/2 transform -translate-x-1/2">
                <h3 class="text-xl font-bold mb-2">Live Attack Map</h3>
                <p class="text-sm text-gray-300"><?= count($attackLocations) ?> active attacks being detected</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Attack Types Chart -->
            <div class="card p-6 flex flex-col justify-between h-80">
                <h3 class="text-gray-400 mb-2 text-lg font-semibold">Distribusi Jenis Serangan</h3>
                <p class="text-sm text-gray-300 mb-4">Persentase masing-masing jenis serangan yang terdeteksi hari ini.</p>
                <div class="flex-1 flex items-center justify-center">
                    <canvas id="attackTypesChart" class="w-full" style="height:125px;max-height:125px;"></canvas>
                </div>
            </div>
            <!-- Timeline Chart -->
            <div class="card p-6 flex flex-col justify-between h-80">
                <h3 class="text-gray-400 mb-2 text-lg font-semibold">Serangan 24 Jam Terakhir</h3>
                <p class="text-sm text-gray-300 mb-4">Grafik jumlah serangan per jam selama 24 jam terakhir.</p>
                <div class="flex-1 flex items-center justify-center">
                    <canvas id="timelineChart" class="w-full h-64"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Severity & Alert Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Severity Status -->
        <div class="card p-6 flex flex-col justify-between h-56">
            <div class="flex justify-between items-center mb-2">
                <h3 class="text-lg font-semibold">Tingkat Ancaman: <span class="<?= $severityColor ?>"><?= $severityLevel ?></span></h3>
                <span class="text-sm text-gray-400">Update: <span id="update-time"><?= date('H:i:s') ?></span></span>
            </div>
            <p class="text-sm mb-4 text-gray-300">Deteksi <span class="font-bold"><?= $activeAttacks ?></span> serangan aktif dalam 30 menit terakhir</p>
            <div class="severity-bar w-full mb-2"></div>
            <div class="flex justify-between text-xs text-gray-400">
                <span>LOW</span>
                <span>HIGH</span>
            </div>
            <div class="mt-4 flex items-center">
                <i class="fas fa-info-circle <?= $severityColor ?> mr-2"></i>
                <p class="text-sm">
                    <?php
                    if ($severityLevel === 'HIGH ALERT') {
                        echo "Segera periksa firewall dan lakukan mitigasi!";
                    } elseif ($severityLevel === 'MEDIUM ALERT') {
                        echo "Disarankan: Periksa aturan firewall dan perbarui sistem deteksi";
                    } else {
                        echo "Sistem dalam kondisi aman, tetap monitor secara berkala.";
                    }
                    ?>
                </p>
            </div>
        </div>

        <!-- Alert Panel -->
        <div class="lg:col-span-2 card p-6 h-56 overflow-y-auto">
            <div class="flex justify-between items-center mb-4 px-2">
                <h3 class="text-lg font-semibold text-red-400">ACTIVE THREATS</h3>
                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full"><?= count($alerts) ?> New</span>
            </div>
            <div class="space-y-4 pr-2">
                <?php foreach ($alerts as $alert): ?>
                <div class="alert-item bg-opacity-10 bg-red-500 p-3 rounded-lg">
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium"><?= date('H:i:s', strtotime($alert['waktu'])) ?></span>
                        <span class="text-xs bg-red-500 text-white px-2 py-0.5 rounded-full"><?= strtoupper($alert['level'] ?? $alert['status']) ?></span>
                    </div>
                    <p class="text-sm mb-1"><?= htmlspecialchars($alert['ip_address']) ?> - <?= htmlspecialchars($alert['jenis_serangan'] ?? $alert['status']) ?></p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-400">Payload: <?= htmlspecialchars($alert['payload_kb']) ?> KB</span>
                        <button class="text-xs bg-red-600 hover:bg-red-700 px-2 py-1 rounded block-btn" data-id="<?= $alert['id'] ?>">BLOCK</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
    <script>
        // Update datetime
        function updateDateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('datetime').textContent = now.toLocaleDateString('id-ID', options);
        }
        updateDateTime();
        setInterval(updateDateTime, 60000);

        // Attack Types Chart
         const jenisLabels = <?= json_encode($jenisLabels) ?>;
    const jenisCounts = <?= json_encode($jenisCounts) ?>;

    const attackTypesCtx = document.getElementById('attackTypesChart').getContext('2d');
    const attackTypesChart = new Chart(attackTypesCtx, {
        type: 'doughnut',
        data: {
            labels: jenisLabels,
            datasets: [{
                data: jenisCounts,
                backgroundColor: [
                    '#ff4757',
                    '#eccc68',
                    '#1e90ff',
                    '#7bed9f',
                    '#57606f'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        color: '#fff',
                        font: {
                            family: 'Segoe UI'
                        }
                    }
                }
            },
            cutout: '70%'
        }
    });

        // Timeline Chart
    const timelineLabels = <?= json_encode($timelineLabels) ?>;
    const timelineCounts = <?= json_encode($timelineCounts) ?>;
    const timelineCtx = document.getElementById('timelineChart').getContext('2d');
    const timelineChart = new Chart(timelineCtx, {
        type: 'line',
        data: {
            labels: timelineLabels,
            datasets: [{
                label: 'Jumlah Serangan',
                data: timelineCounts,
                borderColor: '#ff4757',
                backgroundColor: 'rgba(255, 71, 87, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#ff4757'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: '#fff'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: '#fff'
                    }
                }
            }
        }
    });
        // Simulate real-time updates
      setInterval(() => {
    fetch('../get_total_serangan.php')
        .then(res => res.text())
        .then(val => {
            document.querySelector('.card:nth-child(1) p.text-3xl').textContent = val;
        });
}, 5000);
        // Simulate real-time updates for blocked attack
         // Block button functionality (PASTIKAN DI LUAR CHART)
    document.querySelectorAll('.block-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            fetch('../block_attack.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + id
            })
            .then(res => res.text())
            .then(res => {
                if (res === 'success') {
                    this.textContent = 'BLOCKED';
                    this.classList.remove('bg-red-600');
                    this.classList.add('bg-green-600');
                    this.disabled = true;
                } else {
                    alert('Gagal memblokir!');
                }
            });
        });
        setInterval(() => {
    fetch('../get_severity_status.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('.severity-status-level').textContent = data.level;
            document.querySelector('.severity-status-level').className = data.color + ' severity-status-level';
            document.getElementById('update-time').textContent = data.time;
            document.querySelector('.severity-status-count').textContent = data.count;
            document.querySelector('.severity-status-info').textContent = data.info;
        });
}, 10000);
    });
    </script>
</body>
</html>