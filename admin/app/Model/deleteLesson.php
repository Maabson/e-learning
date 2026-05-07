<?php
session_start();
if (isset($_GET['id'], $_GET['token'])) {
    $id = base64_decode($_GET['id']);
    $token = $_GET['token'];
    if ($token) {
        $sql = "DELETE FROM lessons WHERE id=:id";
        $stmt = $con->prepare($sql);
        $params = array(
            ":id" => $id
        );
        $hapus = $stmt->execute($params);
        if ($hapus) {
            $_SESSION['sukses'] = "Subject deleted successfully.";
            header('location: ?m=manageSubject');
        } else {
            $_SESSION['gagal'] = "Subject gagal di hapus.";
            header('location: ?m=manageSubject');
        }
    }
}



