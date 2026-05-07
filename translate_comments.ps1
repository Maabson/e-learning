$commentReplacements = @{
    "// manage admin" = "// manage admin"
    "// manage guru" = "// manage teacher"
    "// manage siswa" = "// manage student"
    "// manage kelas" = "// manage class"
    "// manage pelajaran" = "// manage subject/lesson"
    "// manage profil" = "// manage profile"
    "// pelajaran" = "// lesson/subject"
    "// lihat materiPelajaran" = "// view lesson material"
    "// cek apakah sudah absen atau belum" = "// check if attendance has been recorded or not"
}

$folders = @(
    "c:\xampp\htdocs\e-learning\admin",
    "c:\xampp\htdocs\e-learning\teacher",
    "c:\xampp\htdocs\e-learning\student",
    "c:\xampp\htdocs\e-learning\app"
)

foreach ($folder in $folders) {
    if (Test-Path $folder) {
        Get-ChildItem -Path $folder -Recurse -File -Include "*.php" | ForEach-Object {
            $content = Get-Content -Path $_.FullName -Raw
            $changed = $false
            foreach ($old in $commentReplacements.Keys) {
                $new = $commentReplacements[$old]
                if ($content -match [regex]::Escape($old)) {
                    $content = $content -replace [regex]::Escape($old), $new
                    $changed = $true
                }
            }
            if ($changed) {
                Set-Content -Path $_.FullName -Value $content
                Write-Host "Translated comments in $($_.FullName)"
            }
        }
    }
}