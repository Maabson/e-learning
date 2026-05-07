<?php
session_start();
if (isset($_POST)) {
    $student_idLama = $_POST['student_idLama'];
    $student_id = filter_input(INPUT_POST, 'student_id', FILTER_SANITIZE_STRING);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $birth_place = filter_input(INPUT_POST, 'birth_place', FILTER_SANITIZE_STRING);
    $Date_lahir = filter_input(INPUT_POST, 'Date_lahir', FILTER_SANITIZE_STRING);
    $Address = filter_input(INPUT_POST, 'Address', FILTER_SANITIZE_STRING);
    $Phone Number = filter_input(INPUT_POST, 'Phone Number', FILTER_SANITIZE_NUMBER_INT);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    $sql = "UPDATE students SET student_id=:student_id, name=:name, gender=:gender, birth_place=:birth_place,Date_lahir=:Date_lahir, Address=:Address, Phone Number=:Phone Number, password=:password WHERE student_id=:student_idLama";

    $stmt = $con->prepare($sql);

    $params = array(
        "student_idLama" => $student_idLama,
        ":student_id" => $student_id,
        ":name" => $name,
        ":gender" => $gender,
        ":birth_place" => $birth_place,
        ":Date_lahir" => $Date_lahir,
        ":Address" => $Address,
        ":Phone Number" => $Phone Number,
        ":password" => $password
    );

    $Save = $stmt->execute($params);

    // update tabel Class_students
    $sql_Class_students = "UPDATE Class_students SET student_id=:student_id WHERE student_id=:student_idLama";

    $stmt_Class_students  = $con->prepare($sql_Class_students);

    $params_Class_students  = array(
        "student_idLama" => $student_idLama,
        ":student_id" => $student_id
    );

    $Save_Class_students  = $stmt_Class_students->execute($params_Class_students);

    // update tabel Attendance
    $sql_Attendance = "UPDATE Attendance SET student_id=:student_id WHERE student_id=:student_idLama";

    $stmt_Attendance  = $con->prepare($sql_Attendance);

    $params_Attendance  = array(
        "student_idLama" => $student_idLama,
        ":student_id" => $student_id
    );

    $Save_Attendance  = $stmt_Attendance->execute($params_Attendance);

    if ($Save) {
        $_SESSION['sukses'] = "students sukses diedit.";
        header('location: ?m=manageStudent');
    } else {
        $_SESSION['gagal'] = "students gagal diedit.";
        header('location: ?m=manageStudent');
    }
}



