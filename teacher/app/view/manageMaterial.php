<a href="?m=lessonmaterialal" class="btn btn-success"><?php include ICON . 'add.php'; ?> Create Lesson materialal</a>
<br>
<br>
<div class="container-dashboard">
    <table class="table table-bordered" id="dataTable" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <!-- <th>ID lessons</th> -->
                <th>Subject</th>
                <th>Title</th>
                <th>Summary</th>
                <th>Class</th>
                <th>File</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No.</th>
                <!-- <th>ID lessons</th> -->
                <th>Subject</th>
                <th>Title</th>
                <th>Summary</th>
                <th>Class</th>
                <th>File</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody>
            <?php
            $sql = "SELECT * FROM materiallessons WHERE teacher_id=:teacher_id";
            $stmt = $con->prepare($sql);
            $params = array(
                ":teacher_id" => $teacher_id
            );
            $stmt->execute($params);
            $No. = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $No.++;
                $Summary = $row['Summary'];
                if (strlen($Summary) > 30) {
                    $Summary = substr($Summary, 0, 30) . "....";
                }
                $file = $row['file'];
                if (strlen($file) > 30) {
                    $file = substr($file, 0, 10) . "....";
                }
            ?>
                <tr>
                    <td><?= $No.; ?></td>
                    <!-- <td><?= $row['lesson_id'] ?></td> -->
                    <td>
                        <?php
                        $sql_lessons = "SELECT * FROM lessons WHERE id=:id";
                        $stmt_lessons = $con->prepare($sql_lessons);
                        $id = $row['lesson_id'];
                        $params_lessons = array(
                            ":id" => $id
                        );
                        $stmt_lessons->execute($params_lessons);
                        while ($row_lessons = $stmt_lessons->fetch(PDO::FETCH_ASSOC)) {
                            echo $row_lessons['namelessons'];
                        }
                        ?>
                    </td> 
                    <td><?= $row['Title'] ?></td>
                    <td><?= $Summary; ?></td>
                    <td><?= $row['Class'] ?></td>
                    <td><?= $file ?></td>
                    <td><?= $row['Date'] ?></td>
                    <td>
                        <?php  
                            $id_material=$row['id'];
                            $data = "SELECT COUNT(*) FROM Discussion WHERE materialal_id='$id_material' ";
                            $stmt_data = $con->prepare($data);
                            $stmt_data->execute();
                            $jumlah_data = $stmt_data->fetchColumn();
                        ?>
                        <a href="?m=Attendance&id=<?= base64_encode($row['id']) ?>&Title=<?= $row['Title'] ?>" class="btn btn-success btn-sm" target="_blank"><?php include ICON . 'user.php'; ?> Attendance students</a>
                        <a href="?m=lihatmaterial&id=<?= base64_encode($row['id']) ?>&token=<?= get_token(50); ?>" class="btn btn-primary btn-sm" target="_blank"><?php include ICON . 'eye.php'; ?>View materialal</a>
                        <a href="?m=discussion&id_material=<?= $row['id'] ?>&Title=<?= $row['Title'] ?>&token=<?= get_token(50); ?>" class="btn btn-warning btn-sm"><?php include ICON . 'discussion.php'; ?>Discussion [<?= $jumlah_data ?>]</a>
                        <a href="?m=deletematerialal&id=<?= base64_encode($row['id']) ?>&token=<?= get_token(50); ?>&username=<?= $name ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete? ')"><?php include ICON . 'delete.php'; ?>Hapus</a>
                    </td>
                </tr>
            <?php }
            ?>
        </tbody>
    </table>
</div>


