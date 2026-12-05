<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('masa/' . $masa['id']) ?>" class="btn btn-secondary btn-sm mb-3">&larr; Masaya Dön</a>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card mb-4">
            <div class="card-header">Hesap</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme/urun') ?>" id="urunFormu" onsubmit="return confirm('Seçilen ürünlerin ödemesi alındı mı?');">
                    <?= csrf_field() ?>

                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Ürün</th>
                                <th class="text-end">Adet</th>
                                <th class="text-end">Birim Fiyat</th>
                                <th class="text-end">Tutar</th>
                                <th class="text-center" style="width: 190px;">Öde</th>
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
                                    <td>
                                        <?php if ($kalem['is_cancelled'] == 0 && $odenmemis > 0): ?>
                                            <div class="input-group">
                                                <button type="button" class="btn btn-outline-secondary azalt">&minus;</button>
                                                <input type="number" name="odenecek[<?= $kalem['id'] ?>]" class="form-control text-center odenecek" min="0" max="<?= $odenmemis ?>" value="0" data-fiyat="<?= esc($kalem['unit_price']) ?>">
                                                <button type="button" class="btn btn-outline-secondary arttir">+</button>
                                                <button type="button" class="btn btn-outline-primary hepsi">Tümü</button>
                                            </div>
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
                        <strong>Ödeme al</strong>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>Seçilen tutar: <strong id="secilenTutar">0,00 ₺</strong></div>
                            <div>
                                <button type="button" class="btn btn-outline-primary" id="tumunuSec">Tümünü Seç</button>
                                <button type="button" class="btn btn-outline-secondary" id="temizle">Temizle</button>
                            </div>
                        </div>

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
    </div>

    <div class="col-lg-5 mb-4">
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
</div>

<script>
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

    function adetiAyarla(kutu, adet) {
        const enFazla = parseInt(kutu.max);

        if (adet < 0) {
            adet = 0;
        }

        if (adet > enFazla) {
            adet = enFazla;
        }

        kutu.value = adet;
        secilenTutariHesapla();
    }

    document.querySelectorAll('.odenecek').forEach(function (kutu) {
        const grup = kutu.parentElement;

        grup.querySelector('.azalt').addEventListener('click', function () {
            adetiAyarla(kutu, (parseInt(kutu.value) || 0) - 1);
        });

        grup.querySelector('.arttir').addEventListener('click', function () {
            adetiAyarla(kutu, (parseInt(kutu.value) || 0) + 1);
        });

        grup.querySelector('.hepsi').addEventListener('click', function () {
            adetiAyarla(kutu, parseInt(kutu.max));
        });

        kutu.addEventListener('input', secilenTutariHesapla);
    });

    document.getElementById('tumunuSec').addEventListener('click', function () {
        document.querySelectorAll('.odenecek').forEach(function (kutu) {
            adetiAyarla(kutu, parseInt(kutu.max));
        });
    });

    document.getElementById('temizle').addEventListener('click', function () {
        document.querySelectorAll('.odenecek').forEach(function (kutu) {
            adetiAyarla(kutu, 0);
        });
    });
</script>

<?= $this->endSection() ?>
