<center>
    <img src="<?= $url ?>upload/profil/<?= $photo ?>" alt="Profil" width="200" height="200" style="border-radius: 100%;box-shadow: 0px 2px 3px black;">
</center>
<br>
<div class="card">
    <div class="card-header">
        <h6>Personal Data : </h6>
    </div>
    <div class="card-body">
        <table cellpadding="10" cellspacing="10">
            <tr>
                <td>student_id </td>
                <td><b><?= $student_id ?></b></td>
            </tr>
            <tr>
                <td>name </td>
                <td><b><?= $name ?></b></td>
            </tr>
            <tr>
                <td>Gender </td>
                <td><b><?= $gender ?></b></td>
            </tr>
            <tr>
                <td>Birth Place </td>
                <td><b><?= $birth_place ?></b></td>
            </tr>
            <tr>
                <td>Date Lahir </td>
                <td><b><?= $Date_lahir ?></b></td>
            </tr>
            <tr>
                <td>Address </td>
                <td><b><?= $Address ?></b></td>
            </tr>
            <tr>
                <td>Phone Number </td>
                <td><b><?= $Phone Number ?></b></td>
            </tr>
            <tr>
                <td>Class </td>
                <td><b><?= $Class ?></b></td>
            </tr>
            <tr>
                <td>Password </td>
                <td><b><?= $password ?></b></td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="?m=editProfile" class="btn btn-primary"><?php include ICON . 'edit.php'; ?> Edit Photo</a>
    </div>
</div>


