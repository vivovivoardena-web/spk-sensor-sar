<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Analisis SPK SAW</title>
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
        <span class="navbar-brand fw-bold mb-0">RIWAYAT ANALISIS SPK SAW</span>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= site_url('/') ?>" class="btn btn-outline-light btn-sm">Form Perhitungan</a>
            <span class="text-white-50 small me-1">
                <?= esc(session()->get('email') ?? '') ?> (<?= strtoupper(esc(session()->get('role') ?? '')) ?>)
            </span>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Evaluasi Tersimpan</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Misi</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayat)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada riwayat analisis tersimpan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td>#<?= (int) $r['id_analisis'] ?></td>
                                    <td><?= esc($r['tgl_analisis']) ?></td>
                                    <td><?= esc($r['nama_misi']) ?></td>
                                    <td><?= esc($r['catatan'] ?? '-') ?></td>
                                    <td>
                                        <a href="<?= site_url('spk/riwayat/' . $r['id_analisis']) ?>"
                                           class="btn btn-sm btn-primary">Lihat Hasil</a>
                                           <a href="<?= site_url('spk/pdf/' . $r['id_analisis']) ?>"target="_blank" class="btn btn-sm btn-outline-danger ms-1">PDF</a>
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