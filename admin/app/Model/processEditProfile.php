<?php
session_start();
include "config/url.php";
if (isset($_POST)) {
    $usernameLama = $_POST['usernameLama'];
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $password_default = $_POST['password'];

    $name_file = $_FILES['photo']['name'];
    $tmp_file = $_FILES['photo']['tmp_name'];
    $ukuran_file = $_FILES['photo']['size'];
    $photo = uniqid() . $name_file;

    $ekstensi_diperbolehkan = array("png", "jpg", "jpeg");
    $x = explode(".", $name_file);
    $ekstensi = strtolower(end($x));

    $sql_photo = "SELECT * FROM admin WHERE username=:usernamephoto";
    $stmt_photo = $con->prepare($sql_photo);
    $params_photo = array(
        ":usernamephoto" => $usernameLama
    );
    $stmt_photo->execute($params_photo);
    $row = $stmt_photo->fetch(PDO::FETCH_ASSOC);
    $photo_lama = $row['photo'];
    $target = $url . "upload/profil/" . $photo_lama;


    if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
        if ($ukuran_file != 0) {
            $sql = "UPDATE admin SET username=:username, password=:password, photo=:photo WHERE username=:usernameLama";

            $stmt = $con->prepare($sql);

            $params = array(
                "usernameLama" => $usernameLama,
                ":username" => $username,
                ":password" => $password,
                ":photo" => $photo
            );

            if ($photo_lama != "profil.png") {
                unlink($target);
            }

            $Save = $stmt->execute($params);
            $move = move_uploaded_file($tmp_file, $url . "upload/profil/" . $photo);
            if ($Save || $move) {
                $_SESSION['password'] = $password;
                $_SESSION['password_default'] = base64_encode($password_default);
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



