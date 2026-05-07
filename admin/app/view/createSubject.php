<div class="container-dashboard">

    <form action="" method="post">
        <div class="row">
            <div class="col-md-2">
                <label for="validationCustom03" class="form-label">Jumlah subjects</label>
                <input type="text" name="jumlah_post" class="form-control" id="validationCustom03" required>
                <div class="invalid-feedback">
                    Jumlah students
                </div>
            </div>
            <div class="col-md-5">
                <button style="margin-top:30px" type="submit" class="btn btn-success"><?php include ICON . 'add.php'; ?>
                    Buat subjects</button>
            </div>
        </div>
    </form>
    <hr>
    <br>
    <form action="?m=processCreateSubject" method="post" enctype="multipart/form-data">
        <div class="col-md-12">
            <?php if (isset($_POST['jumlah_post'])) { ?>
            <div class="card">
                <input type="hidden" name="jumlah_post" value="<?= $_POST['jumlah_post'] ?>">
                <div class="card-body">
                    <button type="submit" class="btn btn-success mb-3"><?php include ICON . 'save.php'; ?>
                        Save</button>
                    <a href="?m=createSubject" class="btn btn-danger mb-3"><?php include ICON . 'cancel.php'; ?>Cancel</a>

                    <br>

                    <label for="">Class</label>
                    <select class="form-select form-control mb-3" name="Class" id="validationCustom03" required>
                        <option selected disabled value="">Select...</option>
                        <?php
                            $sql_Class = "SELECT * FROM Class";
                            $stmt_Class = $con->prepare($sql_Class);
                            $stmt_Class->execute();
                            while ($row_Class = $stmt_Class->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row_Class['Class'] ?>"><?= $row_Class['Class'] ?></option>
                        <?php }
                            ?>
                    </select>

                    <label for="">Subject</label>

                    <?php for ($i = 0; $i < $_POST['jumlah_post']; $i++) { ?>
                    <select class="form-select form-control mb-2" name="matalessons<?= $i ?>" id="validationCustom03"
                        required>
                        <option selected disabled value="">Select...</option>
                        <?php
                                $sql_lessons = "SELECT * FROM lessons";
                                $stmt_lessons = $con->prepare($sql_lessons);
                                $stmt_lessons->execute();
                                while ($row_lessons = $stmt_lessons->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row_lessons['id'] ?>"><?= $row_lessons['namelessons'] ?>
                            <?php
                                        $teacher_id_teachers = $row_lessons['teacher_id'];
                                        $sql_teachers = "SELECT * FROM teachers WHERE teacher_id='$teacher_id_teachers'";
                                        $stmt_teachers = $con->prepare($sql_teachers);
                                        $stmt_teachers->execute();
                                        while ($row_teachers = $stmt_teachers->fetch(PDO::FETCH_ASSOC)) {
                                            echo "/" . $row_teachers['name'];
                                        } ?>
                        </option>
                        <?php }
                                ?>
                    </select>


                    <?php  } ?>

                </div>
            </div>
            <?php  } ?>
        </div>
    </form>

</div>


