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

    <div class="row g-3">
        <?php foreach ($masalar as $masa): ?>
            <?php $dolu = in_array($masa['id'], $doluMasaIdleri); ?>

            <?php
            if (session('rol') === 'cashier') {
                $adres = $dolu ? site_url('masa/' . $masa['id'] . '/hesap') : '';
            } else {
                $adres = site_url('masa/' . $masa['id']);
            }
            ?>

            <div class="col-6 col-md-4 col-xl-3">
                <?php if ($adres): ?>
                    <a href="<?= $adres ?>" class="text-decoration-none">
                <?php endif ?>
                    <div class="masa-karti <?= $dolu ? 'masa-dolu' : 'masa-bos' ?>">
                        <i class="bi <?= $dolu ? 'bi-people-fill' : 'bi-check-circle' ?>"></i>
                        <div class="fs-5 mt-1"><?= esc($masa['name']) ?></div>
                        <div class="small"><?= $dolu ? 'Dolu' : 'Boş' ?></div>

                        <?php if (in_array($masa['id'], $mutfaktakiMasaIdleri)): ?>
                            <span class="badge bg-warning text-dark mt-2"><i class="bi bi-hourglass-split"></i> Mutfakta</span>
                        <?php elseif (in_array($masa['id'], $hazirMasaIdleri)): ?>
                            <span class="badge bg-light text-success mt-2"><i class="bi bi-bell-fill"></i> Hazır</span>
                        <?php endif ?>
                    </div>
                <?php if ($adres): ?>
                    </a>
                <?php endif ?>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
