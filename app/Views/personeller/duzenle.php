<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">Bilgiler</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('personeller/duzenle/' . $personel['id']) ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Ad Soyad</label>
                        <input type="text" name="name" class="form-control" value="<?= esc(old('name', $personel['name'])) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">T.C. Kimlik No</label>
                        <input type="text" name="tc" class="form-control" maxlength="11" inputmode="numeric" value="<?= esc(old('tc', $personel['tc'])) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <?php if ($kendisi): ?>
                            <input type="hidden" name="role" value="<?= esc($personel['role']) ?>">
                            <input type="text" class="form-control" value="<?= rol_adi($personel['role']) ?>" disabled>
                        <?php else: ?>
                            <select name="role" class="form-select" required>
                                <?php foreach (personel_rolleri() as $rolKodu => $rolAdi): ?>
                                    <option value="<?= $rolKodu ?>" <?= old('role', $personel['role']) === $rolKodu ? 'selected' : '' ?>><?= $rolAdi ?></option>
                                <?php endforeach ?>
                            </select>
                        <?php endif ?>
                    </div>

                    <?php if (! $kendisi): ?>
                        <div class="mb-3">
                            <label class="form-label">Yeni PIN</label>
                            <input type="password" name="pin" class="form-control" maxlength="6" inputmode="numeric" placeholder="Değişmeyecekse boş bırakın">
                        </div>
                    <?php endif ?>

                    <button type="submit" class="btn btn-primary">Kaydet</button>
                    <a href="<?= site_url('personeller') ?>" class="btn btn-secondary">Geri</a>
                </form>
            </div>
        </div>
    </div>

    <?php if (! $kendisi): ?>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">Durum</div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('personeller/durum/' . $personel['id']) ?>">
                        <?= csrf_field() ?>

                        <?php if ($personel['is_active'] == 1): ?>
                            <button type="submit" class="btn btn-outline-danger">Pasif Yap</button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-outline-success">Aktif Yap</button>
                        <?php endif ?>
                    </form>
                </div>
            </div>
        </div>
    <?php endif ?>
</div>

<?= $this->endSection() ?>
