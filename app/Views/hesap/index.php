<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('masalar') ?>" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Masalar</a>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card mb-4">
            <div class="card-header">Hesap</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme/urun') ?>" id="urunFormu" onsubmit="return confirm('Seçilen ürünlerin ödemesi alındı mı?');">
                    <?= csrf_field() ?>

                    <?php foreach ($kalemler as $kalem): ?>
                        <?php $odenmemis = $kalem['quantity'] - $kalem['paid_quantity']; ?>
                        <div class="adisyon-satiri d-flex flex-wrap justify-content-between align-items-center gap-2 <?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                            <div>
                                <div class="fw-semibold">
                                    <?= esc($kalem['product_name']) ?>
                                    <?php if ($kalem['is_cancelled'] == 1): ?>
                                        <span class="badge bg-secondary">İptal</span>
                                    <?php elseif ($kalem['paid_quantity'] > 0): ?>
                                        <span class="badge bg-success"><?= esc($kalem['paid_quantity']) ?> ödendi</span>
                                    <?php endif ?>
                                </div>
                                <div class="small text-muted">
                                    <?= esc($kalem['quantity']) ?> x <?= para($kalem['unit_price']) ?> = <?= para($kalem['quantity'] * $kalem['unit_price']) ?>
                                </div>
                            </div>

                            <?php if ($kalem['is_cancelled'] == 0 && $odenmemis > 0): ?>
                                <div class="input-group" style="width: auto;">
                                    <button type="button" class="btn btn-outline-secondary azalt">&minus;</button>
                                    <input type="number" name="odenecek[<?= $kalem['id'] ?>]" class="form-control text-center odenecek" style="max-width: 64px;" min="0" max="<?= $odenmemis ?>" value="0" data-fiyat="<?= esc($kalem['unit_price']) ?>">
                                    <button type="button" class="btn btn-outline-secondary arttir">+</button>
                                    <button type="button" class="btn btn-outline-primary hepsi">Tümü</button>
                                </div>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>

                    <table class="table table-sm mt-3 mb-3">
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
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>Seçilen tutar: <strong class="fs-5" id="secilenTutar">0,00 ₺</strong></div>
                            <div>
                                <button type="button" class="btn btn-outline-primary" id="tumunuSec">Tümünü Seç</button>
                                <button type="button" class="btn btn-outline-secondary" id="temizle">Temizle</button>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="method" id="urunNakit" value="cash" required>
                                <label class="btn btn-outline-success btn-lg w-100" for="urunNakit"><i class="bi bi-cash-stack"></i> Nakit</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="method" id="urunKart" value="card" required>
                                <label class="btn btn-outline-primary btn-lg w-100" for="urunKart"><i class="bi bi-credit-card"></i> Kart</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check2-circle"></i> Seçilenleri Öde</button>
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
