<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menü - <?= esc($ayar['restaurant_name']) ?></title>
    <link rel="icon" href="<?= base_url('favicon.ico?v=3') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/hesapta.css') ?>" rel="stylesheet">
</head>
<body>
<div class="ust-bar text-center py-4 px-3">
    <h3 class="mb-1"><?= esc($ayar['restaurant_name']) ?></h3>
    <div class="small text-white-50">
        <?php if ($ayar['address']): ?>
            <i class="bi bi-geo-alt"></i> <?= esc($ayar['address']) ?>
        <?php endif ?>
        <?php if ($ayar['phone']): ?>
            <span class="ms-2"><i class="bi bi-telephone"></i> <?= esc($ayar['phone']) ?></span>
        <?php endif ?>
    </div>
</div>

<?php if (! empty($kategoriyeGore)): ?>
    <div class="menu-sekmeleri">
        <div class="kategori-sekmeleri container py-2" style="max-width: 720px;">
            <?php $sira = 0; ?>
            <?php foreach ($kategoriyeGore as $kategoriAdi => $urunler): ?>
                <a href="#kategori<?= $sira ?>" class="btn btn-outline-secondary btn-sm"><?= esc($kategoriAdi) ?></a>
                <?php $sira++; ?>
            <?php endforeach ?>
        </div>
    </div>
<?php endif ?>

<div class="container py-3" style="max-width: 720px;">
    <?php if (empty($kategoriyeGore)): ?>
        <div class="card">
            <div class="card-body">Menüde ürün yok.</div>
        </div>
    <?php endif ?>

    <?php $sira = 0; ?>
    <?php foreach ($kategoriyeGore as $kategoriAdi => $urunler): ?>
        <h5 class="mt-3 mb-2 menu-basligi" id="kategori<?= $sira ?>"><?= esc($kategoriAdi) ?></h5>
        <?php $sira++; ?>

        <div class="card mb-3">
            <div class="card-body py-1">
                <?php foreach ($urunler as $urun): ?>
                    <div class="d-flex align-items-center gap-3 adisyon-satiri">
                        <?= urun_resmi($urun, 'urun-resmi menu-resmi') ?>
                        <div class="flex-grow-1">
                            <div class="fw-semibold"><?= esc($urun['name']) ?></div>
                            <?php if ($urun['description']): ?>
                                <div class="small text-muted"><?= esc($urun['description']) ?></div>
                            <?php endif ?>
                        </div>
                        <div class="fw-bold text-nowrap" style="color: var(--turuncu-koyu);"><?= para($urun['price']) ?></div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    <?php endforeach ?>

    <div class="text-center text-muted small py-3">
        <img src="<?= base_url('img/logo.png') ?>" alt="Hesapta" style="height: 20px; opacity: 0.6;">
    </div>
</div>
</body>
</html>
