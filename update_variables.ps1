$varReplacements = @{
    '$nama' = '$name'
    '$jeniskelamin' = '$gender'
    '$tempat_lahir' = '$birthPlace'
    '$tanggal_lahir' = '$birthDate'
    '$alamat' = '$address'
    '$telepon' = '$phone'
    '$namapelajaran' = '$subjectName'
    '$ringkasan' = '$summary'
    '$nip' = '$teacherId'
    '$nis' = '$studentId'
    '$idmateri' = '$materialId'
    '$idpelajaran' = '$lessonId'
    '$kelas' = '$class'
    '$usernameLama' = '$oldUsername'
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
            foreach ($old in $varReplacements.Keys) {
                $new = $varReplacements[$old]
                if ($content -match [regex]::Escape($old)) {
                    $content = $content -replace [regex]::Escape($old), $new
                    $changed = $true
                }
            }
            if ($changed) {
                Set-Content -Path $_.FullName -Value $content
                Write-Host "Updated variables in $($_.FullName)"
            }
        }
    }
}