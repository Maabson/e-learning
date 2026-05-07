<?php
session_start();
include 'config/token.php';
include 'config/timer.php';

if (!isset($_SESSION['token'])) {
    header('location: ?m=logsin');
}
if (isset($_SESSION['student_id'], $_SESSION['password'])) {
    $student_id = base64_decode($_SESSION['student_id']);
    $password = base64_decode($_SESSION['password']);
    $sql = "SELECT * FROM students WHERE student_id=:student_id AND password=:password";
    $stmt = $con->prepare($sql);
    $params = array(
        ":student_id" => $student_id,
        ":password" => $password
    );
    $stmt->execute($params);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $name = $row['name'];
    $gender = $row['gender'];
    $birth_place = $row['birth_place'];
    $Date_lahir = $row['Date_lahir'];
    $Address = $row['Address'];
    $Phone Number = $row['Phone Number'];
    $photo = $row['photo'];

    $sql_Class = "SELECT * FROM Class_students WHERE student_id=:student_id_Class";
    $stmt_Class = $con->prepare($sql_Class);
    $params_Class = array(
        ":student_id_Class" => $student_id
    );
    $stmt_Class->execute($params_Class);
    $row_Class = $stmt_Class->fetch(PDO::FETCH_ASSOC);
    $Class = $row_Class['Class'];
}

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <!-- botstrap css -->
    <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.min.css.map">
    <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.css.map">

    <!-- Data Tables Css -->
    <link rel="stylesheet" href="asset/js/datatables/dataTables.bootstrap4.css">
    <!-- my css -->

    <link rel="stylesheet" href="asset/css/style.css">
</head>

<body>

    <!-- import main -->

    <?php include $main; ?>

    <!-- bootstrap js -->
    <script src="asset/js/jquery.slim.min.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
    <script src="asset/js/bootstrap.min.js"></script>

    <!-- Data Tables Js  -->
    <script src="asset/js/datatables/jquery.dataTables.min.js"></script>
    <script src="asset/js/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="asset/js/datatables-demo.js"></script>

    <!-- Alert Js -->
    <script src="asset/js/alert.js"></script>

    <script>
        <?php
        if (isset($_SESSION['username'])) {
            echo "
                swal('logsin Successful','Hello students " . base64_decode($_SESSION['username']) . "','info');";
            unset($_SESSION['username']);
        } elseif (isset($_SESSION['sukses'])) {
            echo "
                swal('Status','" . $_SESSION['sukses'] . "','success');";
            unset($_SESSION['sukses']);
        } elseif (isset($_SESSION['gagal'])) {
            echo "
                swal('Status','" . $_SESSION['gagal'] . "','error');";
            unset($_SESSION['gagal']);
        } elseif (isset($_SESSION['pesan'])) {
            echo "
                swal('Status','" . $_SESSION['pesan'] . "','warning');";
            unset($_SESSION['pesan']);
        }
        ?>
            // validasi
            (function() {
                'use strict'

                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.querySelectorAll('.needs-validation')

                // Loop over them and prevent submission
                Array.prototype.slice.call(forms)
                    .forEach(function(form) {
                        form.addEventListener('submit', function(event) {
                            if (!form.checkValidity()) {
                                event.preventDefault()
                                event.stopPropagation()
                            }

                            form.classList.add('was-validated')
                        }, false)
                    })
            })()
    </script>

</body>

</html>

