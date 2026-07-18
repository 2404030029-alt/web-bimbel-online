<!doctype html>
<html>
<head>
    <title>Grades</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<?php $this->load->view('partials/sidebar'); ?>
<main class="main-content">
    <h3>Daftar Nilai</h3>
    <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
    <a href="<?= site_url('grades/create') ?>" class="btn btn-noir">Tambah Nilai</a>
    <div class="table-card mt-3">
        <table class="table">
            <thead><tr><th>ID</th><th>Student</th><th>Material</th><th>Score</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($grades as $g): ?>
                <tr>
                    <td><?= $g->id ?></td>
                    <td><?= $g->student_id ?></td>
                    <td><?= $g->material_id ?></td>
                    <td><?= $g->score ?></td>
                    <td><a href="<?= site_url('grades/edit/'.$g->id) ?>" class="btn btn-sm btn-outline-light">Edit</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
