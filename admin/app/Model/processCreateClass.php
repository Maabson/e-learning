<?php
session_start();
if (isset($_POST)) {
    $jumlah_post = $_POST['jumlah_post'];

    for ($x = 0; $x < $jumlah_post; $x++) {
        $Class = $_POST['Class'];
        $teacher_id = $_POST['teacher_id'];
        $student_id = $_POST['student_id' . $x];

        $sql = "INSERT INTO Class_students(Class,teacher_id,student_id) VALUES('$Class','$teacher_id','$student_id')";

        $stmt = $con->prepare($sql);

        $Save = $stmt->execute();
        if ($Save) {
            $_SESSION['sukses'] = "Class students sukses dibuat.";
            header('location: ?m=listClasses');
        } else {
            $_SESSION['gagal'] = "Class students gagal dibuat.";
            header('location: ?m=createClass');
        }
    }
}


