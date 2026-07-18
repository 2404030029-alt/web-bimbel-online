<?php
    $stats = $stats ?? ['students' => 0, 'classes' => 0, 'materials' => 0, 'instructors' => 0];
    $recent_activity = $recent_activity ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Dasbor</title>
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
                <a href="<?= site_url('students') ?>"><i class="fa-solid fa-users"></i> Siswa</a>
                <a href="<?= site_url('classes') ?>"><i class="fa-solid fa-chalkboard"></i> Kelas</a>
                <a href="<?= site_url('materials') ?>"><i class="fa-solid fa-book-open"></i> Materi</a>
                <a href="<?= site_url('enrollments') ?>"><i class="fa-solid fa-right-to-bracket"></i> Pendaftaran</a>
                <a href="<?= site_url('instructors') ?>"><i class="fa-solid fa-chalkboard-user"></i> Instruktur</a>
                <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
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
                        <div class="avatar">A</div>
                        <div>
                            <strong><?= htmlspecialchars($this->session->userdata('name')) ?></strong>
                            <p><?= htmlspecialchars($this->session->userdata('role')) ?></p>
                        </div>
                    </div>
                </div>
            </header>

            <section class="hero-card mb-4">
                <div>
                    <p class="eyebrow">Pusat kendali pembelajaran premium</p>
                    <h2>Selamat datang kembali, <?= htmlspecialchars($this->session->userdata('name')) ?>.</h2>
                    <p class="muted">Lacak performa akademi Anda dengan panel kontrol modern untuk manajemen kursus.</p>
                </div>
                <div class="hero-badge">NOIR • 24/7</div>
            </section>

            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                        <div>
                            <p class="label">Total Siswa</p>
                            <h3><?= $stats['students'] ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-chalkboard"></i></div>
                        <div>
                            <p class="label">Total Kelas</p>
                            <h3><?= $stats['classes'] ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
                        <div>
                            <p class="label">Total Materi</p>
                            <h3><?= $stats['materials'] ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                        <div>
                            <p class="label">Total Pengajar</p>
                            <h3><?= $stats['instructors'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="panel-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Pertumbuhan Siswa</h5>
                            <span class="pill">Langsung</span>
                        </div>
                        <canvas id="studentChart" height="120" style="max-height:220px;"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="panel-card p-4">
                            <h5 class="mb-3">Akses Cepat</h5>
                        <div class="d-grid gap-2">
                            <?php if (is_admin()): ?>
                            <a href="<?= site_url('students') ?>" class="quick-link"><i class="fa-solid fa-user-plus"></i> Tambah Siswa</a>
                            <a href="<?= site_url('instructors') ?>" class="quick-link"><i class="fa-solid fa-id-card"></i> Kelola Instruktur</a>
                            <?php endif; ?>
                            <a href="<?= site_url('classes') ?>" class="quick-link"><i class="fa-solid fa-layer-group"></i> Kelola Kelas</a>
                            <?php if (is_teacher_or_admin()): ?>
                            <a href="<?= site_url('materials') ?>" class="quick-link"><i class="fa-solid fa-file-pdf"></i> Unggah Materi</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="panel-card p-4">
                        <h5 class="mb-3">Aktivitas Terbaru</h5>
                        <div class="activity-list">
                            <?php foreach ($recent_activity as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-dot"></div>
                                    <div>
                                        <strong><?= htmlspecialchars($activity['label']) ?></strong>
                                        <p><?= htmlspecialchars($activity['name']) ?></p>
                                    </div>
                                    <span><?= htmlspecialchars($activity['time']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="panel-card p-4">
                        <h5 class="mb-3">Kondisi Akademi</h5>
                        <div class="pulse-item">
                            <span>Rasio Pendaftaran</span>
                            <strong>89%</strong>
                        </div>
                        <div class="pulse-item">
                            <span>Retensi</span>
                            <strong>92%</strong>
                        </div>
                        <div class="pulse-item">
                            <span>Skor Fokus</span>
                            <strong>94/100</strong>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('studentChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Siswa',
                    data: [12, 19, 16, 24, 29, 35],
                    borderColor: '#E63946',
                    backgroundColor: 'rgba(230,57,70,0.15)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { color: '#9E9E9E' } }, x: { ticks: { color: '#9E9E9E' } } }
            }
        });
    </script>
</body>
</html>

