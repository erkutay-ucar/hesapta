<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($baslik ?? 'Hesapta') ?> - Hesapta</title>
    <link rel="icon" href="<?= base_url('favicon.ico?v=3') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/hesapta.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$menu = [];

if (session('rol') === 'manager') {
    $menu = [
        ['yonetim', 'Ana Sayfa', 'bi-house'],
        ['masalar', 'Masalar', 'bi-grid-3x3-gap'],
        ['aktif-siparisler', 'Aktif Siparişler', 'bi-list-check'],
        ['gecmis-siparisler', 'Geçmiş Siparişler', 'bi-clock-history'],
        ['masa-yonetimi', 'Masa Yönetimi', 'bi-pencil-square'],
        ['kategoriler', 'Kategoriler', 'bi-tags'],
        ['urunler', 'Ürünler', 'bi-basket'],
        ['personeller', 'Personeller', 'bi-people'],
        ['qr-menu', 'QR Menü', 'bi-qr-code'],
        ['ayarlar', 'Ayarlar', 'bi-gear'],
    ];
}

if (session('rol') === 'cashier' || session('rol') === 'waiter') {
    $menu = [
        ['masalar', 'Masalar', 'bi-grid-3x3-gap'],
    ];
}
?>

<div class="ust-bar d-lg-none d-flex align-items-center px-3 py-2">
    <button class="btn btn-outline-light me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#yanMenu">
        <i class="bi bi-list"></i>
    </button>
    <img src="<?= base_url('img/amblem-beyaz.png') ?>" alt="" style="height: 28px;" class="me-2">
    <strong><?= esc($baslik ?? 'Hesapta') ?></strong>
</div>

<div class="d-flex">
    <div class="yan-menu offcanvas-lg offcanvas-start" tabindex="-1" id="yanMenu">
        <div class="offcanvas-header pb-0">
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#yanMenu"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-3">
            <a href="<?= site_url(ana_sayfa_adresi(session('rol'))) ?>" class="marka mb-3">
                <img src="<?= base_url('img/amblem-beyaz.png') ?>" alt="" style="height: 32px;" class="me-1"> hesapta
            </a>

            <div class="kullanici-bilgisi mb-3">
                <?php if (session('restoran_adi')): ?>
                    <div class="fw-semibold text-white"><?= esc(session('restoran_adi')) ?></div>
                <?php endif ?>
                <?= esc(session('kullanici_adi')) ?> &middot; <?= esc(rol_adi(session('rol'))) ?>
            </div>

            <nav class="w-100">
                <?php foreach ($menu as $link): ?>
                    <a href="<?= site_url($link[0]) ?>" class="menu-linki <?= url_is($link[0] . '*') ? 'aktif' : '' ?>">
                        <i class="bi <?= $link[2] ?>"></i> <?= $link[1] ?>
                    </a>
                <?php endforeach ?>

                <a href="<?= site_url('cikis') ?>" class="menu-linki cikis mt-3">
                    <i class="bi bi-box-arrow-right"></i> Çıkış
                </a>
            </nav>
        </div>
    </div>

    <main class="flex-grow-1 p-3 p-lg-4" style="min-width: 0;">
        <h3 class="mb-4 d-none d-lg-block"><?= esc($baslik ?? '') ?></h3>

        <?php if (session()->getFlashdata('basari')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('basari')) ?></div>
        <?php endif ?>

        <?php if (session()->getFlashdata('hata')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('hata')) ?></div>
        <?php endif ?>

        <?php if (session()->getFlashdata('hatalar')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('hatalar') as $hataMesaji): ?>
                    <div><?= esc($hataMesaji) ?></div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <?= $this->renderSection('icerik') ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
