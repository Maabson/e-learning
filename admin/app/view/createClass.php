<div class="container-dashboard">

    <form action="" method="post">
        <div class="row">
            <div class="col-md-2">
                <label for="validationCustom03" class="form-label">Jumlah students</label>
                <input type="text" name="jumlah_post" class="form-control" id="validationCustom03" required>
                <div class="invalid-feedback">
                    Jumlah students
                </div>
            </div>
            <div class="col-md-5">
                <button style="margin-top:30px" type="submit" class="btn btn-success"><?php include ICON . 'add.php'; ?>
                    Buat Class</button>
            </div>
        </div>
    </form>
    <hr>
    <br>
    <form action="?m=processCreateClass" method="post" enctype="multipart/form-data">
        <?php if (isset($_POST['jumlah_post'])) { ?>
        <input type="hidden" name="jumlah_post" value="<?= $_POST['jumlah_post'] ?>">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-success mb-3"><?php include ICON . 'save.php'; ?>
                        Save</button>
                    <a href="?m=createClass" class="btn btn-danger mb-3"><?php include ICON . 'cancel.php'; ?>Cancel</a>

                    <br>

                    <label for="">Class</label>
                    <select class="form-select form-control" name="Class" id="validationCustom03" required>
                        <option selected disabled value="">Select...</option>
                        <?php
                            $sql_Class = "SELECT Class.Class FROM Class LEFT JOIN Class_students ON Class_students.Class = Class.Class WHERE Class_students.Class IS NULL";
                            $stmt_Class = $con->prepare($sql_Class);
                            $stmt_Class->execute();
                            while ($row_Class = $stmt_Class->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row_Class['Class'] ?>"><?= $row_Class['Class'] ?></option>
                        <?php }
                            ?>
                    </select>

                    <label for="">Wali Class</label>
                    <select class="form-select form-control" name="teacher_id" id="validationCustom03" required>
                        <option selected disabled value="">Select...</option>
                        <?php
                            $sql_teachers = "SELECT teachers.teacher_id, teachers.name FROM teachers LEFT JOIN Class_students ON Class_students.teacher_id = teachers.teacher_id WHERE Class_students.teacher_id IS NULL";
                            $stmt_teachers = $con->prepare($sql_teachers);
                            $stmt_teachers->execute();
                            while ($row_teachers = $stmt_teachers->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row_teachers['teacher_id'] ?>">
                            <?= $row_teachers['name'] . "[" . $row_teachers['teacher_id'] . "]" ?></option>
                        <?php }
                            ?>
                    </select>

                    <label for="">students</label>
                    <?php for ($i = 0; $i < $_POST['jumlah_post']; $i++) { ?>
                    <select class="form-select form-control mb-2" name="student_id<?= $i ?>" id="validationCustom03" required>
                        <option selected disabled value="">Select...</option>
                        <?php
                                $sql_students = "SELECT students.student_id, students.name FROM students LEFT JOIN Class_students ON Class_students.student_id = students.student_id WHERE Class_students.student_id IS NULL";
                                $stmt_students = $con->prepare($sql_students);
                                $stmt_students->execute();
                                while ($row_students = $stmt_students->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row_students['student_id'] ?>">
                            <?= $row_students['name'] . "[" . $row_students['student_id'] . "]" ?></option>
                        <?php }
                                ?>
                    </select>

                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>
    </form>

</div>


