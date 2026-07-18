<?php
    $stats = $stats ?? ['students' => 0, 'classes' => 0, 'materials' => 0, 'instructors' => 0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Dasbor Pengajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand-box">
                <div class="brand-icon"><i class="fa-solid fa-fire"></i></div>
                <div>
                    <h4>NOIR ACADEMY</h4>
                    <p>Platform Pembelajaran</p>
                </div>
            </div>
            <nav class="nav-links">
                <a class="active" href="<?= site_url('dashboard') ?>"><i class="fa-solid fa-gauge"></i> Dasbor</a>
                <a href="<?= site_url('classes') ?>"><i class="fa-solid fa-chalkboard"></i> Kelas</a>
                <a href="<?= site_url('materials') ?>"><i class="fa-solid fa-book-open"></i> Materi</a>
                <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Cari">
                </div>
                <div class="topbar-actions">
                    <div class="notify-pill"><i class="fa-solid fa-bell"></i></div>
                    <div class="profile-pill">
                        <div class="avatar">P</div>
                        <div>
                            <strong><?= htmlspecialchars($this->session->userdata('name')) ?></strong>
                            <p><?= htmlspecialchars($this->session->userdata('role')) ?></p>
                        </div>
                    </div>
                </div>
            </header>

            <section class="hero-card mb-4">
                <div>
                    <p class="eyebrow">Dashboard Pengajar</p>
                    <h2>Selamat datang, <?= htmlspecialchars($this->session->userdata('name')) ?>.</h2>
                    <p class="muted">Lihat kelas Anda, unggah materi, dan pantau siswa.</p>
                </div>
            </section>

            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-chalkboard"></i></div>
                        <div>
                            <p class="label">Kelas yang Anda ajar</p>
                            <h3><?= $stats['classes'] ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
                        <div>
                            <p class="label">Materi</p>
                            <h3><?= $stats['materials'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-card p-4">
                <h5 class="mb-3">Tugas Terbaru</h5>
                <p class="muted">Belum ada tugas terbaru.</p>
            </div>
        </main>
    </div>
</body>
</html>
