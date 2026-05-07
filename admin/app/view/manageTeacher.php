<a href="?m=addTeacher" class="btn btn-success"><?php include ICON . 'add.php'; ?> Add Teacher</a>
<br>
<br>
<div class="container-dashboard">
    <table class="table table-bordered" id="dataTable" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>teacher_id</th>
                <th>name</th>
                <th>JK</th>
                <th>Tempat/Date Lahir</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Password</th>
                <th>photo</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No.</th>
                <th>teacher_id</th>
                <th>name</th>
                <th>JK</th>
                <th>Tempat/Date Lahir</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Password</th>
                <th>photo</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody>
            <?php
            $sql = "SELECT * FROM teachers";
            $stmt = $con->prepare($sql);
            $stmt->execute();
            $No. = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $No.++;  ?>
                <tr>
                    <td><?= $No.; ?></td>
                    <td><?= $row['teacher_id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['gender'] ?></td>
                    <td><?= $row['birth_place'] . ", " . $row['Date_lahir'] ?></td>
                    <td><?= $row['Address'] ?></td>
                    <td><?= $row['Phone Number'] ?></td>
                    <td><?= $row['password'] ?></td>
                    <td><img src="<?= $url; ?>upload/profil/<?= $row['photo'] ?>" alt="profil" width="40" height="40"></td>
                    <td>
                        <a href="?m=editTeacher&teacher_id=<?= base64_encode($row['teacher_id']) ?>&token=<?= get_token(50); ?>" class="btn btn-primary btn-sm"><?php include ICON . 'edit.php'; ?></a>
                        <a href="?m=deleteTeacher&teacher_id=<?= base64_encode($row['teacher_id']) ?>&token=<?= get_token(50); ?>" class="btn btn-danger btn-sm"><?php include ICON . 'delete.php'; ?></a>
                    </td>
                </tr>
            <?php }
            ?>
        </tbody>
    </table>
</div>


