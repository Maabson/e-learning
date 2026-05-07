<?php
session_start();
if (isset($_POST)) {
    $id = uniqid();
    $namelessons = filter_input(INPUT_POST, 'namelessons', FILTER_SANITIZE_STRING);
    $teacher_id = filter_input(INPUT_POST, 'teacher_id', FILTER_SANITIZE_STRING);


    $sql = "INSERT INTO lessons(id,namelessons,teacher_id) VALUES(:id,:namelessons,:teacher_id)";

    $stmt = $con->prepare($sql);

    $params = array(
        ":id" => $id,
        ":namelessons" => $namelessons,
        ":teacher_id" => $teacher_id
    );

    $Save = $stmt->execute($params);
    if ($Save) {
        $_SESSION['sukses'] = "Subject sukses ditambahkan.";
        header('location: ?m=manageSubject');
    } else {
        $_SESSION['gagal'] = "Subject gagal ditambahkan.";
        header('location: ?m=manageSubject');
    }
}



