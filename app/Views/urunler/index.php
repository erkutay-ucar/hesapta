<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('urunler/ekle') ?>" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Ürün Ekle</a>

<?php if ($seciliKategori): ?>
    <div class="alert alert-info">
        Sadece <strong><?= esc($seciliKategori['name']) ?></strong> kategorisi gösteriliyor.
        <a href="<?= site_url('urunler') ?>">Tüm ürünleri göster</a>
    </div>
<?php endif ?>

<?php if (empty($kategoriyeGore)): ?>
    <div class="card mb-4">
        <div class="card-body">Ürün yok.</div>
    </div>
<?php endif ?>

<?php foreach ($kategoriyeGore as $kategoriAdi => $urunler): ?>
    <div class="card mb-4">
        <div class="card-header">
            <?= esc($kategoriAdi) ?>
            <?php if ($urunler[0]['kategori_aktif'] == 0): ?>
                <span class="badge bg-secondary">Kategori pasif</span>
            <?php endif ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 64px;"></th>
                        <th>Ürün</th>
                        <th class="text-end">Fiyat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($urunler as $urun): ?>
                        <tr>
                            <td><?= urun_resmi($urun) ?></td>
                            <td>
                                <?= esc($urun['name']) ?>
                                <?php if ($urun['is_active'] == 0): ?>
                                    <span class="badge bg-secondary">Pasif</span>
                                <?php endif ?>
                                <?php if ($urun['description']): ?>
                                    <div class="small text-muted"><?= esc($urun['description']) ?></div>
                                <?php endif ?>
                            </td>
                            <td class="text-end"><?= para($urun['price']) ?></td>
                            <td class="text-end">
                                <a href="<?= site_url('urunler/duzenle/' . $urun['id']) ?>" class="btn btn-sm btn-outline-primary">Düzenle</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
<?php endforeach ?>

<?= $this->endSection() ?>
