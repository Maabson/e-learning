<!-- header -->
<div class="header">
    <p class="font-weight-No.rmal">Panel-teachers ->
        <small><?= $name; ?></small>
        <img src="<?= $url ?>upload/profil/<?= $photo ?>" alt="porfil" width="40" height="40">
        <a href="?m=logsout&username=<?= $name; ?>" class="btn btn-outline-primary button-logsout">logsout
            <?php include ICON . 'logsout.php'; ?></a>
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
                        <li class="list-group-item">
                            <a href="?m=lessonmaterialal"><?php include ICON . 'lesson.php'; ?> Buat material
                                lessons</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=managematerialal"><?php include ICON . 'lesson.php'; ?> Manage material
                                lessons</a>
                        </li>
                        <li class="list-group-item">
                            <a href="?m=manageProfile"><?php include ICON . 'profile.php'; ?> Manage Profile</a>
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


