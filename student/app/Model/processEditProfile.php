<?php
session_start();
include "config/url.php";
if (isset($_POST)) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $name_file = $_FILES['photo']['name'];
    $tmp_file = $_FILES['photo']['tmp_name'];
    $ukuran_file = $_FILES['photo']['size'];
    $photo = uniqid() . $name_file;

    $ekstensi_diperbolehkan = array("png", "jpg", "jpeg");
    $x = explode(".", $name_file);
    $ekstensi = strtolower(end($x));

    $sql_photo = "SELECT * FROM students WHERE student_id=:student_id";
    $stmt_photo = $con->prepare($sql_photo);
    $params_photo = array(
        ":student_id" => $student_id
    );
    $stmt_photo->execute($params_photo);
    $row = $stmt_photo->fetch(PDO::FETCH_ASSOC);
    $photo_lama = $row['photo'];
    $target = $url . "upload/profil/" . $photo_lama;


    if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
        if ($ukuran_file != 0) {
            $sql = "UPDATE teachers SET  photo=:photo WHERE student_id=:student_id";

            $stmt = $con->prepare($sql);

            $params = array(
                ":student_id" => $student_id,
                ":photo" => $photo
            );

            if ($photo_lama != "profil.png") {
                unlink($target);
            }

            $Save = $stmt->execute($params);
            $move = move_uploaded_file($tmp_file, $url . "upload/profil/" . $photo);
            if ($Save && $move) {
                if (isset($_GET['username'])) {
                    $username = $_GET['username'];
                    $id = uniqid();
                    $akses = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                    $sql_logs = "INSERT INTO logs(id,akses,user)VALUES(:id,:akses,:user)";
                    $stmt_logs = $con->prepare($sql_logs);
                    $params = array(
                        ":id" => $id,
                        ":akses" => $akses,
                        ":user" => $username
                    );
                    $stmt_logs->execute($params);
                }

                $_SESSION['student_id'] = base64_encode($student_id);
                $_SESSION['password'] = base64_encode($password);
                $_SESSION['sukses'] = "Profil sukses diedit.";
                header('location: ?m=manageProfile');
            } else {
                $_SESSION['gagal'] = "Profil gagal diedit.";
                header('location: ?m=manageProfile');
            }
        } else {
            $_SESSION['gagal'] = "Ukuran file melebihi batas yang ditentukan.";
            header('location: ?m=editProfile');
        }
    } else {
        $_SESSION['gagal'] = "Ekstensi tidak diperbolehkan.";
        header('location: ?m=editProfile');
    }
}



