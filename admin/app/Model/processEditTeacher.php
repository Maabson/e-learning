<?php
session_start();
if (isset($_POST)) {
    $teacher_idLama = $_POST['teacher_idLama'];
    $teacher_id = filter_input(INPUT_POST, 'teacher_id', FILTER_SANITIZE_STRING);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $birth_place = filter_input(INPUT_POST, 'birth_place', FILTER_SANITIZE_STRING);
    $Date_lahir = filter_input(INPUT_POST, 'Date_lahir', FILTER_SANITIZE_STRING);
    $Address = filter_input(INPUT_POST, 'Address', FILTER_SANITIZE_STRING);
    $Phone Number = filter_input(INPUT_POST, 'Phone Number', FILTER_SANITIZE_NUMBER_INT);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    $sql = "UPDATE teachers SET teacher_id=:teacher_id, name=:name, gender=:gender, birth_place=:birth_place,Date_lahir=:Date_lahir, Address=:Address, Phone Number=:Phone Number, password=:password WHERE teacher_id=:teacher_idLama";

    $stmt = $con->prepare($sql);

    $params = array(
        "teacher_idLama" => $teacher_idLama,
        ":teacher_id" => $teacher_id,
        ":name" => $name,
        ":gender" => $gender,
        ":birth_place" => $birth_place,
        ":Date_lahir" => $Date_lahir,
        ":Address" => $Address,
        ":Phone Number" => $Phone Number,
        ":password" => $password
    );

    $Save = $stmt->execute($params);

    // update tabel lessons
    $sql_lessons = "UPDATE lessons SET teacher_id=:teacher_id WHERE teacher_id=:teacher_idLama";

    $stmt_lessons  = $con->prepare($sql_lessons);

    $params_lessons  = array(
        "teacher_idLama" => $teacher_idLama,
        ":teacher_id" => $teacher_id
    );

    $Save_lessons  = $stmt_lessons->execute($params_lessons);

    // update tabel Class_students
    $sql_Class_students = "UPDATE Class_students SET teacher_id=:teacher_id WHERE teacher_id=:teacher_idLama";

    $stmt_Class_students  = $con->prepare($sql_Class_students);

    $params_Class_students  = array(
        "teacher_idLama" => $teacher_idLama,
        ":teacher_id" => $teacher_id
    );

    $Save_Class_students  = $stmt_Class_students->execute($params_Class_students);

    if ($Save && $Save_lessons && $Save_Class_students) {
        $_SESSION['sukses'] = "teachers sukses diedit.";
        header('location: ?m=manageTeacher');
    } else {
        $_SESSION['gagal'] = "teachers gagal diedit.";
        header('location: ?m=manageTeacher');
    }
}



