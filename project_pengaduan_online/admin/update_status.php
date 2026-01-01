<?php
session_start();
include "config.php";

// (opsional) pastikan hanya admin
if ($_SESSION['role'] !== 'admin') {
    die("ACCESS DENIED");
}

$complaint_id = $_POST['complaint_id'];
$status = $_POST['status'];

$sql = "UPDATE pengaduan SET status='$status' WHERE id='$complaint_id'";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_complaints.php");
} else {
    echo "Gagal update status: " . mysqli_error($conn);
}
?>
