<?php
session_start();
include "config/url.php";
if (isset($_POST)) {
    $id = uniqid();
    $teacher_id = filter_input(INPUT_POST, 'teacher_id', FILTER_SANITIZE_STRING);
    $matalessons = filter_input(INPUT_POST, 'matalessons', FILTER_SANITIZE_STRING);
    $Title = filter_input(INPUT_POST, 'Title', FILTER_SANITIZE_STRING);
    $Summary = filter_input(INPUT_POST, 'Summary', FILTER_SANITIZE_STRING);
    $Class = filter_input(INPUT_POST, 'Class', FILTER_SANITIZE_STRING);

    $file_name = $_FILES['file']['name'];
    $size_file = $_FILES['file']['size'];
    $tmp_file = $_FILES['file']['tmp_name'];
    $file = uniqid() . $file_name;

    $ekstensi_diperbolehkan = array("pdf", "docx", "pptx", "mp4", "zip", "m4v", "mkv");
    $x = explode(".", $file_name);
    $ekstensi = strtolower(end($x));

    if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
        if ($size_file > 50000000) {
            $_SESSION['gagal'] = "ukuran file melebihi batas.";
            header('location: ?m=lessonmaterialal');
        } else {
            $move = move_uploaded_file($tmp_file, $url . "upload/file/" . $file);
            $sql = "INSERT INTO materiallessons(id,lesson_id,Title,Summary,teacher_id,file,Class)VALUES(:id,:matalessons,:Title,:Summary,:teacher_id,:file,:Class)";
            $stmt = $con->prepare($sql);
            $params = array(
                ":id" => $id,
                ":teacher_id" => $teacher_id,
                ":matalessons" => $matalessons,
                ":Title" => $Title,
                ":Summary" => $Summary,
                ":file" => $file,
                ":Class" => $Class
            );
            $Save = $stmt->execute($params);
            if ($Save && $move) {
                if (isset($_GET['username'])) {
                    $username = $_GET['username'];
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
                }

                $_SESSION['sukses'] = "materialal created successfully.";
                header('location: ?m=managematerialal');
            } else {
                $_SESSION['gagal'] = "material gagal dibuat.";
                header('location: ?m=lessonmaterialal');
            }
        }
    } else {
        $_SESSION['gagal'] = "Format file tidak diperbolehkan.";
        header('location: ?m=lessonmaterialal');
    }
}



