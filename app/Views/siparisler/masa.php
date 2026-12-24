<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<?php $kategoriler = array_unique(array_column($urunler, 'category_name')); ?>

<a href="<?= site_url('masalar') ?>" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Masalar</a>

<div class="row g-3">
    <div class="col-lg-7 col-xl-8">
        <?php if (empty($urunler)): ?>
            <div class="card">
                <div class="card-body">Satışta ürün yok.</div>
            </div>
        <?php else: ?>
            <div class="kategori-sekmeleri mb-2">
                <button type="button" class="btn btn-primary kategori-sekmesi" data-kategori="">Tümü</button>
                <?php foreach ($kategoriler as $kategori): ?>
                    <button type="button" class="btn btn-outline-secondary kategori-sekmesi" data-kategori="<?= esc($kategori) ?>"><?= esc($kategori) ?></button>
                <?php endforeach ?>
            </div>

            <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-2 row-cols-xl-4 g-2">
                <?php foreach ($urunler as $urun): ?>
                    <div class="col urun-sutunu" data-kategori="<?= esc($urun['category_name']) ?>">
                        <button type="button" class="urun-karti" data-id="<?= $urun['id'] ?>" data-ad="<?= esc($urun['name']) ?>" data-fiyat="<?= esc($urun['price']) ?>">
                            <?= urun_resmi($urun, 'resim') ?>
                            <span class="rozet d-none"></span>
                            <div class="bilgi">
                                <div class="ad"><?= esc($urun['name']) ?></div>
                                <div class="fiyat"><?= para($urun['price']) ?></div>
                            </div>
                        </button>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>

    <div class="col-lg-5 col-xl-4">
        <div class="card adisyon">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt"></i> Adisyon</span>
                <span class="badge bg-dark"><?= esc($masa['name']) ?></span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/siparis') ?>" id="siparisFormu">
                    <?= csrf_field() ?>

                    <h6 class="text-muted">Yeni Sipariş</h6>
                    <div id="sepet"></div>
                    <p class="text-muted small mb-0" id="bosSepet">Ürün seçilmedi.</p>

                    <div class="d-flex justify-content-between fw-bold mt-3">
                        <span>Yeni sipariş</span>
                        <span id="sepetTutari">0,00 ₺</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-2 gonder-butonu" disabled>
                        <i class="bi bi-send"></i> Siparişi Gönder
                    </button>
                </form>

                <?php if (! empty($siparisler)): ?>
                    <h6 class="text-muted mt-4">Masadaki Siparişler</h6>

                    <?php foreach ($siparisler as $siparis): ?>
                        <div class="d-flex justify-content-between align-items-center small text-muted mt-3">
                            <span>Sipariş #<?= esc($siparis['id']) ?> &middot; <?= date('H:i', strtotime($siparis['created_at'])) ?></span>
                            <?php if ($siparis['status'] === 'preparing'): ?>
                                <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Hazırlanıyor</span>
                            <?php else: ?>
                                <span class="badge bg-success"><i class="bi bi-bell-fill"></i> Hazır</span>
                            <?php endif ?>
                        </div>

                        <?php foreach ($siparis['kalemler'] as $kalem): ?>
                            <div class="d-flex justify-content-between align-items-center gap-2 adisyon-satiri">
                                <div class="<?= $kalem['is_cancelled'] == 1 ? 'text-decoration-line-through text-muted' : '' ?>">
                                    <?= esc($kalem['quantity']) ?> x <?= esc($kalem['product_name']) ?>
                                    <?php if ($kalem['note']): ?>
                                        <div class="small text-muted"><?= esc($kalem['note']) ?></div>
                                    <?php endif ?>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($kalem['is_cancelled'] == 1): ?>
                                        <span class="badge bg-secondary">İptal</span>
                                    <?php else: ?>
                                        <span class="text-nowrap"><?= para($kalem['quantity'] * $kalem['unit_price']) ?></span>

                                        <?php if ($kalem['paid_quantity'] == 0): ?>
                                            <form method="post" action="<?= site_url('masa/' . $masa['id'] . '/iptal/' . $kalem['id']) ?>" onsubmit="return confirm('<?= esc($kalem['quantity'] . ' x ' . $kalem['product_name'], 'js') ?> iptal edilsin mi?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="İptal et"><i class="bi bi-x-lg"></i></button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-success">Ödendi</span>
                                        <?php endif ?>
                                    <?php endif ?>
                                </div>
                            </div>
                        <?php endforeach ?>
                    <?php endforeach ?>

                    <div class="toplam-kutusu mt-3">
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Masa toplamı</span>
                            <span><?= para($toplamTutar) ?></span>
                        </div>

                        <?php if ($odenenTutar > 0): ?>
                            <div class="d-flex justify-content-between small">
                                <span>Ödenen</span>
                                <span><?= para($odenenTutar) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Kalan</span>
                                <span><?= para($toplamTutar - $odenenTutar) ?></span>
                            </div>
                        <?php endif ?>
                    </div>

                    <?php if (session('rol') === 'manager'): ?>
                        <a href="<?= site_url('masa/' . $masa['id'] . '/hesap') ?>" class="btn btn-success btn-lg w-100 mt-3">
                            <i class="bi bi-cash-coin"></i> Hesap / Ödeme Al
                        </a>
                    <?php endif ?>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<div class="alt-bar-boslugu d-lg-none"></div>
<div class="alt-bar d-lg-none d-flex justify-content-between align-items-center">
    <div>
        <div class="small text-muted"><span id="altAdet">0</span> ürün</div>
        <strong id="altTutar">0,00 ₺</strong>
    </div>
    <button type="submit" form="siparisFormu" class="btn btn-primary btn-lg gonder-butonu" disabled>
        <i class="bi bi-send"></i> Gönder
    </button>
</div>

<script>
    const sepet = {};
    const sira = [];

    function tlYaz(tutar) {
        return tutar.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ₺';
    }

    function guvenliYaz(metin) {
        const kutu = document.createElement('div');
        kutu.textContent = metin;
        return kutu.innerHTML;
    }

    function sepetiGoster() {
        let html = '';
        let toplam = 0;
        let adetToplami = 0;

        sira.forEach(function (id) {
            const urun = sepet[id];
            const tutar = urun.adet * urun.fiyat;
            toplam += tutar;
            adetToplami += urun.adet;

            html += '<div class="adisyon-satiri">'
                + '<div class="d-flex justify-content-between align-items-center">'
                + '<div class="fw-semibold">' + guvenliYaz(urun.ad) + '</div>'
                + '<div>' + tlYaz(tutar) + '</div>'
                + '</div>'
                + '<div class="d-flex align-items-center gap-2 mt-2">'
                + '<button type="button" class="btn btn-outline-secondary adet-butonu" data-azalt="' + id + '">&minus;</button>'
                + '<span class="fw-bold" style="min-width: 24px; text-align: center;">' + urun.adet + '</span>'
                + '<button type="button" class="btn btn-outline-secondary adet-butonu" data-arttir="' + id + '">+</button>'
                + '<input type="text" class="form-control form-control-sm urun-notu" data-not="' + id + '" name="not[' + id + ']" maxlength="255" placeholder="Not" value="' + guvenliYaz(urun.not) + '">'
                + '<input type="hidden" name="adet[' + id + ']" value="' + urun.adet + '">'
                + '</div>'
                + '</div>';
        });

        document.getElementById('sepet').innerHTML = html;
        document.getElementById('bosSepet').classList.toggle('d-none', sira.length > 0);
        document.getElementById('sepetTutari').textContent = tlYaz(toplam);
        document.getElementById('altTutar').textContent = tlYaz(toplam);
        document.getElementById('altAdet').textContent = adetToplami;

        document.querySelectorAll('.gonder-butonu').forEach(function (buton) {
            buton.disabled = sira.length === 0;
        });

        document.querySelectorAll('.urun-karti').forEach(function (kart) {
            const rozet = kart.querySelector('.rozet');
            const urun = sepet[kart.dataset.id];

            if (urun) {
                rozet.textContent = urun.adet;
                rozet.classList.remove('d-none');
            } else {
                rozet.classList.add('d-none');
            }
        });
    }

    function adetDegistir(id, fark) {
        sepet[id].adet += fark;

        if (sepet[id].adet > 99) {
            sepet[id].adet = 99;
        }

        if (sepet[id].adet <= 0) {
            delete sepet[id];
            sira.splice(sira.indexOf(id), 1);
        }

        sepetiGoster();
    }

    document.querySelectorAll('.urun-karti').forEach(function (kart) {
        kart.addEventListener('click', function () {
            const id = kart.dataset.id;

            if (sepet[id]) {
                adetDegistir(id, 1);
                return;
            }

            sepet[id] = { ad: kart.dataset.ad, fiyat: parseFloat(kart.dataset.fiyat), adet: 1, not: '' };
            sira.push(id);
            sepetiGoster();
        });
    });

    document.getElementById('sepet').addEventListener('click', function (olay) {
        const buton = olay.target.closest('button');

        if (! buton) {
            return;
        }

        if (buton.dataset.azalt) {
            adetDegistir(buton.dataset.azalt, -1);
        }

        if (buton.dataset.arttir) {
            adetDegistir(buton.dataset.arttir, 1);
        }
    });

    document.getElementById('sepet').addEventListener('input', function (olay) {
        if (olay.target.dataset.not) {
            sepet[olay.target.dataset.not].not = olay.target.value;
        }
    });

    document.querySelectorAll('.kategori-sekmesi').forEach(function (sekme) {
        sekme.addEventListener('click', function () {
            document.querySelectorAll('.kategori-sekmesi').forEach(function (digeri) {
                digeri.classList.remove('btn-primary');
                digeri.classList.add('btn-outline-secondary');
            });

            sekme.classList.add('btn-primary');
            sekme.classList.remove('btn-outline-secondary');

            document.querySelectorAll('.urun-sutunu').forEach(function (sutun) {
                const goster = sekme.dataset.kategori === '' || sutun.dataset.kategori === sekme.dataset.kategori;
                sutun.classList.toggle('d-none', ! goster);
            });
        });
    });
</script>

<?= $this->endSection() ?>
