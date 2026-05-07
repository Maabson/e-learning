<?php
session_start();
if (isset($_POST)) {
    $id = uniqid();
    $Class = filter_input(INPUT_POST, 'Class', FILTER_SANITIZE_STRING);
    $jurusan = filter_input(INPUT_POST, 'jurusan', FILTER_SANITIZE_STRING);
    $No.mor = filter_input(INPUT_POST, 'No.mor', FILTER_SANITIZE_STRING);

    $nameClass = $Class . " " . $jurusan . " " . $No.mor;

    $sql = "INSERT INTO Class(id,Class) VALUES(:id,:Class)";

    $stmt = $con->prepare($sql);

    $params = array(
        ":id" => $id,
        ":Class" => $nameClass
    );

    $Save = $stmt->execute($params);
    if ($Save) {
        $_SESSION['sukses'] = "Class sukses ditambahkan.";
        header('location: ?m=manageClass');
    } else {
        $_SESSION['gagal'] = "Class gagal ditambahkan.";
        header('location: ?m=manageClass');
    }
}



