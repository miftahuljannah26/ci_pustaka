<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-section {
            max-width: 700px;
            margin: auto;
            margin-top: 40px;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container form-section">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-book"></i>
                <?= isset($ebook) ? '✏️ Edit E-Book' : '📚 Tambah E-Book Baru' ?>
            </h5>
        </div>

        <div class="card-body">

            <!-- ALERT ERROR -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- ALERT SUCCESS -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data"
                  action="<?= isset($ebook) ? site_url('admin/update/' . $ebook->id) : site_url('admin/save') ?>">

                <div class="mb-3">
                    <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control"
                           value="<?= isset($ebook) ? $ebook->judul : '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= isset($ebook) ? $ebook->deskripsi : '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" id="penulis" class="form-control"
                           value="<?= isset($ebook) ? $ebook->penulis : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <input type="text" name="penerbit" class="form-control"
                           value="<?= isset($ebook) ? $ebook->penerbit : '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Buku</label>
                    <input type="text" name="jenis" class="form-control"
                           value="<?= isset($ebook) ? $ebook->jenis : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Upload Cover <?= isset($ebook) ? '(Kosongkan jika tidak ingin ganti)' : '' ?>
                    </label>
                    <input type="file" name="cover" class="form-control" accept="image/jpg,image/jpeg,image/png">
                    <small class="text-muted">Maksimal 2MB, format JPG/PNG</small>

                    <?php if (isset($ebook) && $ebook->cover): ?>
                        <small>Cover saat ini:</small><br>
                        <img src="<?= base_url('assets/uploads/covers/' . $ebook->cover) ?>"
                             width="120" class="img-thumbnail mt-1">
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Upload File Buku (PDF) <?= isset($ebook) ? '(Kosongkan jika tidak ingin ganti)' : '' ?>
                    </label>
                    <input type="file" name="file" class="form-control" accept="application/pdf">
                    <small class="text-muted">Maksimal 2MB, format PDF</small>

                    <?php if (isset($ebook) && $ebook->file): ?>
                        <small>File buku saat ini:</small><br>
                        <a href="<?= base_url('assets/uploads/books/' . $ebook->file) ?>" target="_blank">
                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i> <?= $ebook->file ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan
                    </button>
                    <a href="<?= site_url('admin') ?>" class="btn btn-secondary ms-2">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>