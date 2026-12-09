
<div class="content-card">
    <div class="profile-heading">
        <div class="profile-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div>
            <h2><?= esc($mahasiswa['nama'] ?? 'Khalimatus Sa’diah') ?></h2>
            <p>Mahasiswa Sistem Informasi</p>
        </div>
    </div>

    <hr>

    <h3>Informasi Pribadi</h3>

    <table class="profile-table">
        <tr>
            <th>Nama Mahasiswa</th>
            <td><?= esc($mahasiswa['nama'] ?? 'Khalimatus Sa’diah') ?></td>
        </tr>
        <tr>
            <th>NIM</th>
            <td><?= esc($mahasiswa['nim'] ?? '25.230.0028') ?></td>
        </tr>
        <tr>
            <th>Program Studi</th>
            <td><?= esc($mahasiswa['prodi'] ?? 'Sistem Informasi') ?></td>
        </tr>
        <tr>
            <th>Semester</th>
            <td><?= esc($mahasiswa['semester'] ?? '2') ?></td>
        </tr>
        <tr>
            <th>Kampus</th>
            <td><?= esc($mahasiswa['kampus'] ?? 'Institut Widya Pratama Pekalongan') ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= esc($mahasiswa['email'] ?? 'diahkhalimatus494@gmail.com') ?></td>
        </tr>
    </table>
</div>
