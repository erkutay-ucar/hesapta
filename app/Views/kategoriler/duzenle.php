<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">Kategori Adı</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('kategoriler/duzenle/' . $kategori['id']) ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" value="<?= esc(old('name', $kategori['name'])) ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Kaydet</button>
                    <a href="<?= site_url('kategoriler') ?>" class="btn btn-secondary">Geri</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">Durum</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('kategoriler/durum/' . $kategori['id']) ?>">
                    <?= csrf_field() ?>

                    <?php if ($kategori['is_active'] == 1): ?>
                        <p>Kategori şu an <strong>aktif</strong>. Pasif yapılırsa bu kategorideki ürünler sipariş ekranında görünmez.</p>
                        <button type="submit" class="btn btn-outline-secondary">Pasif Yap</button>
                    <?php else: ?>
                        <p>Kategori şu an <strong>pasif</strong>.</p>
                        <button type="submit" class="btn btn-outline-success">Aktif Yap</button>
                    <?php endif ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
