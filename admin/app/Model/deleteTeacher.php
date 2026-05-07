<?php
session_start();
if (isset($_GET['teacher_id'], $_GET['token'])) {
    $teacher_id = base64_decode($_GET['teacher_id']);
    $token = $_GET['token'];

    $sql_photo = "SELECT * FROM teachers WHERE teacher_id=:teacher_id";
    $stmt_photo = $con->prepare($sql_photo);
    $params_photo = array(
        ":teacher_id" => $teacher_id
    );
    $stmt_photo->execute($params_photo);
    $row = $stmt_photo->fetch(PDO::FETCH_ASSOC);
    $photo_lama = $row['photo'];
    $target = $url . "upload/profil/" . $photo_lama;

    if ($token) {
        $sql = "DELETE FROM teachers WHERE teacher_id=:teacher_id";
        $stmt = $con->prepare($sql);
        $params = array(
            ":teacher_id" => $teacher_id
        );
        $hapus = $stmt->execute($params);

        if ($photo_lama != "profil.png") {
            unlink($target);
        }

        if ($hapus) {
            $_SESSION['sukses'] = "Teacher data deleted successfully.";
            header('location: ?m=manageTeacher');
        } else {
            $_SESSION['gagal'] = "Data teachers gagal di hapus.";
            header('location: ?m=manageTeacher');
        }
    }
}



