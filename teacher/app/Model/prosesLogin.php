<?php
session_start();
include 'config/token.php';

if (isset($_POST)) {
    $teacher_id = filter_input(INPUT_POST, '_teacher_id', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, '_password', FILTER_SANITIZE_STRING);

    // select from tabel admin
    $sql = "SELECT * FROM teachers WHERE teacher_id=:teacher_id AND password=:password";
    $stmt = $con->prepare($sql);
    $params = array(
        ":teacher_id" => $teacher_id,
        ":password" => $password
    );
    $stmt->execute($params);
    $cek = $stmt->fetchColumn();

    // select data teachers 
    $sql_teachers = "SELECT * FROM teachers WHERE teacher_id=:teacher_id AND password=:password";
    $stmt_teachers = $con->prepare($sql_teachers);
    $params_teachers = array(
        ":teacher_id" => $teacher_id,
        ":password" => $password
    );
    $stmt_teachers->execute($params_teachers);
    $row = $stmt_teachers->fetch(PDO::FETCH_ASSOC);
    $username = $row['name'];

    if ($cek > 0) {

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

        $_SESSION['teacher_id'] = base64_encode($teacher_id);
        $_SESSION['username'] = base64_encode($username);
        $_SESSION['password'] = base64_encode($password);
        $_SESSION['token'] = get_token(50);
        header('location: ?m=home');
    } else {
        $_SESSION['gagal'] = "teacher_id dan Password salah.";
        header('location: ?m=logsin');
    }
    echo $teacher_id . "/" . $password;
}

