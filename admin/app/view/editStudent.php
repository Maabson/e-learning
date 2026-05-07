<div>
    <form action="?m=processEditStudent" method="post" enctype="multipart/form-data">
        <input type="hidden" name="student_idLama" value="<?= $student_id; ?>">
        <div class="col-md-4">
            <label for="validationCustom03" class="form-label">student_id students</label>
            <input type="text" name="student_id" class="form-control" id="validationCustom03" value="<?= $student_id; ?>" required>
            <div class="invalid-feedback">
                Enter student_id
            </div>
        </div>
        <div class="col-md-8">
            <label for="validationCustom03" class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" id="validationCustom03" value="<?= $name; ?>" required>
            <div class="invalid-feedback">
                Enter Full Name
            </div>
        </div>
        <div class="form-group col-md-2">
            <label for="validationCustom04" class="form-label">Gender</label>
            <select class="form-select form-control" name="gender" id="validationCustom04" required>
                <option selected disabled value=""><?= $gender; ?></option>
                <option value="L">L</option>
                <option value="P">P</option>
            </select>
        </div>
        <div class="row" style="margin-left:0px;">
            <div class="col-md-4">
                <label for="validationCustom03" class="form-label">Birth Place</label>
                <input type="text" name="birth_place" class="form-control" id="validationCustom03" value="<?= $birth_place; ?>" required>
                <div class="invalid-feedback">
                    Birth Place
                </div>
            </div>
            <div class="col-md-4">
                <label for="validationCustom03" class="form-label">Date Lahir</label>
                <input type="date" name="Date_lahir" class="form-control" id="validationCustom03" value="<?= $Date_lahir; ?>" required>
            </div>
        </div>
        <div class="col-md-8">
            <label for="validationCustom03" class="form-label">Address</label>
            <textarea class="form-control" name="Address" id="validationCustom03" cols="30" rows="3" required><?= $Address; ?></textarea>
            <div class="invalid-feedback">
                Masukkan Address
            </div>
        </div>
        <div class="col-md-4">
            <label for="validationCustom03" class="form-label">Phone Number</label>
            <input type="text" name="Phone Number" class="form-control" id="validationCustom03" value="<?= $Phone Number; ?>" required>
            <div class="invalid-feedback">
                Enter Phone Number
            </div>
        </div>
        <div class="col-md-8">
            <label for="validationCustom03" class="form-label">Password</label>
            <input type="text" name="password" class="form-control" id="validationCustom03" value="<?= $password_students; ?>" required>
            <div class="invalid-feedback">
                Enter Password
            </div>
        </div>
        <br>
        <div>
            <a href="?m=manageStudent" class="btn btn-danger"><?php include ICON . 'cancel.php'; ?> Cancel</a>
            <button type="submit" class="btn btn-success"><?php include ICON . 'save.php'; ?> Save</button>
        </div>
    </form>
</div>


