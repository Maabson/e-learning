<div>
    <?php
    $sql = "SELECT * FROM Class_subjects WHERE Class=:Class";
    $stmt = $con->prepare($sql);
    $params = array(
        ":Class" => $Class
    );
    $stmt->execute($params);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sql_lessons = "SELECT * FROM lessons WHERE id=:id";
        $stmt_lessons = $con->prepare($sql_lessons);
        $id = $row['matalessons'];
        $params_lessons = array(
            ":id" => $id
        );
        $stmt_lessons->execute($params_lessons);
        while ($row_lessons = $stmt_lessons->fetch(PDO::FETCH_ASSOC)) {
            $sql_teachers = "SELECT * FROM teachers WHERE teacher_id=:teacher_id";
            $stmt_teachers = $con->prepare($sql_teachers);
            $teacher_id = $row_lessons['teacher_id'];
            $params_teachers = array(
                ":teacher_id" => $teacher_id
            );
            $stmt_teachers->execute($params_teachers);

            $sql_hitung = "SELECT COUNT(*) FROM materiallessons WHERE lesson_id=:idsubjects AND Class=:Class";
            $stmt_hitung = $con->prepare($sql_hitung);
            $idsubjects = $row_lessons['id'];
            $params_hitung = array(
                ":idsubjects" => $idsubjects,
                ":Class" => $Class
            );
            $stmt_hitung->execute($params_hitung);
            $jumlah_material = $stmt_hitung->fetchColumn();

            while ($row_teachers = $stmt_teachers->fetch(PDO::FETCH_ASSOC)) { ?>
                <div class="col-sm-12">
                    <div class="card text-white bg-dark">
                        <div class="card-header"><?= $row_lessons['namelessons'] ?></div>
                        <div class="card-body">
                            <h6 class="card-title">Pengajar : <?= $row_teachers['name'] ?></h6>
                            <br>
                            <a href="?m=material&lesson_id=<?= $row_lessons['id'] ?>&Class=<?= $Class ?>&subjects=<?= $row_lessons['namelessons'] ?>&teachers=<?= $row_teachers['name'] ?>" class="btn btn-primary btn-sm"><b><?= $jumlah_material ?></b> material</a>
                        </div>
                    </div>
                </div>
                <br>
    <?php }
        }
    }
    ?>
</div>

