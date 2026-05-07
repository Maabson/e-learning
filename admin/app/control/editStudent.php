<?php
if (isset($_GET['student_id'], $_GET['token'])) {
    $student_id = base64_decode($_GET['student_id']);
    $sql = "SELECT * FROM students WHERE student_id=:student_id";
    $stmt = $con->prepare($sql);
    $params = array(
        ":student_id" => $student_id
    );
    $stmt->execute($params);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $name = $row['name'];
    $gender = $row['gender'];
    $Date_lahir = $row['Date_lahir'];
    $birth_place = $row['birth_place'];
    $Address = $row['Address'];
    $Phone Number = $row['Phone Number'];
    $password_students = $row['password'];
}
$title = "Edit students";
$main = VIEW . 'home.php';
$submain = VIEW . 'editStudent.php';
include VIEW . 'index.php';



