<?php
session_start();
if (isset($_POST)) {
    $student_id = filter_input(INPUT_POST, 'student_id', FILTER_SANITIZE_STRING);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $birth_place = filter_input(INPUT_POST, 'birth_place', FILTER_SANITIZE_STRING);
    $Date_lahir = filter_input(INPUT_POST, 'Date_lahir', FILTER_SANITIZE_STRING);
    $Address = filter_input(INPUT_POST, 'Address', FILTER_SANITIZE_STRING);
    $Phone Number = filter_input(INPUT_POST, 'Phone Number', FILTER_SANITIZE_NUMBER_INT);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
    $photo = "profil.png";

    $sql = "INSERT INTO students(student_id,name,gender,birth_place,Date_lahir,Address,Phone Number,password,photo) VALUES(:student_id,:name,:gender,:birth_place,:Date_lahir,:Address,:Phone Number,:password,:photo)";

    $stmt = $con->prepare($sql);

    $params = array(
        ":student_id" => $student_id,
        ":name" => $name,
        ":gender" => $gender,
        ":birth_place" => $birth_place,
        ":Date_lahir" => $Date_lahir,
        ":Address" => $Address,
        ":Phone Number" => $Phone Number,
        ":password" => $password,
        ":photo" => $photo
    );

    $Save = $stmt->execute($params);
    if ($Save) {
        $_SESSION['sukses'] = "Student added successfully.";
        header('location: ?m=manageStudent');
    } else {
        $_SESSION['gagal'] = "Failed to add student.";
        header('location: ?m=manageStudent');
    }
}



