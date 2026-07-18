<!doctype html>
<html>
<head>
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<?php $this->load->view('partials/sidebar'); ?>
<main class="main-content">
    <h3>Tandai Absen</h3>
    <?= form_open() ?>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">ID Kelas</label><input name="class_id" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">ID Siswa</label><input name="student_id" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Status</label>
                <select name="status" class="form-select"><option value="present">Hadir</option><option value="absent">Tidak Hadir</option></select>
            </div>
        </div>
        <button class="btn btn-noir mt-3">Simpan Absen</button>
    <?= form_close() ?>
</main>
</body>
</html>
