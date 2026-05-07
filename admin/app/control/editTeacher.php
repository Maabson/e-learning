<?php
if (isset($_GET['teacher_id'], $_GET['token'])) {
    $teacher_id = base64_decode($_GET['teacher_id']);
    $sql = "SELECT * FROM teachers WHERE teacher_id=:teacher_id";
    $stmt = $con->prepare($sql);
    $params = array(
        ":teacher_id" => $teacher_id
    );
    $stmt->execute($params);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $name = $row['name'];
    $gender = $row['gender'];
    $birth_place = $row['birth_place'];
    $Date_lahir = $row['Date_lahir'];
    $Address = $row['Address'];
    $Phone Number = $row['Phone Number'];
    $password_teachers = $row['password'];
}
$title = "Edit teachers";
$main = VIEW . 'home.php';
$submain = VIEW . 'editTeacher.php';
include VIEW . 'index.php';



