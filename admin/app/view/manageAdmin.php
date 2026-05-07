<?php
if ($leveladmin == "admin") { ?>
    <a href="?m=addadmin" class="btn btn-success"><?php include ICON . 'add.php'; ?> Add admin</a>
    <br>
    <br>
    <div class="container-dashboard">
        <table class="table table-bordered" id="dataTable" cellspacing="0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No.</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>photo</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                $sql = "SELECT * FROM admin WHERE level=:level";
                $stmt = $con->prepare($sql);
                $level = "user";
                $params = array(
                    ":level" => $level
                );
                $stmt->execute($params);
                $No. = 0;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $No.++;    ?>
                    <tr>
                        <td><?= $No.; ?></td>
                        <td><?= $row['username'] ?></td>
                        <td><?= $row['password'] ?></td>
                        <td><img src="<?= $url; ?>upload/profil/<?= $row['photo'] ?>" alt="profil" width="40" height="40"></td>
                        <td>
                            <a href="?m=deleteadmin&username=<?= base64_encode($row['username']) ?>&token=<?= get_token(50); ?>" class="btn btn-danger btn-sm"><?php include ICON . 'delete.php'; ?></a>
                        </td>
                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
<?php }
?>


