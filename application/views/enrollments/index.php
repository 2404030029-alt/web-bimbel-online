<?php $students = $students ?? []; $classes = $classes ?? []; $enrollments = $enrollments ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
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
            <a href="<?= site_url('materials') ?>"><i class="fa-solid fa-book-open"></i> Materi</a>
            <a class="active" href="<?= site_url('enrollments') ?>"><i class="fa-solid fa-right-to-bracket"></i> Pendaftaran</a>
            <a href="<?= site_url('instructors') ?>"><i class="fa-solid fa-chalkboard-user"></i> Instruktur</a>
            <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
            <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </aside>
    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div><h3 class="mb-1">Pendaftaran</h3><p class="muted mb-0">Daftarkan siswa ke kelas melalui dasbor admin.</p></div>
        </div>
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
        <div class="table-card mb-4">
            <?= form_open('enrollments/create') ?>
                <div class="row g-3">
                    <div class="col-md-5"><label class="form-label">Siswa</label><select name="student_id" class="form-select" required>
                        <option value="">Pilih siswa</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student->id ?>"><?= htmlspecialchars($student->name) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                    <div class="col-md-5"><label class="form-label">Kelas</label><select name="class_id" class="form-select" required>
                        <option value="">Pilih kelas</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class->id ?>"><?= htmlspecialchars($class->name) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-noir w-100" type="submit"><i class="fa-solid fa-plus"></i> Simpan</button></div>
                </div>
            <?= form_close() ?>
        </div>
        <div class="table-card">
            <table class="table table-hover align-middle datatable">
                <thead><tr><th>#</th><th>Siswa</th><th>Kelas</th><th>Tanggal Daftar</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($enrollments as $enrollment): ?>
                        <tr>
                            <td><?= $enrollment->id ?></td>
                            <td><?= htmlspecialchars($enrollment->student_name) ?></td>
                            <td><?= htmlspecialchars($enrollment->class_name) ?></td>
                            <td><?= htmlspecialchars($enrollment->enrolled_at) ?></td>
                            <td>
                                <?= form_open(site_url('enrollments/delete/' . $enrollment->id), ['class' => 'd-inline delete-form']) ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger delete-button"><i class="fa-solid fa-trash"></i></button>
                                <?= form_close() ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    $('.datatable').DataTable({ responsive: true, pageLength: 8 });
});
$('.delete-button').on('click', function (e) {
    e.preventDefault();
    const form = $(this).closest('form');
    Swal.fire({ title: 'Hapus data ini?', text: 'Tindakan ini tidak dapat dibatalkan.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#E63946', cancelButtonColor: '#2A2A2A', confirmButtonText: 'Ya, hapus' }).then((result) => { if (result.isConfirmed) { form.submit(); } });
});
</script>
</body>
</html>

