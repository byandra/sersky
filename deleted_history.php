<?php
include 'conn.php';
session_start();
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitasi input

    $stmt = $conn->prepare("DELETE FROM analisis_keamanan WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: history.php?msg=deleted");
        exit;
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID tidak ditemukan.";
}

$conn->close();
?>
