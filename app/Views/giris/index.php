<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş - <?= esc($ayar['restaurant_name']) ?></title>
    <link rel="icon" href="<?= base_url('favicon.ico?v=3') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/hesapta.css') ?>" rel="stylesheet">
</head>
<body class="giris-zemini d-flex align-items-center py-4">
<div class="container" style="max-width: 420px;">
    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <img src="<?= base_url('img/logo.png') ?>" alt="Hesapta" style="max-width: 200px;" class="img-fluid">
                <h5 class="mt-3 mb-0"><?= esc($ayar['restaurant_name']) ?></h5>
                <div class="text-muted small">Personel Girişi</div>
            </div>

            <?php if (session()->getFlashdata('hata')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('hata')) ?></div>
            <?php endif ?>

            <form method="post" action="<?= site_url('giris') ?>">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">T.C. Kimlik No</label>
                    <input type="text" name="tc" class="form-control form-control-lg" maxlength="11" inputmode="numeric" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">PIN</label>
                    <input type="password" name="pin" class="form-control form-control-lg pin-kutusu" inputmode="numeric" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right"></i> Giriş Yap</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h6 class="mb-3"><i class="bi bi-fire"></i> Mutfak Ekranı</h6>

            <form method="post" action="<?= site_url('mutfak-giris') ?>">
                <?= csrf_field() ?>

                <div class="input-group">
                    <input type="password" name="pin" class="form-control form-control-lg pin-kutusu" placeholder="PIN" maxlength="6" inputmode="numeric" required>
                    <button type="submit" class="btn btn-dark px-4">Aç</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
