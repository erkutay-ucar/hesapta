<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<p class="text-muted">Hoş geldiniz, <?= esc(session('kullanici_adi')) ?>.</p>

<div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
    <div class="col"><a href="<?= site_url('masalar') ?>" class="kisayol"><i class="bi bi-grid-3x3-gap"></i>Masalar</a></div>
    <div class="col"><a href="<?= site_url('aktif-siparisler') ?>" class="kisayol"><i class="bi bi-list-check"></i>Aktif Siparişler</a></div>
    <div class="col"><a href="<?= site_url('gecmis-siparisler') ?>" class="kisayol"><i class="bi bi-clock-history"></i>Geçmiş Siparişler</a></div>
    <div class="col"><a href="<?= site_url('urunler') ?>" class="kisayol"><i class="bi bi-basket"></i>Ürünler</a></div>
    <div class="col"><a href="<?= site_url('kategoriler') ?>" class="kisayol"><i class="bi bi-tags"></i>Kategoriler</a></div>
    <div class="col"><a href="<?= site_url('masa-yonetimi') ?>" class="kisayol"><i class="bi bi-pencil-square"></i>Masa Yönetimi</a></div>
    <div class="col"><a href="<?= site_url('personeller') ?>" class="kisayol"><i class="bi bi-people"></i>Personeller</a></div>
    <div class="col"><a href="<?= site_url('qr-menu') ?>" class="kisayol"><i class="bi bi-qr-code"></i>QR Menü</a></div>
    <div class="col"><a href="<?= site_url('ayarlar') ?>" class="kisayol"><i class="bi bi-gear"></i>Ayarlar</a></div>
</div>

<?= $this->endSection() ?>
