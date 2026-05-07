<?php
session_start();
include 'config/token.php';

if (isset($_POST)) {
    $student_id = filter_input(INPUT_POST, '_student_id', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, '_password', FILTER_SANITIZE_STRING);

    // select from tabel students
    $sql = "SELECT * FROM students WHERE student_id=:student_id AND password=:password";
    $stmt = $con->prepare($sql);
    $params = array(
        ":student_id" => $student_id,
        ":password" => $password
    );
    $stmt->execute($params);
    $cek = $stmt->fetchColumn();
    // select data students 
    $sql_students = "SELECT * FROM students WHERE student_id=:student_id AND password=:password";
    $stmt_students = $con->prepare($sql_students);
    $params_students = array(
        ":student_id" => $student_id,
        ":password" => $password
    );
    $stmt_students->execute($params_students);
    $row = $stmt_students->fetch(PDO::FETCH_ASSOC);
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

        $_SESSION['student_id'] = base64_encode($student_id);
        $_SESSION['username'] = base64_encode($username);
        $_SESSION['password'] = base64_encode($password);
        $_SESSION['token'] = get_token(50);
        header('location: ?m=home');
    } else {
        $_SESSION['gagal'] = "student_id dan Password salah.";
        header('location: ?m=logsin');
    }
    echo $student_id . "/" . $password;
}

