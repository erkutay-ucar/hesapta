<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('masa/' . $masa['id']) ?>" class="btn btn-secondary btn-sm mb-3">&larr; Masaya Dön</a>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card mb-4">
            <div class="card-header">Hesap</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme/urun') ?>" id="urunFormu">
                    <?= csrf_field() ?>

                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Ürün</th>
                                <th class="text-end">Adet</th>
                                <th class="text-end">Birim Fiyat</th>
                                <th class="text-end">Tutar</th>
                                <th class="text-end" style="width: 110px;">Öde</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kalemler as $kalem): ?>
                                <?php $odenmemis = $kalem['quantity'] - $kalem['paid_quantity']; ?>
                                <tr class="<?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                                    <td>
                                        <?= esc($kalem['product_name']) ?>
                                        <?php if ($kalem['is_cancelled'] == 1): ?>
                                            <span class="badge bg-secondary">İptal</span>
                                        <?php elseif ($kalem['paid_quantity'] > 0): ?>
                                            <span class="badge bg-success"><?= esc($kalem['paid_quantity']) ?> ödendi</span>
                                        <?php endif ?>
                                    </td>
                                    <td class="text-end"><?= esc($kalem['quantity']) ?></td>
                                    <td class="text-end"><?= para($kalem['unit_price']) ?></td>
                                    <td class="text-end"><?= para($kalem['quantity'] * $kalem['unit_price']) ?></td>
                                    <td class="text-end">
                                        <?php if ($kalem['is_cancelled'] == 0 && $odenmemis > 0): ?>
                                            <input type="number" name="odenecek[<?= $kalem['id'] ?>]" class="form-control form-control-sm odenecek" min="0" max="<?= $odenmemis ?>" value="0" data-fiyat="<?= esc($kalem['unit_price']) ?>">
                                        <?php endif ?>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>

                    <table class="table table-sm mb-3">
                        <tr>
                            <td>Toplam</td>
                            <td class="text-end"><?= para($toplamTutar) ?></td>
                        </tr>
                        <tr>
                            <td>Ödenen</td>
                            <td class="text-end"><?= para($odenenTutar) ?></td>
                        </tr>
                        <tr class="fw-bold fs-5">
                            <td>Kalan</td>
                            <td class="text-end"><?= para($kalanTutar) ?></td>
                        </tr>
                    </table>

                    <div class="border rounded p-3">
                        <strong>Seçilen ürünleri öde</strong>
                        <div class="text-muted small mb-2">Yukarıdaki "Öde" kutularına kaç tanesinin ödeneceğini yazın.</div>

                        <div class="mb-2">Seçilen tutar: <strong id="secilenTutar">0,00 ₺</strong></div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="method" id="urunNakit" value="cash" required>
                            <label class="form-check-label" for="urunNakit">Nakit</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="method" id="urunKart" value="card" required>
                            <label class="form-check-label" for="urunKart">Kart</label>
                        </div>

                        <button type="submit" class="btn btn-primary mt-2 w-100">Seçilenleri Öde</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (! empty($odemeler)): ?>
            <div class="card">
                <div class="card-header">Bu Hesaptan Alınan Ödemeler</div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <?php foreach ($odemeler as $odeme): ?>
                            <tr>
                                <td><?= date('H:i', strtotime($odeme['created_at'])) ?></td>
                                <td><?= esc(odeme_yontemi_adi($odeme['method'])) ?></td>
                                <td class="text-end"><?= para($odeme['amount']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </table>
                </div>
            </div>
        <?php endif ?>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card mb-4">
            <div class="card-header">Kalanın Tamamını Öde</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme') ?>" onsubmit="return confirm('<?= esc(para($kalanTutar), 'js') ?> tutarındaki ödeme alındı mı? Masa kapatılacak.');">
                    <?= csrf_field() ?>

                    <p class="fs-3 fw-bold mb-3"><?= para($kalanTutar) ?></p>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="method" id="tamNakit" value="cash" required>
                        <label class="form-check-label" for="tamNakit">Nakit</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="method" id="tamKart" value="card" required>
                        <label class="form-check-label" for="tamKart">Kart</label>
                    </div>

                    <button type="submit" class="btn btn-success mt-2 w-100">Ödemeyi Al</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Eşit Böl</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme/bol') ?>">
                    <?= csrf_field() ?>

                    <label class="form-label">Kalan tutar kaç kişiye bölünecek?</label>
                    <input type="number" name="kisi" id="kisi" class="form-control mb-2" min="1" max="20" value="2" required>

                    <div class="mb-2">Bir kişinin payı: <strong id="kisiPayi"></strong></div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="method" id="bolNakit" value="cash" required>
                        <label class="form-check-label" for="bolNakit">Nakit</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="method" id="bolKart" value="card" required>
                        <label class="form-check-label" for="bolKart">Kart</label>
                    </div>

                    <button type="submit" class="btn btn-primary mt-2 w-100">Bir Kişinin Payını Al</button>
                    <div class="text-muted small mt-2">Her kişi ödedikten sonra kalan kişi sayısını yazıp tekrar alın. Son kişi için 1 yazın.</div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const kalanTutar = <?= json_encode($kalanTutar) ?>;

    function tlYaz(tutar) {
        return tutar.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ₺';
    }

    function secilenTutariHesapla() {
        let toplam = 0;

        document.querySelectorAll('.odenecek').forEach(function (kutu) {
            const adet = parseInt(kutu.value) || 0;
            toplam += adet * parseFloat(kutu.dataset.fiyat);
        });

        document.getElementById('secilenTutar').textContent = tlYaz(toplam);
    }

    function kisiPayiniHesapla() {
        const kisi = parseInt(document.getElementById('kisi').value) || 1;
        document.getElementById('kisiPayi').textContent = tlYaz(Math.round(kalanTutar / kisi * 100) / 100);
    }

    document.querySelectorAll('.odenecek').forEach(function (kutu) {
        kutu.addEventListener('input', secilenTutariHesapla);
    });

    document.getElementById('kisi').addEventListener('input', kisiPayiniHesapla);
    kisiPayiniHesapla();
</script>

<?= $this->endSection() ?>
