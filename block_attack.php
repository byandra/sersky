<?php
include 'conn.php';
if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $sql = "UPDATE analisis_keamanan SET diblokir = 1, waktu_blokir = NOW() WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: formlogin.php');
    exit;
}
?>