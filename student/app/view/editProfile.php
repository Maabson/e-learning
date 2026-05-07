<div>
    <form action="?m=processEditProfile&username=<?= $name; ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="teacher_id" value="<?= $teacher_id; ?>">
        <input type="hidden" name="password" value="<?= $password; ?>">
        <div class="form-group col-md-6">
            <label for="validationCustom04" class="form-label">Select Profile Photo</label>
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


