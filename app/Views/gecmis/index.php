<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <a href="<?= site_url('gecmis-siparisler?tarih=' . $onceki) ?>" class="btn btn-outline-secondary"><i class="bi bi-chevron-left"></i></a>

    <form method="get" action="<?= site_url('gecmis-siparisler') ?>" class="d-flex gap-2">
        <input type="date" name="tarih" class="form-control" value="<?= esc($tarih) ?>" max="<?= date('Y-m-d') ?>" onchange="this.form.submit()">
    </form>

    <a href="<?= site_url('gecmis-siparisler?tarih=' . $sonraki) ?>" class="btn btn-outline-secondary <?= $tarih >= date('Y-m-d') ? 'disabled' : '' ?>"><i class="bi bi-chevron-right"></i></a>

    <?php if ($tarih !== date('Y-m-d')): ?>
        <a href="<?= site_url('gecmis-siparisler') ?>" class="btn btn-outline-primary">Bugün</a>
    <?php endif ?>
</div>

<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Günün Toplamı</div>
                <div class="fs-4 fw-bold text-nowrap"><?= para($toplamlar['toplam']) ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small"><i class="bi bi-cash-stack"></i> Nakit</div>
                <div class="fs-4 fw-bold text-nowrap"><?= para($toplamlar['cash']) ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small"><i class="bi bi-credit-card"></i> Kart</div>
                <div class="fs-4 fw-bold text-nowrap"><?= para($toplamlar['card']) ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Ödeme Sayısı</div>
                <div class="fs-4 fw-bold"><?= count($odemeler) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($odemeler)): ?>
            <p class="mb-0">Bu tarihte ödeme yok.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Saat</th>
                            <th>Masa</th>
                            <th>Alan</th>
                            <th>Yöntem</th>
                            <th class="text-end">Tutar</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($odemeler as $odeme): ?>
                            <tr>
                                <td><?= date('H:i', strtotime($odeme['created_at'])) ?></td>
                                <td><?= esc($odeme['table_name']) ?></td>
                                <td><?= esc($odeme['alan_kisi']) ?></td>
                                <td>
                                    <span class="badge <?= $odeme['method'] === 'cash' ? 'bg-success' : 'bg-dark' ?>"><?= esc(odeme_yontemi_adi($odeme['method'])) ?></span>
                                </td>
                                <td class="text-end text-nowrap fw-semibold"><?= para($odeme['amount']) ?></td>
                                <td class="text-end">
                                    <a href="<?= site_url('gecmis-siparisler/' . $odeme['id']) ?>" class="btn btn-sm btn-outline-primary">Detay</a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>

<?= $this->endSection() ?>
