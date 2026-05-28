<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen E-Book</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 12px;
        }
        .btn {
            border-radius: 8px;
        }
        table img {
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container my-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">📚 Manajemen E-Book</h2>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">
                    Logout
                </a>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- BUTTON TAMBAH -->
            <div class="d-flex justify-content-end mb-3">
                <a href="<?= site_url('admin/add') ?>" class="btn btn-success">
                    + Tambah Buku
                </a>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Penerbit</th>
                            <th>Penulis</th>
                            <th>Jenis</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (!empty($ebooks)): ?>
                            <?php foreach ($ebooks as $b): ?>
                                <tr>
                                    <td width="80">
                                        <img src="<?= base_url('assets/uploads/covers/'.$b->cover) ?>" width="60">
                                    </td>

                                    <td><strong><?= $b->judul ?></strong></td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?= $b->penerbit ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= isset($b->penulis) ? $b->penulis : '-' ?>
                                    </td>

                                    <td>
                                        <?= isset($b->jenis) ? $b->jenis : '-' ?>
                                    </td>

                                    <td>
                                        <a href="<?= site_url('admin/edit/'.$b->id) ?>" 
                                           class="btn btn-primary btn-sm">
                                           Edit
                                        </a>

                                        <a href="#" 
                                           class="btn btn-danger btn-sm"
                                           onclick="konfirmasiHapus('<?= site_url('admin/delete/'.$b->id) ?>', '<?= $b->judul ?>')">
                                           Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    Tidak ada data
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                <small class="text-muted">
                    <?= isset($data_info) ? $data_info : '' ?>
                </small>

                <nav>
                    <?= $pagination ?>
                </nav>
            </div>

        </div>
    </div>

</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah kamu yakin ingin menghapus buku: <br>
                <strong id="judulHapus"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="linkHapus" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
    function konfirmasiHapus(url, judul) {
        document.getElementById('judulHapus').innerText = judul;
        document.getElementById('linkHapus').href = url;
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.classList.remove('show');
        });
    }, 4000);
</script>

</body>
</html>