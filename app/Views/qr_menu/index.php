<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<?php if ($yerelAdres): ?>
    <div class="alert alert-warning">
        Menü adresi bu bilgisayarı gösterdiği için (<strong>localhost</strong>) telefonlar bu QR kodu açamaz. <code>.env</code> dosyasındaki <code>APP_URL</code> değerini bilgisayarın ağ adresi (IP) veya sitenin alan adı yapın.
    </div>
<?php endif ?>

<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="<?= $qrResmi ?>" alt="QR Menü" class="img-fluid mb-3" style="max-width: 280px;">
                <a href="<?= site_url('qr-menu/indir') ?>" class="btn btn-primary btn-lg w-100"><i class="bi bi-download"></i> QR Kodu İndir</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-8">
        <div class="card">
            <div class="card-header">Menü Adresi</div>
            <div class="card-body">
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= esc($adres) ?>" readonly>
                    <a href="<?= esc($adres) ?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-box-arrow-up-right"></i> Aç</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
