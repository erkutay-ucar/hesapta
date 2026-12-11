<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<?php if (empty($masalar)): ?>
    <div class="card">
        <div class="card-body">Henüz masa eklenmemiş.</div>
    </div>
<?php else: ?>
    <p>
        <span class="badge bg-success">Boş</span>
        <span class="badge bg-danger">Dolu</span>
    </p>

    <div class="row">
        <?php foreach ($masalar as $masa): ?>
            <?php $dolu = in_array($masa['id'], $doluMasaIdleri); ?>

            <?php
            if (session('rol') === 'cashier') {
                $adres = $dolu ? site_url('masa/' . $masa['id'] . '/hesap') : '';
            } else {
                $adres = site_url('masa/' . $masa['id']);
            }
            ?>

            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <?php if ($adres): ?>
                    <a href="<?= $adres ?>" class="text-decoration-none">
                <?php endif ?>
                    <div class="card text-white text-center <?= $dolu ? 'bg-danger' : 'bg-success' ?>">
                        <div class="card-body">
                            <h5 class="card-title mb-1"><?= esc($masa['name']) ?></h5>
                            <div><?= $dolu ? 'Dolu' : 'Boş' ?></div>
                        </div>
                    </div>
                <?php if ($adres): ?>
                    </a>
                <?php endif ?>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
