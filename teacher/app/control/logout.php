<?php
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
session_start();
session_destroy();
header('location: ?m=logsin');

