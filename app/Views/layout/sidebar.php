
<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-mortarboard-fill"></i>
        <span>Akademik</span>
    </div>

    <div class="sidebar-label">MENU UTAMA</div>

    <a href="<?= base_url('dashboard') ?>"
       class="menu-link <?= ($active ?? '') == 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="<?= base_url('profil') ?>"
       class="menu-link <?= ($active ?? '') == 'profil' ? 'active' : '' ?>">
        <i class="bi bi-person-circle"></i>
        <span>Profil Mahasiswa</span>
    </a>

    <div class="sidebar-bottom">
        <i class="bi bi-mortarboard"></i>
        Sistem Informasi
    </div>

</aside>
