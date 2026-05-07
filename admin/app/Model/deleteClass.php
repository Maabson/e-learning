<?php
session_start();
if (isset($_GET['id'], $_GET['token'])) {
    $id = base64_decode($_GET['id']);
    $token = $_GET['token'];
    if ($token) {
        $sql = "DELETE FROM Class WHERE id=:id";
        $stmt = $con->prepare($sql);
        $params = array(
            ":id" => $id
        );
        $hapus = $stmt->execute($params);
        if ($hapus) {
            $_SESSION['sukses'] = "Data Class berhasil di hapus.";
            header('location: ?m=manageClass');
        } else {
            $_SESSION['gagal'] = "Data Class gagal di hapus.";
            header('location: ?m=manageClass');
        }
    }
}


