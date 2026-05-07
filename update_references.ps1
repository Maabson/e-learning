$replacements = @{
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
    # URL parameters
    "?m=buatKelas" = "?m=createClass"
    "?m=buatMapel" = "?m=createSubject"
    "?m=daftarKelas" = "?m=listClasses"
    "?m=daftarMapel" = "?m=listSubjects"
    "?m=editGuru" = "?m=editTeacher"
    "?m=editProfil" = "?m=editProfile"
    "?m=editSiswa" = "?m=editStudent"
    "?m=manageGuru" = "?m=manageTeacher"
    "?m=manageKelas" = "?m=manageClass"
    "?m=managePelajaran" = "?m=manageSubject"
    "?m=manageProfil" = "?m=manageProfile"
    "?m=manageSiswa" = "?m=manageStudent"
    "?m=tambahAdmin" = "?m=addAdmin"
    "?m=tambahGuru" = "?m=addTeacher"
    "?m=tambahSiswa" = "?m=addStudent"
    "?m=hapusAdmin" = "?m=deleteAdmin"
    "?m=hapusGuru" = "?m=deleteTeacher"
    "?m=hapusKelas" = "?m=deleteClass"
    "?m=hapusKelasSiswa" = "?m=deleteClassStudent"
    "?m=hapusLog" = "?m=deleteLog"
    "?m=hapusMapel" = "?m=deleteSubject"
    "?m=hapusPelajaran" = "?m=deleteLesson"
    "?m=hapusSiswa" = "?m=deleteStudent"
    "?m=prosesBuatKelas" = "?m=processCreateClass"
    "?m=prosesBuatMapel" = "?m=processCreateSubject"
    "?m=prosesEditGuru" = "?m=processEditTeacher"
    "?m=prosesEditProfil" = "?m=processEditProfile"
    "?m=prosesEditSiswa" = "?m=processEditStudent"
    "?m=prosesTambahAdmin" = "?m=processAddAdmin"
    "?m=prosesTambahGuru" = "?m=processAddTeacher"
    "?m=prosesTambahKelas" = "?m=processAddClass"
    "?m=prosesTambahPelajaran" = "?m=processAddLesson"
    "?m=prosesTambahSiswa" = "?m=processAddStudent"
    "?m=diskusi" = "?m=discussion"
    "?m=manageMateri" = "?m=manageMaterial"
    "?m=materiPelajaran" = "?m=lessonMaterial"
    "?m=prosesBuatMateri" = "?m=processCreateMaterial"
    "?m=hapusMateri" = "?m=deleteMaterial"
    "?m=prosesPostDiskusi" = "?m=processPostDiscussion"
    "?m=pelajaran" = "?m=lesson"
}

$folders = @(
    "c:\xampp\htdocs\e-learning\admin",
    "c:\xampp\htdocs\e-learning\teacher",
    "c:\xampp\htdocs\e-learning\student",
    "c:\xampp\htdocs\e-learning\app",
    "c:\xampp\htdocs\e-learning\config"
)

foreach ($folder in $folders) {
    if (Test-Path $folder) {
        Get-ChildItem -Path $folder -Recurse -File -Include "*.php" | ForEach-Object {
            $content = Get-Content -Path $_.FullName -Raw
            $changed = $false
            foreach ($old in $replacements.Keys) {
                $new = $replacements[$old]
                if ($content -match [regex]::Escape($old)) {
                    $content = $content -replace [regex]::Escape($old), $new
                    $changed = $true
                }
            }
            if ($changed) {
                Set-Content -Path $_.FullName -Value $content
                Write-Host "Updated $($_.FullName)"
            }
        }
    }
}