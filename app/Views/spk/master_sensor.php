<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Sensor — SPK SAW</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F6F9; }
        .navbar-custom { background-color: #1F4E79; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold mb-0">DATA MASTER SENSOR & NILAI KRITERIA</span>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= site_url('sensor/tambah') ?>" class="btn btn-light btn-sm">+ Tambah Sensor</a>
            <a href="<?= site_url('spk/riwayat') ?>" class="btn btn-outline-light btn-sm">Riwayat</a>
            <a href="<?= site_url('/') ?>" class="btn btn-outline-light btn-sm">Form SAW</a>
            <span class="text-white-50 small me-1">
                <?= esc(session()->get('email') ?? '') ?> (<?= strtoupper(esc(session()->get('role') ?? '')) ?>)
            </span>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>
<div class="container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Alternatif Sensor Navigasi</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Sensor</th>
                            <th>Jenis</th>
                            <th>Antarmuka</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th><?= esc($k['kode_kriteria']) ?> (<?= esc($k['satuan']) ?>)</th>
                            <?php endforeach; ?>
                            <th style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sensors)): ?>
                            <tr>
                                <td colspan="<?= 5 + count($kriteria) ?>" class="text-center text-muted">
                                    Belum ada data sensor tersimpan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($sensors as $s): ?>
                                <?php $ids = (int) $s['id_sensor']; ?>
                                <tr>
                                    <td class="fw-bold"><?= esc($s['kode_sensor']) ?></td>
                                    <td><?= esc($s['nama_sensor']) ?></td>
                                    <td><?= esc($s['nama_jenis']) ?></td>
                                    <td><?= esc($s['antarmuka'] ?? '-') ?></td>
                                    <?php foreach ($kriteria as $k): ?>
                                        <?php $idk = (int) $k['id_kriteria']; ?>
                                        <td><?= esc($matriksNilai[$ids][$idk] ?? '-') ?></td>
                                    <?php endforeach; ?>
                                    <td>
                                        <form action="<?= site_url('sensor/hapus/' . $ids) ?>" method="post"
                                              onsubmit="return confirm('Yakin ingin menghapus sensor <?= esc(addslashes($s['nama_sensor'])) ?>?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>