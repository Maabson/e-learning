$uiReplacements = @{
    "Tambah Admin" = "Add Admin"
    "Tambah Guru" = "Add Teacher"
    "Tambah Siswa" = "Add Student"
    "Batal" = "Cancel"
    "Simpan" = "Save"
    "Kembali" = "Back"
    "Edit Foto" = "Edit Photo"
    "Nama Lengkap" = "Full Name"
    "Jenis Kelamin" = "Gender"
    "Tempat Lahir" = "Birth Place"
    "Tanggal Lahir" = "Birth Date"
    "Alamat" = "Address"
    "Telepon" = "Phone Number"
    "Nomor Telepon" = "Phone Number"
    "Masukkan Username" = "Enter Username"
    "Masukkan Password" = "Enter Password"
    "Masukkan NIP" = "Enter NIP"
    "Masukkan NIS" = "Enter NIS"
    "Masukkan Nama Lengkap" = "Enter Full Name"
    "Masukkan Alamat" = "Enter Address"
    "Masukkan Nomor Telepon" = "Enter Phone Number"
    "Pilih Foto profil" = "Select Profile Photo"
    "Buat username baru" = "Create New Username"
    "NO" = "No."
    "Aksi" = "Action"
    "Mata Pelajaran" = "Subject"
    "Judul" = "Title"
    "Ringkasan" = "Summary"
    "Kelas" = "Class"
    "Tanggal" = "Date"
    "Selamat datang admin" = "Welcome Admin"
    "Selamat datang guru" = "Welcome Teacher"
    "Selamat datang" = "Welcome"
    "Manage Profil" = "Manage Profile"
    "Data diri" = "Personal Data"
    "Silahkan login kembali !" = "Please log in again!"
    "Tidak terhubung ke database" = "Not connected to database"
    "Username dan Password salah." = "Username and Password are incorrect."
    "Yakin ingin dihapus ?" = "Are you sure you want to delete?"
    "Yakin ingin logout ?" = "Are you sure you want to logout?"
    "Yakin ingin menghapus semua log activity ?" = "Are you sure you want to delete all activity logs?"
    "Login Berhasil" = "Login Successful"
    "Hallo" = "Hello"
    "Siswa sukses ditambahkan." = "Student added successfully."
    "Siswa gagal ditambahkan." = "Failed to add student."
    "Data Siswa berhasil di hapus." = "Student data deleted successfully."
    "Data Guru berhasil di hapus." = "Teacher data deleted successfully."
    "Data Kelas berhasil di hapus." = "Class data deleted successfully."
    "Mata pelajaran berhasil di hapus." = "Subject deleted successfully."
    "Data admin berhasil di hapus." = "Admin data deleted successfully."
    "Data log berhasil di hapus." = "Log data deleted successfully."
    "Mapel Kelas berhasil di hapus." = "Class Subject deleted successfully."
    "Materi berhasil dibuat." = "Material created successfully."
    "Sudah absen" = "Already attended"
    "Absen berhasil" = "Attendance recorded successfully"
    "Diskusi" = "Discussion"
    "Lihat Materi" = "View Material"
    "Buat Materi Pelajaran" = "Create Lesson Material"
    "Absen" = "Attendance"
    "Kode" = "Code"
    "Pilih...." = "Select..."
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
            foreach ($old in $uiReplacements.Keys) {
                $new = $uiReplacements[$old]
                if ($content -match [regex]::Escape($old)) {
                    $content = $content -replace [regex]::Escape($old), $new
                    $changed = $true
                }
            }
            if ($changed) {
                Set-Content -Path $_.FullName -Value $content
                Write-Host "Translated UI in $($_.FullName)"
            }
        }
    }
}