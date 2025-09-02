<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip_address = $_POST['ip_address'];
    $payload_kb = floatval($_POST['payload_kb']);

    // Aturan klasifikasi sederhana (ubah sesuai kebutuhanmu)
    if ($payload_kb < 50) {
        $status = 'Safe';
        $rekomendasi = 'Lalu lintas jaringan normal.';
    } elseif ($payload_kb >= 50 && $payload_kb <= 200) {
        $status = 'Moderate';
        $rekomendasi = 'Periksa aktivitas jaringan untuk kemungkinan anomali.';
    } else {
        $status = 'Danger';
        $rekomendasi = 'Trafik mencurigakan! Segera lakukan pengecekan.';
    }

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO tb_prediksi_payload (ip_address, payload_kb, status, rekomendasi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $ip_address, $payload_kb, $status, $rekomendasi);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Akses tidak valid.";
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <!-- Tombol/fungsi khusus admin -->
<?php endif; ?>
?>
