<!-- header -->
<div class="header">
    <p class="font-weight-No.rmal">Panel-admin ->
        <small><?= $username; ?></small>
        <img src="<?= $url ?>upload/profil/<?= $photo ?>" alt="porfil" width="40" height="40">
        <a href="?m=logsout" class="btn btn-outline-primary button-logsout"
            onclick="return confirm('Are you sure you want to logsout?');">logsout <?php include ICON . 'logsout.php'; ?></a>
    </p>
</div>
<!-- main -->
<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="card card-sidebar">
                <div class="card-header">
                    <h5>Navigasi</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="?m=home"><?php include ICON . 'home.php'; ?> Home</a>
                        </li>
                        <?php
                        if ($leveladmin == "admin") { ?>
                        <li class="list-group-item">
                            <a href="?m=manageadmin"><?php include ICON . 'user_plus.php'; ?> Manage admin</a>
                        </li>
                        <?php }
                        ?>
                        <li class="list-group-item">
                            <a href="?m=manageTeacher"><?php include ICON . 'user_check.php'; ?> Manage teachers</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=manageStudent"><?php include ICON . 'user_many.php'; ?> Manage students</a>
                        </li>

                        <li class="list-group-item">
                            <a href="?m=manageClass"> <?php include ICON . 'add.php'; ?> Tambah Class</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=createClass"> <?php include ICON . 'add.php'; ?> Buat Class students</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=listClasses"> <?php include ICON . 'lesson.php'; ?> Daftar Class students</a>
                        </li>

                        <li class="list-group-item">
                            <a href="?m=manageSubject"><?php include ICON . 'add.php'; ?> Tambah lessons</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=createSubject"><?php include ICON . 'add.php'; ?> Buat subjects Class</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=listSubjects"><?php include ICON . 'lesson.php'; ?> Daftar subjects Class</a>
                        </li>

                        <li class="list-group-item">
                            <a href="?m=manageProfile"><?php include ICON . 'profile.php'; ?> Manage Profile</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=logs"><?php include ICON . 'history.php'; ?> logs Activity</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="main">
            <div class="card card-main">
                <div class="card-header">
                    <h5><?php echo $title; ?></h5>
                </div>
                <div class="card-body">
                    <?php include $submain; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer -->
<div class="footer">
    <center>
        <p>COPYRIGHT &copy 2021 Febi Arifin</p>
    </center>
</div>


