<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<?php if (empty($kategoriler)): ?>
    <div class="alert alert-warning">
        Ürün eklemek için önce bir kategori ekleyin.
        <a href="<?= site_url('kategoriler/ekle') ?>">Kategori Ekle</a>
    </div>
<?php else: ?>
    <div class="card" style="max-width: 500px;">
        <div class="card-body">
            <form method="post" action="<?= site_url('urunler/ekle') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Ürün Adı</label>
                    <input type="text" name="name" class="form-control" placeholder="Örneğin: Mercimek Çorbası" value="<?= esc(old('name')) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Seçin</option>
                        <?php foreach ($kategoriler as $kategori): ?>
                            <option value="<?= $kategori['id'] ?>" <?= old('category_id') == $kategori['id'] ? 'selected' : '' ?>><?= esc($kategori['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fiyat (₺)</label>
                    <input type="text" name="price" class="form-control" inputmode="decimal" placeholder="Örneğin: 45,50" value="<?= esc(old('price')) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fotoğraf</label>
                    <input type="file" name="resim" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="mb-3">
                    <label class="form-label">Açıklama</label>
                    <textarea name="description" class="form-control" rows="2"><?= esc(old('description')) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Kaydet</button>
                <a href="<?= site_url('urunler') ?>" class="btn btn-secondary">Vazgeç</a>
            </form>
        </div>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
