<?php
session_start();
if (isset($_POST)) {
    $jumlah_post = $_POST['jumlah_post'];

    for ($x = 0; $x < $jumlah_post; $x++) {
        $Class = $_POST['Class'];
        $matalessons = $_POST['matalessons' . $x];

        $sql = "INSERT INTO Class_subjects(Class,matalessons) VALUES('$Class','$matalessons')";

        $stmt = $con->prepare($sql);

        $Save = $stmt->execute();
        if ($Save) {
            $_SESSION['sukses'] = "subjects Class sukses dibuat.";
            header('location: ?m=listSubjects');
        } else {
            $_SESSION['gagal'] = "subjects Class gagal dibuat.";
            header('location: ?m=createSubject');
        }
    }
}


