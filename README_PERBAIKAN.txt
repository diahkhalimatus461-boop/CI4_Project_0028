PERBAIKAN PROJECT CI4_PROJECT_0028

BUKA FOLDER YANG BENAR
- Ekstrak ZIP ini ke lokasi terpisah, misalnya C:\xampp\htdocs\PBW2\CI4_Project_0028_FIXED.
- Di VS Code pilih File > Open Folder, lalu pilih folder CI4_Project_0028_FIXED yang berisi file spark dan composer.json.
- Jangan jalankan folder lama di Downloads atau folder CI4_Project_0028 (2).

PERBAIKAN KODE YANG SUDAH DITERAPKAN
1. Menghapus whitespace sebelum <?php pada Dashboard.php dan Mahasiswa.php agar namespace menjadi deklarasi pertama.
2. Mengubah pemanggilan view Dashboard menjadi view('dashboard'), sesuai lokasi app/Views/dashboard.php.
3. Mengubah pemanggilan view Profil menjadi view('profil'), sesuai lokasi app/Views/profil.php.
4. Mengaktifkan URL Helper pada BaseController.
5. Membuat halaman profil menggunakan data mahasiswa dari controller.
6. Membuat tautan menu menandai halaman yang sedang aktif.

ASET ADMINLTE YANG MASIH HARUS DISALIN
ZIP sumber tidak menyertakan CSS/JS AdminLTE. Dari folder AdminLTE v4.10.4 hasil ekstrak, salin ISI folder:
- dist/css    ke CI4_Project_0028_FIXED/public/assets/css
- dist/js     ke CI4_Project_0028_FIXED/public/assets/js
- dist/assets ke CI4_Project_0028_FIXED/public/assets/assets
Pastikan file ini tersedia:
- public/assets/css/adminlte.css
- public/assets/js/adminlte.js

CARA MENJALANKAN
Buka PowerShell di root folder CI4_Project_0028_FIXED (folder yang berisi file spark), lalu jalankan:
& "C:\xampp\php\php.exe" spark routes
& "C:\xampp\php\php.exe" spark serve
Buka browser:
http://localhost:8080/dashboard
http://localhost:8080/profil

Catatan: folder proyek asli tidak diubah. ZIP ini memakai nama folder baru agar tidak tertukar dengan project lama.
