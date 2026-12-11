<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<?php
$gruplar = [];

foreach ($kalemler as $kalem) {
    $odenmemis = $kalem['quantity'] - $kalem['paid_quantity'];

    if ($kalem['is_cancelled'] == 1 || $odenmemis <= 0) {
        continue;
    }

    $anahtar = $kalem['product_id'] . '-' . $kalem['unit_price'];

    if (! isset($gruplar[$anahtar])) {
        $gruplar[$anahtar] = [
            'name'     => $kalem['product_name'],
            'image'    => $kalem['image'],
            'fiyat'    => $kalem['unit_price'],
            'kalan'    => 0,
            'kalemler' => [],
        ];
    }

    $gruplar[$anahtar]['kalan'] += $odenmemis;
    $gruplar[$anahtar]['kalemler'][] = [$kalem['id'], $odenmemis];
}
?>

<a href="<?= site_url('masalar') ?>" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Masalar</a>

<form method="post" action="<?= site_url('masa/' . $masa['id'] . '/odeme/urun') ?>" id="odemeFormu" onsubmit="return confirm('Seçilen ürünlerin ödemesi alındı mı?');">
    <?= csrf_field() ?>
    <div id="gizliAlanlar"></div>

    <div class="row g-3">
        <div class="col-lg-7 col-xl-8">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h5 class="mb-0">Ödenecek Ürünler</h5>
                <div>
                    <button type="button" class="btn btn-outline-primary" id="tumunuSec">Tümünü Seç</button>
                    <button type="button" class="btn btn-outline-secondary" id="temizle">Temizle</button>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-2 row-cols-xl-4 g-2">
                <?php foreach ($gruplar as $anahtar => $grup): ?>
                    <div class="col">
                        <button type="button" class="urun-karti" data-anahtar="<?= esc($anahtar) ?>" data-ad="<?= esc($grup['name']) ?>" data-fiyat="<?= esc($grup['fiyat']) ?>" data-kalan="<?= $grup['kalan'] ?>" data-kalemler="<?= esc(json_encode($grup['kalemler'])) ?>">
                            <?= urun_resmi($grup, 'resim') ?>
                            <span class="rozet d-none"></span>
                            <div class="bilgi">
                                <div class="ad"><?= esc($grup['name']) ?></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fiyat"><?= para($grup['fiyat']) ?></span>
                                    <span class="small text-muted"><?= $grup['kalan'] ?> adet</span>
                                </div>
                            </div>
                        </button>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

        <div class="col-lg-5 col-xl-4">
            <div class="card adisyon" id="odemePaneli">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cash-coin"></i> Ödeme</span>
                    <span class="badge bg-dark"><?= esc($masa['name']) ?></span>
                </div>
                <div class="card-body">
                    <div id="secimListesi"></div>
                    <p class="text-muted small mb-0" id="bosSecim">Ürün seçilmedi.</p>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="fw-bold">Seçilen tutar</span>
                        <span class="fs-4 fw-bold text-nowrap" id="secilenTutar">0,00 ₺</span>
                    </div>

                    <div class="row g-2 my-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="method" id="nakit" value="cash" checked>
                            <label class="btn btn-outline-success btn-lg w-100" for="nakit"><i class="bi bi-cash-stack"></i> Nakit</label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="method" id="kart" value="card">
                            <label class="btn btn-outline-primary btn-lg w-100" for="kart"><i class="bi bi-credit-card"></i> Kart</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 ode-butonu" disabled><i class="bi bi-check2-circle"></i> Ödemeyi Al</button>

                    <div class="toplam-kutusu mt-3">
                        <div class="d-flex justify-content-between">
                            <span>Toplam</span>
                            <span class="text-nowrap"><?= para($toplamTutar) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Ödenen</span>
                            <span class="text-nowrap"><?= para($odenenTutar) ?></span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Kalan</span>
                            <span class="text-nowrap"><?= para($kalanTutar) ?></span>
                        </div>
                    </div>

                    <?php if (! empty($odemeler)): ?>
                        <h6 class="text-muted mt-4">Alınan Ödemeler</h6>

                        <?php foreach ($odemeler as $odeme): ?>
                            <div class="d-flex justify-content-between adisyon-satiri">
                                <span><?= date('H:i', strtotime($odeme['created_at'])) ?> &middot; <?= esc(odeme_yontemi_adi($odeme['method'])) ?></span>
                                <span class="text-nowrap"><?= para($odeme['amount']) ?></span>
                            </div>
                        <?php endforeach ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="alt-bar-boslugu d-lg-none"></div>
<div class="alt-bar d-lg-none d-flex justify-content-between align-items-center">
    <div>
        <div class="small text-muted">Seçilen</div>
        <strong id="altTutar">0,00 ₺</strong>
    </div>
    <a href="#odemePaneli" class="btn btn-primary btn-lg"><i class="bi bi-arrow-down"></i> Ödemeye Geç</a>
</div>

<script>
    const secim = {};
    const sira = [];

    function tlYaz(tutar) {
        return tutar.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ₺';
    }

    function guvenliYaz(metin) {
        const kutu = document.createElement('div');
        kutu.textContent = metin;
        return kutu.innerHTML;
    }

    function kartiBul(anahtar) {
        return document.querySelector('.urun-karti[data-anahtar="' + anahtar + '"]');
    }

    function secimiGoster() {
        let html = '';
        let gizliAlanlar = '';
        let toplam = 0;

        sira.forEach(function (anahtar) {
            const kart = kartiBul(anahtar);
            const adet = secim[anahtar];
            const tutar = adet * parseFloat(kart.dataset.fiyat);
            toplam += tutar;

            html += '<div class="adisyon-satiri d-flex justify-content-between align-items-center gap-2">'
                + '<div>'
                + '<div class="fw-semibold">' + guvenliYaz(kart.dataset.ad) + '</div>'
                + '<div class="small text-muted">' + tlYaz(tutar) + '</div>'
                + '</div>'
                + '<div class="d-flex align-items-center gap-2">'
                + '<button type="button" class="btn btn-outline-secondary adet-butonu" data-azalt="' + anahtar + '">&minus;</button>'
                + '<span class="fw-bold" style="min-width: 24px; text-align: center;">' + adet + '</span>'
                + '<button type="button" class="btn btn-outline-secondary adet-butonu" data-arttir="' + anahtar + '">+</button>'
                + '</div>'
                + '</div>';

            let dagitilacak = adet;

            JSON.parse(kart.dataset.kalemler).forEach(function (kalem) {
                const buKalemden = Math.min(kalem[1], dagitilacak);
                dagitilacak -= buKalemden;

                if (buKalemden > 0) {
                    gizliAlanlar += '<input type="hidden" name="odenecek[' + kalem[0] + ']" value="' + buKalemden + '">';
                }
            });
        });

        document.getElementById('secimListesi').innerHTML = html;
        document.getElementById('gizliAlanlar').innerHTML = gizliAlanlar;
        document.getElementById('bosSecim').classList.toggle('d-none', sira.length > 0);
        document.getElementById('secilenTutar').textContent = tlYaz(toplam);
        document.getElementById('altTutar').textContent = tlYaz(toplam);
        document.querySelector('.ode-butonu').disabled = sira.length === 0;

        document.querySelectorAll('.urun-karti').forEach(function (kart) {
            const rozet = kart.querySelector('.rozet');
            const adet = secim[kart.dataset.anahtar];

            if (adet) {
                rozet.textContent = adet;
                rozet.classList.remove('d-none');
            } else {
                rozet.classList.add('d-none');
            }
        });
    }

    function adetiAyarla(anahtar, adet) {
        const enFazla = parseInt(kartiBul(anahtar).dataset.kalan);

        if (adet > enFazla) {
            adet = enFazla;
        }

        if (adet <= 0) {
            delete secim[anahtar];

            if (sira.indexOf(anahtar) !== -1) {
                sira.splice(sira.indexOf(anahtar), 1);
            }
        } else {
            if (! secim[anahtar]) {
                sira.push(anahtar);
            }

            secim[anahtar] = adet;
        }

        secimiGoster();
    }

    document.querySelectorAll('.urun-karti').forEach(function (kart) {
        kart.addEventListener('click', function () {
            adetiAyarla(kart.dataset.anahtar, (secim[kart.dataset.anahtar] || 0) + 1);
        });
    });

    document.getElementById('secimListesi').addEventListener('click', function (olay) {
        const buton = olay.target.closest('button');

        if (! buton) {
            return;
        }

        if (buton.dataset.azalt) {
            adetiAyarla(buton.dataset.azalt, secim[buton.dataset.azalt] - 1);
        }

        if (buton.dataset.arttir) {
            adetiAyarla(buton.dataset.arttir, secim[buton.dataset.arttir] + 1);
        }
    });

    document.getElementById('tumunuSec').addEventListener('click', function () {
        document.querySelectorAll('.urun-karti').forEach(function (kart) {
            adetiAyarla(kart.dataset.anahtar, parseInt(kart.dataset.kalan));
        });
    });

    document.getElementById('temizle').addEventListener('click', function () {
        sira.slice().forEach(function (anahtar) {
            adetiAyarla(anahtar, 0);
        });
    });
</script>

<?= $this->endSection() ?>
