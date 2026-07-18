<!doctype html>
<html>
<head>
    <title>Edit Grade</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<?php $this->load->view('partials/sidebar'); ?>
<main class="main-content">
    <h3>Edit Nilai</h3>
    <?= form_open() ?>
        <div class="mb-3">
            <label class="form-label">Skor</label>
            <input type="number" name="score" class="form-control" value="<?= set_value('score', $grade->score) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control"><?= set_value('notes', $grade->notes) ?></textarea>
        </div>
        <button class="btn btn-noir">Simpan</button>
    <?= form_close() ?>
</main>
</body>
</html>
