<?php $classes = $classes ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Tambah Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="page-shell">
    <?php $this->load->view('partials/sidebar'); ?>
    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div><h3 class="mb-1">Tambah Kelas</h3><p class="muted mb-0">Buat kelas pembelajaran baru.</p></div>
            <a href="<?= site_url('classes') ?>" class="btn btn-outline-light"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
        <div class="table-card">
            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
            <?= form_open('classes/create') ?>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Nama Kelas</label><input type="text" name="name" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Kategori</label><input type="text" name="category" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Kuota</label><input type="number" name="quota" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
                </div>
                <button type="submit" class="btn btn-noir mt-4"><i class="fa-solid fa-save"></i> Simpan Kelas</button>
            <?= form_close() ?>
        </div>
    </main>
</div>
</body>
</html>

