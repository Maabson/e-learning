<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendancesi students</title>
</head>

<body>
    <?php
    // session_start();
    $student_id = $_GET['student_id'];
    $name = $_GET['username'];
    $id_material = $_GET['id_material'];
    $Class_students = $_GET['Class'];
    $teachers = $_GET['teachers'];

    // ambil data material lessons
    $sql_material = "SELECT * FROM materiallessons WHERE id=:materialal_id";
    $stmt_material = $con->prepare($sql_material);
    $params_material = array(
        ":materialal_id" => $id_material
    );
    $stmt_material->execute($params_material);
    $data_material = $stmt_material->fetch(PDO::FETCH_ASSOC);
    $Title = $data_material['Title'];

    // cek apakah sudah Attendance atau belum
    $sql_Attendance = "SELECT * FROM Attendance WHERE student_id=:student_id AND materialal_id=:materialal_id";
    $stmt_Attendance = $con->prepare($sql_Attendance);
    $params_Attendance = array(
        ":student_id" => $student_id,
        ":materialal_id" => $id_material
    );
    $stmt_Attendance->execute($params_Attendance);


    $cek = $stmt_Attendance->fetch(PDO::FETCH_ASSOC);
    $cek_student_id = $cek['student_id'];
    if ($cek_student_id > 0) {
        // $_SESSION['status'] = "Sudah Attendance";
        // $_SESSION['id'] = $id_material;
        // header('location: ?m=lihatAttendance');
    ?>
        <center>
            <h3 style="color: red;"><?= "Sudah Attendance"; ?></h3>
            <table>
                <tr>
                    <td>Class</td>
                    <td>:</td>
                    <td>
                        <p><?= $Class_students; ?></p>
                    </td>
                </tr>
                <tr>
                    <td>Title material</td>
                    <td>:</td>
                    <td>
                        <p><?= $Title; ?></p>
                    </td>
                </tr>
                <tr>
                    <td>Pengajar</td>
                    <td>:</td>
                    <td>
                        <p><?= $teachers; ?></p>
                    </td>
                </tr>
            </table>
            <br>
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
                ?>
            </table>
        </center>
        <?php  } else {
        $sql = "INSERT INTO Attendance(student_id,name,materialal_id,Class)VALUES(:student_id,:name,:id_material,:Class)";
        $stmt = $con->prepare($sql);
        $params = array(
            ":student_id" => $student_id,
            ":name" => $name,
            ":id_material" => $id_material,
            ":Class" => $Class_students
        );
        $Attendance = $stmt->execute($params);
        if ($Attendance) {
        ?>
            <center>
                <h3 style="color: green;"><?= "Attendance berhasil"; ?></h3>
                <table>
                    <tr>
                        <td>Class</td>
                        <td>:</td>
                        <td>
                            <p><?= $Class_students; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td>Title material</td>
                        <td>:</td>
                        <td>
                            <p><?= $Title; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td>Pengajar</td>
                        <td>:</td>
                        <td>
                            <p><?= $teachers; ?></p>
                        </td>
                    </tr>
                </table>
                <br>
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
        <?php
    }
        ?>
</body>

</html>

