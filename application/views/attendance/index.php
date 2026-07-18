<!doctype html>
<html>
<head>
    <title>Attendance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<?php $this->load->view('partials/sidebar'); ?>
<main class="main-content">
    <h3>Daftar Absen</h3>
    <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
    <a href="<?= site_url('attendance/mark') ?>" class="btn btn-noir">Tandai Absen</a>
    <div class="table-card mt-3">
        <table class="table">
            <thead><tr><th>ID</th><th>Student</th><th>Class</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            <?php foreach ($records as $r): ?>
                <tr>
                    <td><?= $r->id ?></td>
                    <td><?= $r->student_id ?></td>
                    <td><?= $r->class_id ?></td>
                    <td><?= $r->status ?></td>
                    <td><?= $r->date ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
