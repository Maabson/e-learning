<div>
    <!-- form tambah Class -->
    <form action="?m=processAddClass" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-2">
                <label for="validationCustom04" class="form-label">Class</label>
                <select class="form-select form-control" name="Class" id="validationCustom04" required>
                    <option selected disabled value="">Select...</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="validationCustom04" class="form-label">Jurusan</label>
                <select class="form-select form-control" name="jurusan" id="validationCustom04" required>
                    <option selected disabled value="">Select...</option>
                    <option value="Akuntansi">Akuntansi</option>
                    <option value="Rekayasa Perangkat Lunak (RPL)">Rekayasa Perangkat Lunak (RPL)</option>
                    <option value="Teknik Komputer dan Jaringan (TKJ)">Teknik Komputer dan Jaringan (TKJ)</option>
                    <option value="Teknik Sepeda Motar (TSM)">Teknik Sepeda Motor (TSM)</option>
                    <option value="Teknik Kendaraan Ringan (TKR)">Teknik Kendaraan Ringan (TKR)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="validationCustom04" class="form-label">No.mor</label>
                <select class="form-select form-control" name="No.mor" id="validationCustom04" required>
                    <option selected disabled value="">Select...</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="col-md-4">
                <div style="margin-top:30px">
                    <button type="submit" class="btn btn-success"><?php include ICON . 'save.php'; ?> Save</button>
                    <a href="?m=manageClass" class="btn btn-danger"><?php include ICON . 'cancel.php'; ?> Cancel</a>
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
                    <th>Class</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No.</th>
                    <th>ID</th>
                    <th>Class</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                $sql = "SELECT * FROM Class";
                $stmt = $con->prepare($sql);
                $stmt->execute();
                $No. = 0;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $No.++;  ?>
                    <tr>
                        <td><?= $No.; ?></td>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['Class'] ?></td>
                        <td>
                            <a href="?m=deleteClass&id=<?= base64_encode($row['id']) ?>&token=<?= get_token(50); ?>" class="btn btn-danger btn-sm"><?php include ICON . 'delete.php'; ?></a>
                        </td>
                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>

