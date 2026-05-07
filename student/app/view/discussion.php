<div>
    <a href="?m=material&lesson_id=<?= $id; ?>&Class=<?= $Class; ?>&teachers=<?= $teachers; ?>&subjects=<?= $subjects; ?>" class="btn btn-danger btn-sm mb-3"><?php include ICON.'left.php'; ?> ke material</a>
    <form action="?m=kirimDiscussion" method="post">
        <input type="hidden" name="materialal_id" value="<?= $id_material ?>">
        <input type="hidden" name="student_id" value="<?= $student_id ?>">
        <input type="hidden" name="name" value="<?= $username ?>">
        <input type="hidden" name="data" value="<?= $Title.','.$id.','.$Class.','.$subjects.','.$teachers ?>">
        <div class="card">
            <div class="card-header">
                <p>Discussion material : <b><?= $Title ?></b> | subjects : <b><?= $subjects ?></b> | Class : <b><?= $Class ?></b> | teachers : <b><?= $teachers ?></b></p>
            </div>
            <div class="card-body">
                <textarea name="content" id="content" cols="30" rows="3" class="form-control" required></textarea>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-2">
                        <input class="btn btn-success btn-sm" type="submit" value="Kirim komentar">
                    </div>
                    <div class="col-md-10">
                        <p>
                        <?php 
                            if (isset($_SESSION['berhasil'])) {
                                echo $_SESSION['berhasil'] ;
                                unset($_SESSION['berhasil']);
                            }
                            if (isset($_SESSION['gagal'])) {
                                echo $_SESSION['gagal'] ;
                                unset($_SESSION['gagal']);
                            }
                        ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <?php
        $batas = 5;
        $halaman = isset($_GET['halaman'])?(int)$_GET['halaman'] : 1;
        $halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;    

        $previous = $halaman - 1;
        $next = $halaman + 1;
        
        $data = "SELECT COUNT(*) FROM Discussion WHERE materialal_id='$id_material'";
        $stmt_data = $con->prepare($data);
        $stmt_data->execute();
        $jumlah_data = $stmt_data->fetchColumn();
        $total_halaman = ceil($jumlah_data / $batas);
    ?>
    <br>
    <h5>Discussion : <?= $jumlah_data ?></h5>
    <hr>
    <div>
    <?php
        $sql = "SELECT * FROM Discussion WHERE materialal_id=:id ORDER BY date_time DESC LIMIT $halaman_awal, $batas";
        $stmt = $con->prepare($sql);
        $params = array(
            ":id" => $id_material
        );
        $stmt->execute($params);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $student_id = $row['student_id'];
            $name = $row['name'];
            $content = $row['content'];
            $date_time = $row['date_time'];

            $sql_students = "SELECT * FROM students WHERE student_id=:student_id";
            $stmt_students = $con->prepare($sql_students);
            $params_students = array(
                ":student_id" => $student_id
            );
            $stmt_students->execute($params_students);
            while ($row_students = $stmt_students->fetch(PDO::FETCH_ASSOC)) {
                $photo = $row_students['photo']; ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-1">
                                <img src="<?= $url ?>upload/profil/<?= $row_students['photo'] ?>" alt="profil" width="40" height="40" style="border-radius: 100%;">
                            </div>
                            <div class="col-md-11">
                                <p><?= $row['student_id'] ?> | <?= $row['name'] ?> <br>
                                    <?= $row['date_time'] ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p><?= $row['content']; ?></p>
                    </div>
                </div>
            <?php }
        }
    ?>
    </div>
    <nav>
        <ul class="pagination justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if($halaman > 1){ echo "href='?m=discussion&student_id={$student_id}&id_material={$id_material}&username={$name}&Title={$Title}&lesson_id={$id}&Class={$Class}&subjects={$subjects}&teachers={$teachers}&halaman=$previous'"; } ?>>
                    <span aria-hidden="true">&laquo;</span>
                    <span class="sr-only">Previous</span>
                </a>
            </li>
            <?php 
            for($x=1;$x<=$total_halaman;$x++){
                ?> 
                <li class="page-item"><a class="page-link" href="?m=discussion&student_id=<?= $student_id ?>&id_material=<?= $id_material ?>&username=<?= $username ?>&Title=<?= $Title ?>&lesson_id=<?= $id ?>&Class=<?= $Class ?>&subjects=<?= $subjects ?>&teachers=<?= $teachers ?>&halaman=<?php echo $x ?>">
                    <?php echo $x; ?></a></li>
                <?php
            }
            ?>				
            <li class="page-item">
                <a  class="page-link" <?php if($halaman < $total_halaman) { echo "href='?m=discussion&student_id={$student_id}&id_material={$id_material}&username={$name}&Title={$Title}&lesson_id={$id}&Class={$Class}&subjects={$subjects}&teachers={$teachers}&halaman=$next'"; } ?>>
                    <span aria-hidden="true">&raquo;</span>
                    <span class="sr-only">Next</span>
                </a>
            </li>
        </ul>
    </nav>
</div>


