$sqlReplacements = @{
    '`absen`' = '`attendance`'
    '`admin`' = '`admin`'
    '`diskusi`' = '`discussions`'
    '`guru`' = '`teachers`'
    '`kelas`' = '`classes`'
    '`mapel`' = '`subjects`'
    '`materipelajaran`' = '`lesson_materials`'
    '`pelajaran`' = '`lessons`'
    '`siswa`' = '`students`'
    '`log`' = '`logs`'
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
    'kelas' = 'class'
    'mapel' = 'subject'
    'pelajaran' = 'lesson'
    'materi' = 'material'
    'diskusi' = 'discussion'
    'absen' = 'attendance'
    'waktu' = 'time'
    'isi' = 'content'
    'foto' = 'photo'
    'level' = 'level'
    'date_time' = 'date_time'
}

$content = Get-Content -Path "c:\xampp\htdocs\e-learning\e-learning.sql" -Raw
$changed = $false
foreach ($old in $sqlReplacements.Keys) {
    $new = $sqlReplacements[$old]
    if ($content -match [regex]::Escape($old)) {
        $content = $content -replace [regex]::Escape($old), $new
        $changed = $true
    }
}
if ($changed) {
    Set-Content -Path "c:\xampp\htdocs\e-learning\e-learning.sql" -Value $content
    Write-Host "Updated SQL file"
}