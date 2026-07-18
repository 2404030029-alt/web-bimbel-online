<?php $students = $students ?? []; $pagination = $pagination ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="page-shell">
    <?php $this->load->view('partials/sidebar'); ?>
    <main class="main-content">
        <header class="topbar">
            <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="text" placeholder="Cari"></div>
            <div class="topbar-actions">
                <div class="notify-pill"><i class="fa-solid fa-bell"></i></div>
                <div class="profile-pill"><div class="avatar">A</div><div><strong><?= htmlspecialchars($this->session->userdata('name')) ?></strong><p><?= htmlspecialchars($this->session->userdata('role')) ?></p></div></div>
            </div>
        </header>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-1">Siswa</h3>
                <p class="muted mb-0">Kelola data siswa dan foto profil.</p>
            </div>
            <?php if (is_admin()): ?>
            <a href="<?= site_url('students/create') ?>" class="btn btn-noir"><i class="fa-solid fa-plus"></i> Tambah Siswa</a>
            <?php endif; ?>
        </div>
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div><?php endif; ?>
        <div class="table-card">
            <table class="table table-hover align-middle datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= $student->id ?></td>
                            <td><img src="<?= base_url('uploads/' . $student->photo) ?>" alt="photo" class="rounded-circle" width="42" height="42"></td>
                            <td><?= htmlspecialchars($student->name) ?></td>
                            <td><?= htmlspecialchars($student->email) ?></td>
                            <td><?= htmlspecialchars($student->phone) ?></td>
                            <td><?= htmlspecialchars($student->address) ?></td>
                            <td>
                                <?php if (is_admin()): ?>
                                    <a href="<?= site_url('students/edit/' . $student->id) ?>" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-pen"></i></a>
                                    <?= form_open(site_url('students/delete/' . $student->id), ['class' => 'd-inline delete-form']) ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger delete-button"><i class="fa-solid fa-trash"></i></button>
                                    <?= form_close() ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="mt-3">
                <?= $pagination ?>
            </div>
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
    Swal.fire({
        title: 'Hapus data ini?',
        text: 'Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#2A2A2A',
        confirmButtonText: 'Ya, hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
</body>
</html>

