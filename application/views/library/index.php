<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Koleksi E-Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap-icons.css') ?>" rel="stylesheet">

    <style>

body {
    background: linear-gradient(to right, #eef2f3, #fefefe);
    font-family: 'Segoe UI', sans-serif;
}

.main-title {
    font-size: 2.2rem;
    text-align: center;
    font-weight: 700;
    margin-bottom: 40px;
    color: #333;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card-img-top {
    height: 230px;
    object-fit: cover;
    transition: transform 0.3s ease-in-out;
}

.card:hover .card-img-top {
    transform: scale(1.05);
}

.card-title {
    font-size: 1.05rem;
    font-weight: 600;
    color: #2c3e50;
    min-height: 40px;
}

.card-text {
    font-size: 0.85rem;
    color: #555;
}

.btn-custom {
    font-size: 0.85rem;
    width: 100%;
    margin-bottom: 0.4rem;
    border-radius: 30px;
}

.btn-custom i {
    margin-right: 5px;
}

.card-body {
    display: flex;
    flex-direction: column;
    padding: 1rem;
}

@media (max-width: 576px) {
    .main-title {
        font-size: 1.6rem;
    }
}
</style>
</head>
<body>

<div class="container py-5">
    <h2 class="main-title">📚 Koleksi E-Book Digital</h2>

    <div class="row g-4">
        <?php foreach ($ebooks as $ebook): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="card h-100">
                <img src="<?= base_url('assets/uploads/covers/' . $ebook->cover) ?>" 
                     class="card-img-top" 
                     alt="Cover <?= $ebook->judul ?>">

                <div class="card-body">
                    <h5 class="card-title"><?= $ebook->judul ?></h5>
                    <p class="card-text mb-1">
                        <i class="bi bi-building"></i> <?= $ebook->penerbit ?>
                    </p>
                    <p class="card-text mb-2">
                        <i class="bi bi-journal-text"></i> <?= $ebook->jenis ?>
                    </p>

                    <div class="mt-auto">
                        <a href="<?= site_url('library/detail/' . $ebook->id) ?>" 
                           class="btn btn-outline-primary btn-custom">
                           <i class="bi bi-eye"></i> Lihat Detail
                        </a>

                        <a href="<?= base_url('assets/uploads/books/' . $ebook->file) ?>" 
                           class="btn btn-primary btn-custom" download>
                           <i class="bi bi-download"></i> Unduh
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <hr>

    <div class="container py-5">
        <p class="text-center text-muted mb-4">
            <?= $showing_info ?>
        </p>

        <div class="row">
            <?php foreach ($ebooks as $ebook): ?>
            <?php endforeach; ?>
        </div>

        <nav aria-label="Page navigation example" class="mt-4">
            <?= $pagination ?>
        </nav>
    </div>
</div>

</body>
</html>