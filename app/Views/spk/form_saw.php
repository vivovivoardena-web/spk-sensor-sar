<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Sensor Navigasi Robot SAR</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F6F9; }
        .navbar-custom { background-color: #1F4E79; }
        .btn-primary-custom { background-color: #1F4E79; border-color: #1F4E79; }
        .btn-primary-custom:hover { background-color: #2E75B6; border-color: #2E75B6; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold mb-0">SPK SENSOR SAR — METODE SAW</span>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= site_url('sensor') ?>" class="btn btn-outline-light btn-sm">Data Sensor</a>
            <a href="<?= site_url('spk/riwayat') ?>" class="btn btn-outline-light btn-sm">Riwayat Analisis</a>
            <span class="text-white-50 small me-1">
                <?= esc(session()->get('email') ?? '') ?> (<?= strtoupper(esc(session()->get('role') ?? '')) ?>)
            </span>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3">Eksekusi Pemilihan Sensor Navigasi Robot SAR</h4>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <form action="<?= site_url('spk/hitung') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">1. Pilih Misi Robot</label>
                    <select name="id_misi" class="form-select" required>
                        <?php foreach ($misi as $m): ?>
                            <option value="<?= $m['id_misi'] ?>"><?= esc($m['nama_misi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">2. Konfigurasi Bobot Kriteria (Total = 1.00)</label>
                    <?php foreach ($kriteria as $k): ?>
                        <?php $defaultW = $bobotDefault[1][$k['id_kriteria']] ?? 0; ?>
                        <div class="row align-items-center mb-2">
                            <div class="col-md-6">
                                <strong>[<?= esc($k['kode_kriteria']) ?>]</strong> <?= esc($k['nama_kriteria']) ?>
                                <span class="badge bg-secondary"><?= strtoupper(esc($k['tipe_kriteria'])) ?></span>
                                <small class="text-muted">(<?= esc($k['satuan']) ?>)</small>
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.01" min="0" max="1"
                                       name="bobot[<?= $k['id_kriteria'] ?>]"
                                       value="<?= old('bobot.' . $k['id_kriteria'], $defaultW) ?>"
                                       class="form-control" required>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mb-4">
    <label class="form-label fw-semibold">3. Catatan Evaluasi (Opsional)</label>
    <input type="text" name="catatan" value="<?= old('catatan') ?>"
    class="form-control" placeholder="Contoh: Simulasi skenario reruntuhan berdebu">
        </div>

                <button type="submit" class="btn btn-primary btn-primary-custom px-4">
                    Hitung Metode SAW
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>