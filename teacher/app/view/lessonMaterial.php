<div>
    <form action="?m=processCreatematerialal&username=<?= $name ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="teacher_id" value="<?= $teacher_id; ?>">
        <div class="form-group col-md-6">
            <label for="validationCustom04" class="form-label">Subject</label>
            <select class="form-select form-control" name="matalessons" id="validationCustom04" required>
                <option selected disabled value="">Select...</option>
                <?php
                $sql_lessons = "SELECT * FROM lessons WHERE teacher_id=:teacher_id";
                $stmt_lessons = $con->prepare($sql_lessons);
                $params_lessons = array(
                    ":teacher_id" => $teacher_id
                );
                $stmt_lessons->execute($params_lessons);
                while ($row_lessons = $stmt_lessons->fetch(PDO::FETCH_ASSOC)) { ?>
                    <option value="<?= $row_lessons['id'] ?>"><?= $row_lessons['namelessons'] ?></option>
                <?php  }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="validationCustom03" class="form-label">Title material</label>
            <input type="text" name="Title" class="form-control" id="validationCustom03" required>
            <div class="invalid-feedback">
                material lessons
            </div>
        </div>

        <div class="col-md-8">
            <label for="validationCustom03" class="form-label">Summary</label>
            <textarea class="form-control" name="Summary" id="validationCustom03" cols="30" rows="3" required></textarea>
            <div class="invalid-feedback">
                Summary material
            </div>
        </div>
        <div class="col-md-8">
            <label for="validationCustom03" class="form-label">FIle material</label>
            <input type="file" name="file" class="form-control" id="validationCustom03" required>
            <div>
                <p><small>Format file : <b>pdf, docx, pptx, zip, mp4, m4v, mkv. MActionmal file 50 Mb</b></small></p>
            </div>
        </div>
        <div class="form-group col-md-6">
            <label for="validationCustom04" class="form-label">Class</label>
            <select class="form-select form-control" name="Class" id="validationCustom04" required>
                <option selected disabled value="">Select...</option>
                <?php
                $sql_Class = "SELECT * FROM lessons WHERE teacher_id=:teacher_id";
                $stmt_Class = $con->prepare($sql_Class);
                $params_Class = array(":teacher_id" => $teacher_id);
                $stmt_Class->execute($params_Class);
                while ($row_Class = $stmt_Class->fetch(PDO::FETCH_ASSOC)) {
                    $id_subjects = $row_Class['id'];
                    $sql_subjects = "SELECT * FROM Class_subjects WHERE matalessons=:id_subjects";
                    $stmt_subjects = $con->prepare($sql_subjects);
                    $params_subjects = array(":id_subjects" => $id_subjects);
                    $stmt_subjects->execute($params_subjects);
                    while ($row_subjects = $stmt_subjects->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row_subjects['Class']; ?>"><?= $row_subjects['Class']; ?></option>
                <?php    }
                }
                ?>
            </select>
        </div>
        <br>
        <div>
            <a href="?m=managematerialal" class="btn btn-danger"><?php include ICON . 'cancel.php'; ?> Cancel</a>
            <button type="submit" class="btn btn-success"><?php include ICON . 'save.php'; ?> Save</button>
        </div>
    </form>
</div>


