<?php $classes = $classes ?? []; ?>
<?php /** @var array $classes */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Kelas</title>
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
            <div>
                <h3 class="mb-1">Kelas</h3>
                <p class="muted mb-0">Atur penawaran kelas dan jumlah kursi tersedia.</p>
            </div>
            <?php if (is_admin()): ?>
            <a href="<?= site_url('classes/create') ?>" class="btn btn-noir"><i class="fa-solid fa-plus"></i> Tambah Kelas</a>
            <?php endif; ?>
        </div>
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
        <div class="table-card">
            <table class="table table-hover align-middle datatable">
                <thead><tr><th>#</th><th>Nama</th><th>Kategori</th><th>Kuota</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><?= $class->id ?></td>
                            <td><?= htmlspecialchars($class->name) ?></td>
                            <td><span class="badge badge-noir"><?= htmlspecialchars($class->category) ?></span></td>
                            <td><?= htmlspecialchars($class->quota) ?></td>
                            <td><?= htmlspecialchars($class->description) ?></td>
                            <td>
                                <?php if (is_admin()): ?>
                                    <a href="<?= site_url('classes/edit/' . $class->id) ?>" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-pen"></i></a>
                                    <?= form_open(site_url('classes/delete/' . $class->id), ['class' => 'd-inline delete-form']) ?>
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

