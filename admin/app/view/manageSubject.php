<div>
    <!-- form tambah Class -->
    <form action="?m=processAddLesson" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-5">
                <label for="validationCustom04" class="form-label">Subject</label>
                <input type="text" name="namelessons" class="form-control" id="validationCustom03" required>
                <div class="invalid-feedback">
                    Masukkan Subject
                </div>
            </div>
            <div class="col-md-3">
                <label for="validationCustom04" class="form-label">teachers Pengampu</label>
                <select class="form-select form-control" name="teacher_id" id="validationCustom04" required>
                    <option selected disabled value="">Select...</option>
                    <?php
                    $sql = "SELECT * FROM teachers";
                    $stmt = $con->prepare($sql);
                    $stmt->execute();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                        <option value="<?= $row['teacher_id'] ?>"><?= $row['name'] ?></option>
                    <?php }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <div style="margin-top:30px">
                    <button type="submit" class="btn btn-success"><?php include ICON . 'save.php'; ?> Save</button>
                    <a href="?m=tambahClass" class="btn btn-danger"><?php include ICON . 'cancel.php'; ?> Cancel</a>
                </div>
            </div>
        </div>
    </form>
    <br>
    <!-- tabel Class -->
    <hr>
    <br>
    <div class="container-dashboard">
        <table class="table table-bordered" id="dataTable" cellspacing="0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID</th>
                    <th>name Subject</th>
                    <th>Code teachers</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No.</th>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>Code teachers</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                $sql = "SELECT * FROM lessons";
                $stmt = $con->prepare($sql);
                $stmt->execute();
                $No. = 0;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $No.++;  ?>
                    <tr>
                        <td><?= $No.; ?></td>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['namelessons'] ?></td>
                        <td><?= $row['teacher_id'] ?></td>
                        <td>
                            <a href="?m=deleteLesson&id=<?= base64_encode($row['id']) ?>&token=<?= get_token(50); ?>" class="btn btn-danger btn-sm"><?php include ICON . 'delete.php'; ?></a>
                        </td>
                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>


