<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('kategoriler/ekle') ?>" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Kategori Ekle</a>

<div class="card mb-4">
    <div class="card-header">Kategoriler</div>
    <div class="card-body">
        <?php if (empty($aktifKategoriler)): ?>
            <p class="mb-0">Aktif kategori yok.</p>
        <?php else: ?>
            <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Ürün Sayısı</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aktifKategoriler as $kategori): ?>
                        <tr>
                            <td><?= esc($kategori['name']) ?></td>
                            <td><a href="<?= site_url('urunler?kategori=' . $kategori['id']) ?>"><?= esc($kategori['urun_sayisi']) ?> ürün</a></td>
                            <td class="text-end">
                                <a href="<?= site_url('kategoriler/duzenle/' . $kategori['id']) ?>" class="btn btn-sm btn-outline-primary">Düzenle</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            </div>
        <?php endif ?>
    </div>
</div>

<?php if (! empty($pasifKategoriler)): ?>
    <div class="card">
        <div class="card-header">Pasif Kategoriler</div>
        <div class="card-body">
            <div class="table-responsive">
            <table class="table align-middle mb-0 text-muted">
                <tbody>
                    <?php foreach ($pasifKategoriler as $kategori): ?>
                        <tr>
                            <td><?= esc($kategori['name']) ?></td>
                            <td><a href="<?= site_url('urunler?kategori=' . $kategori['id']) ?>" class="text-muted"><?= esc($kategori['urun_sayisi']) ?> ürün</a></td>
                            <td class="text-end">
                                <a href="<?= site_url('kategoriler/duzenle/' . $kategori['id']) ?>" class="btn btn-sm btn-outline-secondary">Düzenle</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
