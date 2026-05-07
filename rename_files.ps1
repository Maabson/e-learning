$renameMap = @{
    "buatKelas.php" = "createClass.php"
    "buatMapel.php" = "createSubject.php"
    "daftarKelas.php" = "listClasses.php"
    "daftarMapel.php" = "listSubjects.php"
    "editGuru.php" = "editTeacher.php"
    "editProfil.php" = "editProfile.php"
    "editSiswa.php" = "editStudent.php"
    "manageGuru.php" = "manageTeacher.php"
    "manageKelas.php" = "manageClass.php"
    "managePelajaran.php" = "manageSubject.php"
    "manageProfil.php" = "manageProfile.php"
    "manageSiswa.php" = "manageStudent.php"
    "tambahAdmin.php" = "addAdmin.php"
    "tambahGuru.php" = "addTeacher.php"
    "tambahSiswa.php" = "addStudent.php"
    "hapusAdmin.php" = "deleteAdmin.php"
    "hapusGuru.php" = "deleteTeacher.php"
    "hapusKelas.php" = "deleteClass.php"
    "hapusKelasSiswa.php" = "deleteClassStudent.php"
    "hapusLog.php" = "deleteLog.php"
    "hapusMapel.php" = "deleteSubject.php"
    "hapusPelajaran.php" = "deleteLesson.php"
    "hapusSiswa.php" = "deleteStudent.php"
    "prosesBuatKelas.php" = "processCreateClass.php"
    "prosesBuatMapel.php" = "processCreateSubject.php"
    "prosesEditGuru.php" = "processEditTeacher.php"
    "prosesEditProfil.php" = "processEditProfile.php"
    "prosesEditSiswa.php" = "processEditStudent.php"
    "prosesTambahAdmin.php" = "processAddAdmin.php"
    "prosesTambahGuru.php" = "processAddTeacher.php"
    "prosesTambahKelas.php" = "processAddClass.php"
    "prosesTambahPelajaran.php" = "processAddLesson.php"
    "prosesTambahSiswa.php" = "processAddStudent.php"
    "diskusi.php" = "discussion.php"
    "manageMateri.php" = "manageMaterial.php"
    "materiPelajaran.php" = "lessonMaterial.php"
    "prosesBuatMateri.php" = "processCreateMaterial.php"
    "hapusMateri.php" = "deleteMaterial.php"
    "prosesPostDiskusi.php" = "processPostDiscussion.php"
    "berita.php" = "news.php"
    "pelajaran.php" = "lesson.php"
    "pesan.php" = "message.php"
    "profil.php" = "profile.php"
    "user_cek.php" = "user_check.php"
    "user_many.php" = "user_many.php"
    "user_plus.php" = "user_plus.php"
}

$folders = @(
    "c:\xampp\htdocs\e-learning\admin\app\control",
    "c:\xampp\htdocs\e-learning\admin\app\Model",
    "c:\xampp\htdocs\e-learning\admin\app\view",
    "c:\xampp\htdocs\e-learning\teacher\app\control",
    "c:\xampp\htdocs\e-learning\teacher\app\Model",
    "c:\xampp\htdocs\e-learning\teacher\app\view",
    "c:\xampp\htdocs\e-learning\student\app\control",
    "c:\xampp\htdocs\e-learning\student\app\Model",
    "c:\xampp\htdocs\e-learning\student\app\view",
    "c:\xampp\htdocs\e-learning\asset\icon"
)

foreach ($folder in $folders) {
    if (Test-Path $folder) {
        Get-ChildItem -Path $folder -File | ForEach-Object {
            if ($renameMap.ContainsKey($_.Name)) {
                $newName = $renameMap[$_.Name]
                Rename-Item -Path $_.FullName -NewName $newName
                Write-Host "Renamed $($_.Name) to $newName in $folder"
            }
        }
    }
}