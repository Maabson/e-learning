<div>
    <?php
    $sql = "SELECT * FROM materiallessons WHERE lesson_id=:id AND Class=:Class";
    $stmt = $con->prepare($sql);
    $params = array(
        ":id" => $id,
        ":Class" => $Class
    );
    $stmt->execute($params);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
        $id_material=$row['id'];
        $data = "SELECT COUNT(*) FROM Discussion WHERE materialal_id='$id_material' ";
        $stmt_data = $con->prepare($data);
        $stmt_data->execute();
        $jumlah_data = $stmt_data->fetchColumn();
        ?>
        <div class="card text-dark bg-light md-12">
            <div class="card-header">Pengajar : <?= $teachers ?></div>
            <div class="card-body">
                <h5 class="card-title"><?= $row['Title'] ?></h5>
                <p class="card-text"><b>Summary :</b><br><?= $row['Summary'] ?></p>
            </div>
            <div class="card-footer">
                <a href="?m=lihatmaterial&id=<?= base64_encode($row['id']) ?>&username=<?= $name ?>" class="btn btn-primary btn-sm" target="_blank">View materialal <?php include ICON . 'eye.php'; ?></a>
                <a href="?m=Attendance&student_id=<?= $student_id ?>&username=<?= $name ?>&id_material=<?= $row['id'] ?>&Class=<?= $Class; ?>&teachers=<?= $teachers; ?>" class="btn btn-success btn-sm" target="_blank">Attendance <?php include ICON . 'lesson.php'; ?></a>
                <a href="?m=discussion&student_id=<?= $student_id ?>&username=<?= $name ?>&id_material=<?= $row['id'] ?>&Title=<?= $row['Title']; ?>&lesson_id=<?= $id; ?>&Class=<?= $Class; ?>&teachers=<?= $teachers; ?>&subjects=<?= $subjects; ?>" class="btn btn-warning btn-sm"><b><?= $jumlah_data ?></b> Discussion <?php include ICON . 'discussion.php'; ?></a>
            </div>
        </div>
        <br>
    <?php }
    ?>

</div>


