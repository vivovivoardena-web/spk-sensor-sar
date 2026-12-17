<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sensor — SPK SAW</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F6F9; }
        .navbar-custom { background-color: #1F4E79; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">TAMBAH DATA SENSOR BARU</span>
        <a href="<?= site_url('sensor') ?>" class="btn btn-outline-light btn-sm">Kembali ke Daftar</a>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Form Sensor & Nilai Matriks Kriteria</h5>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <form action="<?= site_url('sensor/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Sensor</label>
                        <input type="text" name="kode_sensor" value="<?= old('kode_sensor') ?>"
                               class="form-control" placeholder="Contoh: VL53L1X" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jenis Sensor</label>
                        <select name="id_jenis" class="form-select" required>
                            <?php foreach ($jenis as $j): ?>
                                <option value="<?= $j['id_jenis'] ?>"><?= esc($j['nama_jenis']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Antarmuka</label>
                        <input type="text" name="antarmuka" value="<?= old('antarmuka') ?>"
                               class="form-control" placeholder="Contoh: I2C / UART">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Modul Sensor</label>
                        <input type="text" name="nama_sensor" value="<?= old('nama_sensor') ?>"
                               class="form-control" placeholder="Contoh: Sensor Laser ToF / VL53L1X" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Pabrikan</label>
                        <input type="text" name="pabrikan" value="<?= old('pabrikan') ?>"
                               class="form-control" placeholder="Contoh: STMicroelectronics">
                    </div>
                </div>

                <hr>
                <h6 class="fw-bold mb-3">Nilai Riil Kriteria</h6>
                <?php foreach ($kriteria as $k): ?>
                    <div class="row align-items-center mb-2">
                        <div class="col-md-6">
                            <strong>[<?= esc($k['kode_kriteria']) ?>]</strong> <?= esc($k['nama_kriteria']) ?>
                            <span class="badge bg-secondary"><?= strtoupper(esc($k['tipe_kriteria'])) ?></span>
                        </div>
                        <div class="col-md-3">
                            <input type="number" step="0.001" name="nilai_kriteria[<?= $k['id_kriteria'] ?>]"
                                   value="<?= old('nilai_kriteria.' . $k['id_kriteria'], 0) ?>"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-3 text-muted">
                            <?= esc($k['satuan']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary mt-3 px-4">Simpan Sensor</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>