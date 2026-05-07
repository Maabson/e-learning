<?php
session_start();
if (isset($_GET['student_id'], $_GET['token'])) {
    $student_id = base64_decode($_GET['student_id']);
    $token = $_GET['token'];

    $sql_photo = "SELECT * FROM students WHERE student_id=:student_id";
    $stmt_photo = $con->prepare($sql_photo);
    $params_photo = array(
        ":student_id" => $student_id
    );
    $stmt_photo->execute($params_photo);
    $row = $stmt_photo->fetch(PDO::FETCH_ASSOC);
    $photo_lama = $row['photo'];
    $target = $url . "upload/profil/" . $photo_lama;

    if ($token) {
        $sql = "DELETE FROM students WHERE student_id=:student_id";
        $stmt = $con->prepare($sql);
        $params = array(
            ":student_id" => $student_id
        );
        $hapus = $stmt->execute($params);

        if ($photo_lama != "profil.png") {
            unlink($target);
        }

        if ($hapus) {
            $_SESSION['sukses'] = "Student data deleted successfully.";
            header('location: ?m=manageStudent');
        } else {
            $_SESSION['gagal'] = "Data students gagal di hapus.";
            header('location: ?m=manageStudent');
        }
    }
}



