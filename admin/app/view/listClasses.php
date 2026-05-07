<br>
<div class="container-dashboard">
    <a href="?m=createClass" class="btn btn-primary mb-3"><?php include ICON . 'add.php'; ?>
        Buat Class students</a>
    <table class="table table-bordered" id="dataTable" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>Class</th>
                <th>Wali Class</th>
                <th>students</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No.</th>
                <th>Class</th>
                <th>Wali Class</th>
                <th>students</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody>
            <?php
            $sql = "SELECT DISTINCT Class,teacher_id FROM Class_students";
            $stmt = $con->prepare($sql);
            $stmt->execute();
            $No. = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $No.++;    ?>
            <tr>
                <td><?= $No.; ?></td>
                <td><?= $row['Class'] ?></td>
                <td><?= $row['teacher_id'] ?></td>
                <td>
                    <?php
                        $sql_students = "SELECT * FROM Class_students WHERE Class=:Class";
                        $stmt_students = $con->prepare($sql_students);
                        $Class = $row['Class'];
                        $params_students = array(
                            ":Class" => $Class
                        );
                        $stmt_students->execute($params_students);
                        $jumlah = 0;
                        while ($row_students = $stmt_students->fetch(PDO::FETCH_ASSOC)) {
                            $jumlah++;
                            echo "<b>[" . $jumlah . "]</b>" . $row_students['student_id'];
                        }
                        ?>
                </td>
                <td>
                    <a href="?m=deleteClassStudent&Class=<?= base64_encode($row['Class']) ?>&token=<?= get_token(50); ?>"
                        class="btn btn-danger btn-sm"><?php include ICON . 'delete.php'; ?></a>
                </td>
            </tr>
            <?php }
            ?>
        </tbody>
    </table>
</div>


