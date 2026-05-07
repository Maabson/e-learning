<?php
session_start();
if (isset($_GET['username'], $_GET['token'])) {
    $username = base64_decode($_GET['username']);

    $sql_photo = "SELECT * FROM admin WHERE username=:username";
    $stmt_photo = $con->prepare($sql_photo);
    $params_photo = array(
        ":username" => $username
    );
    $stmt_photo->execute($params_photo);
    $row = $stmt_photo->fetch(PDO::FETCH_ASSOC);
    $photo_lama = $row['photo'];
    $target = $url . "upload/profil/" . $photo_lama;

    $token = $_GET['token'];
    if ($token) {
        $sql = "DELETE FROM admin WHERE username=:username";
        $stmt = $con->prepare($sql);
        $params = array(
            ":username" => $username
        );
        $hapus = $stmt->execute($params);

        if ($photo_lama != "profil.png") {
            unlink($target);
        }

        if ($hapus) {
            $_SESSION['sukses'] = "admin data deleted successfully.";
            header('location: ?m=manageadmin');
        } else {
            $_SESSION['gagal'] = "Data admin gagal di hapus.";
            header('location: ?m=manageadmin');
        }
    }
}


