<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail E-Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link href="<?= base_url('assets/css/bootstrap-icons.css') ?>" rel="stylesheet">
    <style>
body {
    background: linear-gradient(to right, #f8f9fc, #e9eff5);
    font-family: 'Segoe UI', sans-serif;
}
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #f1f5f9;
    color: #1e293b;
    padding: 10px 18px;
    font-weight: 500;
    font-size: 0.95rem;
    border-radius: 30px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    border: 1px solid #cbd5e1;
}

.back-btn:hover {
    background-color: #e0f2fe;
    color: #0284c7;
    border-color: #7dd3fc;
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.1);
}

.back-btn i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

.back-btn:hover i {
    transform: translateX(-4px);
}

.btn-download {
    border-radius: 25px;
    padding: 10px 20px;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.2);
}

.ebook-container {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    transition: all 0.3s ease-in-out;
}

.ebook-container:hover {
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

.ebook-cover {
    width: 100%;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.ebook-cover:hover {
    transform: scale(1.03);
}

.ebook-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
}

.ebook-meta {
    font-size: 1rem;
    color: #6c757d;
    margin-bottom: 6px;
}

.ebook-description {
    font-size: 1rem;
    color: #444;
    line-height: 1.6;
}

@media (max-width: 767.98px) {
    .ebook-title {
        font-size: 1.5rem;
    }
}
</style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row ebook-container align-items-center">

        <div class="col-md-4 mb-4 mb-md-0">
            <img src="<?= base_url('assets/uploads/covers/'.$ebook->cover) ?>" 
                 alt="Cover E-Book" 
                 class="ebook-cover">
        </div>
        <div class="col-md-8">
            <h1 class="ebook-title"><?= $ebook->judul ?></h1>

            <p class="ebook-meta">
                <i class="bi bi-building"></i>
                <strong>Penerbit:</strong> <?= $ebook->penerbit ?>
            </p>
            <p class="ebook-meta">
                <i class="bi bi-bookmark"></i>
                <strong>Jenis:</strong> <?= $ebook->jenis ?>
            </p>
            <hr>
            <h5 class="mt-3 mb-2">
                <i class="bi bi-info-circle"></i> Deskripsi
            </h5>
            <p class="ebook-description">
                <?= nl2br($ebook->deskripsi) ?>
            </p>
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="<?= base_url('assets/uploads/books/'.$ebook->file) ?>" 
                   class="btn btn-primary btn-download">
                    <i class="bi bi-download"></i> Unduh E-Book
                </a>
                <a href="<?= site_url('library') ?>" class="back-btn">
                    <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Koleksi
                </a>
            </div>

        </div>

    </div>
</div>

</body>
</html>
