<br>
<div class="container-dashboard">
    <a href="?m=createSubject" class="btn btn-primary mb-3"><?php include ICON . 'add.php'; ?>Buat subjects Class</a>
    <table class="table table-bordered" id="dataTable" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>Class</th>
                <th>subjects</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No.</th>
                <th>Class</th>
                <th>subjects</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody>
            <?php
            $sql = "SELECT DISTINCT Class FROM Class_subjects";
            $stmt = $con->prepare($sql);
            $stmt->execute();
            $No. = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $No.++;    ?>
            <tr>
                <td><?= $No.; ?></td>
                <td><?= $row['Class'] ?></td>
                <td>
                    <?php
                        $sql_subjects = "SELECT * FROM Class_subjects WHERE Class=:Class";
                        $stmt_subjects = $con->prepare($sql_subjects);
                        $Class = $row['Class'];
                        $params_subjects = array(
                            ":Class" => $Class
                        );
                        $stmt_subjects->execute($params_subjects);
                        $jumlah = 0;
                        while ($row_subjects = $stmt_subjects->fetch(PDO::FETCH_ASSOC)) {
                            $jumlah++;
                            $sql_lessons = "SELECT * FROM lessons WHERE id=:id";
                            $stmt_lessons = $con->prepare($sql_lessons);
                            $id = $row_subjects['matalessons'];
                            $params_lessons = array(
                                ":id" => $id
                            );
                            $stmt_lessons->execute($params_lessons);
                            while ($row_lessons = $stmt_lessons->fetch(PDO::FETCH_ASSOC)) {
                                echo "<b>[" . $jumlah . "]</b>" . $row_lessons['namelessons'];
                            }
                        }
                        ?>
                </td>
                <td>
                    <a href="?m=deleteSubject&Class=<?= base64_encode($row['Class']) ?>&token=<?= get_token(50); ?>"
                        class="btn btn-danger btn-sm"><?php include ICON . 'delete.php'; ?></a>
                </td>
            </tr>
            <?php }
            ?>
        </tbody>
    </table>
</div>


