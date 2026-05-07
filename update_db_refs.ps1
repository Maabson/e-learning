$dbReplacements = @{
    'absen' = 'attendance'
    'admin' = 'admin'
    'diskusi' = 'discussions'
    'guru' = 'teachers'
    'kelas' = 'classes'
    'mapel' = 'subjects'
    'materipelajaran' = 'lesson_materials'
    'pelajaran' = 'lessons'
    'siswa' = 'students'
    'log' = 'logs'
    'jeniskelamin' = 'gender'
    'tempat_lahir' = 'birth_place'
    'tanggal_lahir' = 'birth_date'
    'alamat' = 'address'
    'telepon' = 'phone'
    'namapelajaran' = 'subject_name'
    'ringkasan' = 'summary'
    'idmateri' = 'material_id'
    'idpelajaran' = 'lesson_id'
    'nama' = 'name'
    'nip' = 'teacher_id'
    'nis' = 'student_id'
    'materi' = 'material'
    'waktu' = 'time'
    'isi' = 'content'
    'foto' = 'photo'
    'level' = 'level'
    'date_time' = 'date_time'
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
            foreach ($old in $dbReplacements.Keys) {
                $new = $dbReplacements[$old]
                if ($content -match [regex]::Escape($old)) {
                    $content = $content -replace [regex]::Escape($old), $new
                    $changed = $true
                }
            }
            if ($changed) {
                Set-Content -Path $_.FullName -Value $content
                Write-Host "Updated DB references in $($_.FullName)"
            }
        }
    }
}