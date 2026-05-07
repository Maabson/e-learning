<?php
session_start();

$sql = "DELETE FROM logs";
$stmt = $con->prepare($sql);
$hapus = $stmt->execute();
if ($hapus) {
    $_SESSION['sukses'] = "logs data deleted successfully.";
    header('location: ?m=logs');
} else {
    $_SESSION['gagal'] = "Data logs gagal di hapus.";
    header('location: ?m=logs');
}


