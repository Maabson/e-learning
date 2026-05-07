<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendancesi students</title>
</head>

<body>
    <center>
        <h3>Attendancesi students</h3>
        <?php
        if (isset($_GET['id'])) {
            $id_material = base64_decode($_GET['id']);
            $Title = $_GET['Title'];
        ?>
            <p>Title material : <b><?= $Title; ?></b></p>

            <table border='1'>
                <tr>
                    <th>student_id</th>
                    <th>name students</th>
                    <th>Class students</th>
                    <th>time Attendance</th>
                </tr>
                <?php
                $sql_data_Attendance = "SELECT * FROM Attendance WHERE materialal_id=:materialal_id";
                $stmt_data_Attendance = $con->prepare($sql_data_Attendance);
                $params_data_Attendance = array(":materialal_id" => $id_material);
                $stmt_data_Attendance->execute($params_data_Attendance);
                while ($row = $stmt_data_Attendance->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                        <td><?= $row['student_id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['Class'] ?></td>
                        <td><?= $row['time'] ?></td>
                    </tr>
            <?php  }
            }
            ?>
            </table>
    </center>

</body>

</html>

