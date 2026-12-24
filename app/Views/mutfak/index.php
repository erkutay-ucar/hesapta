<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mutfak - Hesapta</title>
    <link rel="icon" href="<?= base_url('favicon.ico?v=3') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/hesapta.css') ?>" rel="stylesheet">
</head>
<body>
<div class="ust-bar d-flex justify-content-between align-items-center px-3 px-lg-4 py-2">
    <h5 class="mb-0">
        <img src="<?= base_url('img/amblem-beyaz.png') ?>" alt="" style="height: 32px;" class="me-2">
        Mutfak
        <span class="badge bg-warning text-dark ms-2" id="siparisSayisi">0</span>
    </h5>
    <div class="d-flex align-items-center gap-3">
        <span class="fs-5" id="saat"></span>
        <a href="<?= site_url('cikis') ?>" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Çıkış</a>
    </div>
</div>

<div class="container-fluid p-3 p-lg-4">
    <?php if (session()->getFlashdata('basari')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('basari')) ?></div>
    <?php endif ?>

    <?php if (session()->getFlashdata('hata')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('hata')) ?></div>
    <?php endif ?>

    <div class="alert alert-warning d-none" id="baglantiHatasi">Siparişler alınamadı, tekrar deneniyor...</div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 row-cols-xxl-4 g-3" id="siparisler"></div>

    <div class="text-center text-muted py-5 d-none" id="bosMutfak">
        <i class="bi bi-check2-circle" style="font-size: 3rem;"></i>
        <div class="fs-5">Bekleyen sipariş yok</div>
    </div>
</div>

<script>
    const siparisAdresi = '<?= site_url('mutfak/siparisler') ?>';
    const hazirAdresi = '<?= site_url('mutfak/hazir') ?>/';
    const csrfAdi = '<?= csrf_token() ?>';
    const csrfDegeri = '<?= csrf_hash() ?>';

    function guvenliYaz(metin) {
        const kutu = document.createElement('div');
        kutu.textContent = metin === null ? '' : metin;
        return kutu.innerHTML;
    }

    function siparisleriGoster(siparisler) {
        let html = '';

        siparisler.forEach(function (siparis) {
            let kalemler = '';

            siparis.kalemler.forEach(function (kalem) {
                if (kalem.is_cancelled == 1) {
                    kalemler += '<li class="list-group-item text-muted"><span class="text-decoration-line-through">'
                        + kalem.quantity + ' x ' + guvenliYaz(kalem.urun_adi) + '</span> <span class="badge bg-secondary">İptal</span></li>';
                    return;
                }

                kalemler += '<li class="list-group-item">'
                    + '<span class="fw-bold fs-5">' + kalem.quantity + ' x</span> <span class="fs-5">' + guvenliYaz(kalem.urun_adi) + '</span>'
                    + (kalem.note ? '<div class="text-danger fw-semibold"><i class="bi bi-chat-left-text"></i> ' + guvenliYaz(kalem.note) + '</div>' : '')
                    + '</li>';
            });

            const gecikme = siparis.dakika >= 15 ? 'bg-danger' : 'bg-secondary';
            let sure = siparis.dakika + ' dk';

            if (siparis.dakika >= 60) {
                sure = Math.floor(siparis.dakika / 60) + ' sa ' + (siparis.dakika % 60) + ' dk';
            }

            html += '<div class="col">'
                + '<div class="card h-100">'
                + '<div class="card-header d-flex justify-content-between align-items-center">'
                + '<span class="fs-5">' + guvenliYaz(siparis.masa) + '</span>'
                + '<span class="badge ' + gecikme + '">' + siparis.saat + ' &middot; ' + sure + '</span>'
                + '</div>'
                + '<ul class="list-group list-group-flush">' + kalemler + '</ul>'
                + '<div class="card-body d-flex justify-content-between align-items-end">'
                + '<span class="small text-muted">' + guvenliYaz(siparis.garson) + '</span>'
                + '<form method="post" action="' + hazirAdresi + siparis.id + '">'
                + '<input type="hidden" name="' + csrfAdi + '" value="' + csrfDegeri + '">'
                + '<button type="submit" class="btn btn-success btn-lg"><i class="bi bi-check-lg"></i> Hazır</button>'
                + '</form>'
                + '</div>'
                + '</div>'
                + '</div>';
        });

        document.getElementById('siparisler').innerHTML = html;
        document.getElementById('siparisSayisi').textContent = siparisler.length;
        document.getElementById('bosMutfak').classList.toggle('d-none', siparisler.length > 0);
    }

    function siparisleriGetir() {
        fetch(siparisAdresi)
            .then(function (cevap) {
                return cevap.json();
            })
            .then(function (siparisler) {
                document.getElementById('baglantiHatasi').classList.add('d-none');
                siparisleriGoster(siparisler);
            })
            .catch(function () {
                document.getElementById('baglantiHatasi').classList.remove('d-none');
            });
    }

    function saatiGoster() {
        document.getElementById('saat').textContent = new Date().toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit' });
    }

    siparisleriGetir();
    saatiGoster();
    setInterval(siparisleriGetir, 5000);
    setInterval(saatiGoster, 10000);
</script>
</body>
</html>
