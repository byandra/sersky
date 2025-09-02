<?php
include 'conn.php';
// Statistik singkat
$sqlTotal = "SELECT COUNT(*) FROM analisis_keamanan WHERE diblokir = 1";
$resTotal = mysqli_query($conn, $sqlTotal);
echo mysqli_fetch_row($resTotal)[0];
?>