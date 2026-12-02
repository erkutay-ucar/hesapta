<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('masa/' . $masa['id']) ?>" class="btn btn-secondary btn-sm mb-3">&larr; Masaya Dön</a>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header">Hesap</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ürün</th>
                            <th class="text-end">Adet</th>
                            <th class="text-end">Birim Fiyat</th>
                            <th class="text-end">Tutar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kalemler as $kalem): ?>
                            <tr class="<?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                                <td>
                                    <?= esc($kalem['product_name']) ?>
                                    <?php if ($kalem['is_cancelled'] == 1): ?>
                                        <span class="badge bg-secondary">İptal</span>
                                    <?php endif ?>
                                </td>
                                <td class="text-end"><?= esc($kalem['quantity']) ?></td>
                                <td class="text-end"><?= para($kalem['unit_price']) ?></td>
                                <td class="text-end"><?= para($kalem['quantity'] * $kalem['unit_price']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold fs-5">
                            <td colspan="3">Toplam</td>
                            <td class="text-end"><?= para($toplamTutar) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header">Ödeme</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme') ?>" onsubmit="return confirm('<?= esc(para($toplamTutar), 'js') ?> tutarındaki ödeme alındı mı? Masa kapatılacak.');">
                    <?= csrf_field() ?>

                    <p class="fs-3 fw-bold mb-3"><?= para($toplamTutar) ?></p>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="method" id="nakit" value="cash" required>
                        <label class="form-check-label" for="nakit">Nakit</label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="method" id="kart" value="card" required>
                        <label class="form-check-label" for="kart">Kart</label>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Ödemeyi Al</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
