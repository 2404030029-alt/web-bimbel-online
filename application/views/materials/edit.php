<?php $material = $material ?? (object)[]; $classes = $classes ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Edit Materi</title>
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
            <div><h4>NOIR ACADEMY</h4><p>Platform Pembelajaran</p></div>
        </div>
        <nav class="nav-links">
            <a href="<?= site_url('dashboard') ?>"><i class="fa-solid fa-gauge"></i> Dasbor</a>
            <a href="<?= site_url('students') ?>"><i class="fa-solid fa-users"></i> Siswa</a>
            <a href="<?= site_url('classes') ?>"><i class="fa-solid fa-chalkboard"></i> Kelas</a>
            <a class="active" href="<?= site_url('materials') ?>"><i class="fa-solid fa-book-open"></i> Materi</a>
            <a href="<?= site_url('enrollments') ?>"><i class="fa-solid fa-right-to-bracket"></i> Pendaftaran</a>
            <a href="<?= site_url('instructors') ?>"><i class="fa-solid fa-chalkboard-user"></i> Instruktur</a>
            <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
            <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </aside>
    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div><h3 class="mb-1">Edit Materi</h3><p class="muted mb-0">Perbarui konten dan sumber materi.</p></div>
            <a href="<?= site_url('materials') ?>" class="btn btn-outline-light"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
        <div class="table-card">
            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
            <?= form_open_multipart('materials/edit/' . $material->id) ?>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Judul Materi</label><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($material->title) ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Kelas</label><select name="class_id" class="form-select" required>
                        <?php foreach ($classes as $class): ?><option value="<?= $class->id ?>" <?= $class->id == $material->class_id ? 'selected' : '' ?>><?= htmlspecialchars($class->name) ?></option><?php endforeach; ?>
                    </select></div>
                    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($material->description) ?></textarea></div>
                    <div class="col-md-6"><label class="form-label">Upload PDF</label><input type="file" name="pdf_file" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Link Youtube</label><input type="url" name="youtube_link" class="form-control" value="<?= htmlspecialchars($material->youtube_link) ?>" required></div>
                </div>
                <button type="submit" class="btn btn-noir mt-4"><i class="fa-solid fa-save"></i> Perbarui Materi</button>
            <?= form_close() ?>
        </div>
    </main>
</div>
</body>
</html>

