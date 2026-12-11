<?= $this->extend('layout') ?>

<?= $this->section('icerik') ?>

<a href="<?= site_url('personeller/ekle') ?>" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Personel Ekle</a>

<div class="card">
    <div class="card-body">
        <?php if (empty($personeller)): ?>
            <p class="mb-0">Personel yok.</p>
        <?php else: ?>
            <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>Rol</th>
                        <th>T.C. Kimlik No</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personeller as $personel): ?>
                        <tr>
                            <td>
                                <?= esc($personel['name']) ?>
                                <?php if ($personel['is_active'] == 0): ?>
                                    <span class="badge bg-secondary">Pasif</span>
                                <?php endif ?>
                            </td>
                            <td><?= rol_adi($personel['role']) ?></td>
                            <td><?= esc($personel['tc']) ?></td>
                            <td class="text-end">
                                <a href="<?= site_url('personeller/duzenle/' . $personel['id']) ?>" class="btn btn-sm btn-outline-primary">Düzenle</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            </div>
        <?php endif ?>
    </div>
</div>

<?= $this->endSection() ?>
