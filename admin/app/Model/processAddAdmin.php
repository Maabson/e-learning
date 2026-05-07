<?php
session_start();
if (isset($_POST)) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $photo = "profil.png";
    $level = "user";

    $sql = "INSERT INTO admin(username,password,photo,level) VALUES(:username,:password,:photo,:level)";

    $stmt = $con->prepare($sql);

    $params = array(
        ":username" => $username,
        ":password" => $password,
        ":photo" => $photo,
        ":level" => $level
    );

    $Save = $stmt->execute($params);
    if ($Save) {
        $_SESSION['sukses'] = "admin sukses ditambahkan.";
        header('location: ?m=manageadmin');
    } else {
        $_SESSION['gagal'] = "admin gagal ditambahkan.";
        header('location: ?m=manageadmin');
    }
}


