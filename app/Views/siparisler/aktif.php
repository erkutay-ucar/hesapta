<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<?php if (empty($masalar)): ?>
    <div class="card">
        <div class="card-body">Açık sipariş yok.</div>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        <?php foreach ($masalar as $masa): ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><?= esc($masa['name']) ?></span>
                        <?php if ($masa['hazirlaniyor'] > 0): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Mutfakta</span>
                        <?php else: ?>
                            <span class="badge bg-success"><i class="bi bi-bell-fill"></i> Hazır</span>
                        <?php endif ?>
                    </div>
                    <div class="card-body">
                        <div class="small text-muted mb-2">Açılış: <?= date('H:i', strtotime($masa['acilis'])) ?></div>

                        <?php foreach ($masa['kalemler'] as $kalem): ?>
                            <div class="d-flex justify-content-between small <?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                                <span><?= esc($kalem['quantity']) ?> x <?= esc($kalem['product_name']) ?></span>
                                <span class="text-muted"><?= esc($kalem['garson_adi']) ?></span>
                            </div>
                        <?php endforeach ?>

                        <div class="d-flex justify-content-between fw-bold mt-3">
                            <span>Toplam</span>
                            <span><?= para($masa['toplam']) ?></span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="<?= site_url('masa/' . $masa['id']) ?>" class="btn btn-outline-primary w-100">Masaya Git</a>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
