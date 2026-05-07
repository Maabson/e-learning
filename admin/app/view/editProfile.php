<div>
    <form action="?m=processEditProfile" method="post" enctype="multipart/form-data">
        <input type="hidden" name="usernameLama" value="<?= $username; ?>">
        <input type="hidden" name="photo" value="<?= $photo; ?>">
        <div class="col-md-4">
            <label for="validationCustom03" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" id="validationCustom03" value="<?= $username; ?>" required>
            <div class="invalid-feedback">
                Create New Username
            </div>
        </div>
        <div class="col-md-8">
            <label for="validationCustom03" class="form-label">Password</label>
            <input type="text" name="password" class="form-control" id="validationCustom03" value="<?= $password_dafault; ?>" required>
            <div class="invalid-feedback">
                Buat password baru
            </div>
        </div>

        <div class="form-group col-md-6">
            <label for="validationCustom04" class="form-label">photo profil</label>
            <input type="file" name="photo" class="form-control" id="validationCustom03" required>
            <p><small>*mActionmal <b>1 Mb</b></small></p>
        </div>
        <br>
        <div>
            <a href="?m=manageProfile" class="btn btn-danger"><?php include ICON . 'cancel.php'; ?> Cancel</a>
            <button type="submit" class="btn btn-success"><?php include ICON . 'save.php'; ?> Save</button>
        </div>
    </form>
</div>


