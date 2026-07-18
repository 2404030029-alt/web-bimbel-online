<aside class="sidebar">
    <div class="brand-box">
        <div class="brand-icon"><i class="fa-solid fa-fire"></i></div>
        <div><h4>NOIR ACADEMY</h4><p>Platform Pembelajaran</p></div>
    </div>
    <nav class="nav-links">
        <a href="<?= site_url('dashboard') ?>"><i class="fa-solid fa-gauge"></i> Dasbor</a>
        <?php if (is_admin()): ?>
            <a href="<?= site_url('students') ?>"><i class="fa-solid fa-users"></i> Siswa</a>
        <?php endif; ?>
        <a href="<?= site_url('classes') ?>"><i class="fa-solid fa-chalkboard"></i> Kelas</a>
        <?php if (is_teacher_or_admin()): ?>
            <a href="<?= site_url('materials') ?>"><i class="fa-solid fa-book-open"></i> Materi</a>
        <?php endif; ?>
        <?php if (is_admin()): ?>
            <a href="<?= site_url('enrollments') ?>"><i class="fa-solid fa-right-to-bracket"></i> Pendaftaran</a>
            <a href="<?= site_url('instructors') ?>"><i class="fa-solid fa-chalkboard-user"></i> Instruktur</a>
        <?php endif; ?>
        <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
        <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
    </nav>
</aside>
