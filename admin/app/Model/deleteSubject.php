<?php
session_start();
if (isset($_GET['Class'], $_GET['token'])) {
    $Class = base64_decode($_GET['Class']);
    $token = $_GET['token'];
    if ($token) {
        $sql = "DELETE FROM Class_subjects WHERE Class=:Class";
        $stmt = $con->prepare($sql);
        $params = array(
            ":Class" => $Class
        );
        $hapus = $stmt->execute($params);
        if ($hapus) {
            $_SESSION['sukses'] = "Class Subject deleted successfully.";
            header('location: ?m=listSubjects');
        } else {
            $_SESSION['gagal'] = "subjects Class gagal di hapus.";
            header('location: ?m=listSubjects');
        }
    }
}



