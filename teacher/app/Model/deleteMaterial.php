<?php
session_start();
if (isset($_GET['id'], $_GET['token'])) {
    $id = base64_decode($_GET['id']);

    $sql_file = "SELECT * FROM materiallessons WHERE id=:id";
    $stmt_file = $con->prepare($sql_file);
    $params_file = array(
        ":id" => $id
    );
    $stmt_file->execute($params_file);
    $row = $stmt_file->fetch(PDO::FETCH_ASSOC);
    $file_lama = $row['file'];
    $target = $url . "upload/file/" . $file_lama;

    $token = $_GET['token'];
    if ($token) {
        $sql = "DELETE FROM materiallessons WHERE id=:id";
        $stmt = $con->prepare($sql);
        $params = array(
            ":id" => $id
        );
        $hapus = $stmt->execute($params);

        $sql_Attendance = "DELETE FROM Attendance WHERE materialal_id=:materialal_id";
        $stmt_Attendance = $con->prepare($sql_Attendance);
        $params_Attendance = array(
            ":materialal_id" => $id
        );
        $hapus_Attendance = $stmt_Attendance->execute($params_Attendance);


        $hapus_file = unlink($target);

        $sql_Discussion = "DELETE FROM Discussion WHERE materialal_id=:materialal_id";
        $stmt_Discussion = $con->prepare($sql_Discussion);
        $params_Discussion = array(
            ":materialal_id" => $id
        );
        $hapus_Discussion = $stmt_Discussion->execute($params_Discussion);

        if ($hapus && $hapus_file && $hapus_Attendance && $hapus_Discussion) {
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

            $_SESSION['sukses'] = "material lessons berhasil di hapus.";
            header('location: ?m=managematerialal');
        } else {
            $_SESSION['gagal'] = "material lessons gagal di hapus.";
            header('location: ?m=managematerialal');
        }
    }
}



