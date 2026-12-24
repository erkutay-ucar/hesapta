<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">Ürün Bilgileri</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('urunler/duzenle/' . $urun['id']) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Ürün Adı</label>
                        <input type="text" name="name" class="form-control" value="<?= esc(old('name', $urun['name'])) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($kategoriler as $kategori): ?>
                                <option value="<?= $kategori['id'] ?>" <?= old('category_id', $urun['category_id']) == $kategori['id'] ? 'selected' : '' ?>>
                                    <?= esc($kategori['name']) ?><?= $kategori['is_active'] == 0 ? ' (pasif)' : '' ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fiyat (₺)</label>
                        <input type="text" name="price" class="form-control" inputmode="decimal" value="<?= esc(old('price', number_format((float) $urun['price'], 2, ',', ''))) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fotoğraf</label>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <?= urun_resmi($urun) ?>
                            <?php if ($urun['image']): ?>
                                <div class="form-check">
                                    <input type="checkbox" name="resmi_kaldir" value="1" class="form-check-input" id="resmiKaldir">
                                    <label class="form-check-label" for="resmiKaldir">Fotoğrafı kaldır</label>
                                </div>
                            <?php endif ?>
                        </div>
                        <input type="file" name="resim" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea name="description" class="form-control" rows="2"><?= esc(old('description', $urun['description'])) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Kaydet</button>
                    <a href="<?= site_url('urunler') ?>" class="btn btn-secondary">Geri</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">Durum</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('urunler/durum/' . $urun['id']) ?>">
                    <?= csrf_field() ?>

                    <?php if ($urun['is_active'] == 1): ?>
                        <button type="submit" class="btn btn-outline-secondary">Pasif Yap</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-outline-success">Aktif Yap</button>
                    <?php endif ?>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Ürünü Sil</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('urunler/sil/' . $urun['id']) ?>" onsubmit="return confirm('<?= esc($urun['name'], 'js') ?> silinsin mi?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Ürünü Sil</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
