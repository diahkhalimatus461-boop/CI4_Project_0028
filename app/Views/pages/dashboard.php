
<div class="welcome">
    <h2>Halo, selamat datang! 👋</h2>
    <p>Berikut ringkasan informasi akademik mahasiswa.</p>
</div>

<div class="dashboard-cards">

    <div class="info-card">
        <div class="card-icon blue">
            <i class="bi bi-person-fill"></i>
        </div>
        <div>
            <p>Nama Mahasiswa</p>
            <h3><?= esc($mahasiswa['nama'] ?? 'Khalimatus Sa’diah') ?></h3>
        </div>
    </div>

    <div class="info-card">
        <div class="card-icon green">
            <i class="bi bi-card-text"></i>
        </div>
        <div>
            <p>NIM</p>
            <h3><?= esc($mahasiswa['nim'] ?? '25.230.0028') ?></h3>
        </div>
    </div>

    <div class="info-card">
        <div class="card-icon purple">
            <i class="bi bi-calendar"></i>
        </div>
        <div>
            <p>Semester</p>
            <h3><?= esc($mahasiswa['semester'] ?? '2') ?></h3>
        </div>
    </div>

</div>

<div class="content-card">
    <h3>Informasi Akademik</h3>
    <p>
        Selamat menggunakan aplikasi akademik mahasiswa.
        Silakan pilih menu Profil Mahasiswa untuk melihat
        informasi identitas secara lengkap.
    </p>

    <a href="<?= site_url('profil') ?>" class="btn-primary">
        Lihat Profil <i class="bi bi-arrow-right"></i>
    </a>
</div>
