<?php $instructors = $instructors ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Instruktur</title>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div><h3 class="mb-1">Instruktur</h3><p class="muted mb-0">Kelola staf pengajar dan bidang keahliannya.</p></div>
            <?php if (is_admin()): ?>
            <a href="<?= site_url('instructors/create') ?>" class="btn btn-noir"><i class="fa-solid fa-plus"></i> Tambah Instruktur</a>
            <?php endif; ?>
        </div>
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
        <div class="table-card">
            <table class="table table-hover align-middle datatable">
                <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Mata Pel</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($instructors as $instructor): ?>
                        <tr>
                            <td><?= $instructor->id ?></td>
                            <td><img src="<?= base_url('uploads/' . $instructor->photo) ?>" alt="photo" class="rounded-circle" width="42" height="42"></td>
                            <td><?= htmlspecialchars($instructor->name) ?></td>
                            <td><?= htmlspecialchars($instructor->email) ?></td>
                            <td><?= htmlspecialchars($instructor->phone) ?></td>
                            <td><?= htmlspecialchars($instructor->subject) ?></td>
                            <td>
                                <?php if (is_admin()): ?>
                                    <a href="<?= site_url('instructors/edit/' . $instructor->id) ?>" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-pen"></i></a>
                                    <?= form_open(site_url('instructors/delete/' . $instructor->id), ['class' => 'd-inline delete-form']) ?>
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

