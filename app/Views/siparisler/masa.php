<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('masalar') ?>" class="btn btn-secondary btn-sm mb-3">&larr; Masalar</a>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header">Masadaki Siparişler</div>
            <div class="card-body">
                <?php if (empty($siparisler)): ?>
                    <p class="mb-0">Bu masa boş.</p>
                <?php else: ?>
                    <?php foreach ($siparisler as $siparis): ?>
                        <div class="small text-muted mb-1">
                            Sipariş #<?= esc($siparis['id']) ?> &middot; <?= date('H:i', strtotime($siparis['created_at'])) ?>
                        </div>
                        <table class="table table-sm mb-3">
                            <?php foreach ($siparis['kalemler'] as $kalem): ?>
                                <tr class="<?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                                    <td><?= esc($kalem['quantity']) ?> x <?= esc($kalem['product_name']) ?>
                                        <?php if ($kalem['note']): ?>
                                            <div class="small text-muted"><?= esc($kalem['note']) ?></div>
                                        <?php endif ?>
                                    </td>
                                    <td class="text-end"><?= para($kalem['quantity'] * $kalem['unit_price']) ?></td>
                                </tr>
                            <?php endforeach ?>
                        </table>
                    <?php endforeach ?>

                    <div class="d-flex justify-content-between fw-bold border-top pt-2">
                        <span>Toplam</span>
                        <span><?= para($toplamTutar) ?></span>
                    </div>

                    <?php if ($odenenTutar > 0): ?>
                        <div class="d-flex justify-content-between">
                            <span>Ödenen</span>
                            <span><?= para($odenenTutar) ?></span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold text-danger">
                            <span>Kalan</span>
                            <span><?= para($toplamTutar - $odenenTutar) ?></span>
                        </div>
                    <?php endif ?>

                    <?php if (session('rol') === 'manager'): ?>
                        <a href="<?= site_url('masa/' . $masa['id'] . '/hesap') ?>" class="btn btn-success w-100 mt-3">Hesap / Ödeme Al</a>
                    <?php endif ?>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header">Yeni Sipariş</div>
            <div class="card-body">
                <?php if (empty($urunler)): ?>
                    <p class="mb-0">Satışta ürün yok.</p>
                <?php else: ?>
                    <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/siparis') ?>">
                        <?= csrf_field() ?>

                        <table class="table table-sm align-middle">
                            <?php $sonKategori = null; ?>
                            <?php foreach ($urunler as $urun): ?>
                                <?php if ($urun['category_name'] !== $sonKategori): ?>
                                    <tr class="table-light">
                                        <th colspan="3"><?= esc($urun['category_name']) ?></th>
                                    </tr>
                                    <?php $sonKategori = $urun['category_name']; ?>
                                <?php endif ?>
                                <tr>
                                    <td>
                                        <?= esc($urun['name']) ?>
                                        <div class="small text-muted"><?= para($urun['price']) ?></div>
                                    </td>
                                    <td style="width: 90px;">
                                        <input type="number" name="adet[<?= $urun['id'] ?>]" class="form-control form-control-sm adet" min="0" max="99" value="0" data-fiyat="<?= esc($urun['price']) ?>">
                                    </td>
                                    <td>
                                        <input type="text" name="not[<?= $urun['id'] ?>]" class="form-control form-control-sm" maxlength="255" placeholder="Not">
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </table>

                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Sipariş tutarı: <span id="siparisTutari">0,00 ₺</span></strong>
                            <button type="submit" class="btn btn-primary">Siparişi Gönder</button>
                        </div>
                    </form>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<script>
    function tutariHesapla() {
        let toplam = 0;

        document.querySelectorAll('.adet').forEach(function (kutu) {
            const adet = parseInt(kutu.value) || 0;
            toplam += adet * parseFloat(kutu.dataset.fiyat);
        });

        document.getElementById('siparisTutari').textContent = toplam.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ₺';
    }

    document.querySelectorAll('.adet').forEach(function (kutu) {
        kutu.addEventListener('input', tutariHesapla);
    });
</script>

<?= $this->endSection() ?>
