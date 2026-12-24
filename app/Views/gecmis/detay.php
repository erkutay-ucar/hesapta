<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('gecmis-siparisler?tarih=' . date('Y-m-d', strtotime($odeme['created_at']))) ?>" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Geçmiş Siparişler</a>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><?= esc($odeme['table_name']) ?> &middot; Hesap</span>
                <?php if ($hesapAcik): ?>
                    <span class="badge bg-warning text-dark">Hesap açık</span>
                <?php endif ?>
            </div>
            <div class="card-body">
                <?php if (empty($kalemler)): ?>
                    <p class="mb-0">Bu ödemenin ürün detayı bulunamadı.</p>
                <?php else: ?>
                    <?php foreach ($kalemler as $kalem): ?>
                        <div class="d-flex justify-content-between align-items-center gap-2 adisyon-satiri">
                            <div class="<?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                                <?= esc($kalem['quantity']) ?> x <?= esc($kalem['product_name']) ?>
                                <div class="small text-muted">
                                    <?= para($kalem['unit_price']) ?> &middot; <?= esc($kalem['garson_adi']) ?>
                                    <?php if ($kalem['note']): ?>
                                        &middot; <?= esc($kalem['note']) ?>
                                    <?php endif ?>
                                </div>
                            </div>

                            <?php if ($kalem['is_cancelled'] == 1): ?>
                                <span class="badge bg-secondary">İptal</span>
                            <?php else: ?>
                                <span class="text-nowrap"><?= para($kalem['quantity'] * $kalem['unit_price']) ?></span>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>

                    <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                        <span>Hesap toplamı</span>
                        <span class="text-nowrap"><?= para($toplam) ?></span>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Hesabın Ödemeleri</div>
            <div class="card-body">
                <?php foreach ($hesabinOdemeleri as $hesapOdemesi): ?>
                    <div class="d-flex justify-content-between align-items-center adisyon-satiri <?= $hesapOdemesi['id'] == $odeme['id'] ? 'fw-bold' : '' ?>">
                        <div>
                            <?= date('d.m.Y H:i', strtotime($hesapOdemesi['created_at'])) ?>
                            <div class="small text-muted"><?= esc(odeme_yontemi_adi($hesapOdemesi['method'])) ?> &middot; <?= esc($hesapOdemesi['alan_kisi']) ?></div>
                        </div>
                        <span class="text-nowrap"><?= para($hesapOdemesi['amount']) ?></span>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
