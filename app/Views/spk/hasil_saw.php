<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perankingan SAW</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F6F9; }
        .navbar-custom { background-color: #1F4E79; }
        .badge-terpilih { background-color: #38761D; color: #fff; }
        .badge-cadangan { background-color: #E69138; color: #fff; }
        .badge-diabaikan { background-color: #C00000; color: #fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold mb-0">HASIL EVALUASI & REKOMENDASI SPK SAW</span>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= site_url('spk/riwayat') ?>" class="btn btn-light btn-sm">Riwayat</a>
            <a href="<?= site_url('/') ?>" class="btn btn-outline-light btn-sm">Kembali ke Form</a>
            <span class="text-white-50 small me-1">
                <?= esc(session()->get('email') ?? '') ?> (<?= strtoupper(esc(session()->get('role') ?? '')) ?>)
            </span>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-1">Misi: <?= esc($misi['nama_misi'] ?? '-') ?></h5>
            <p class="text-muted mb-3"><?= esc($misi['deskripsi'] ?? '') ?></p>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Kode</th>
                            <th>Nama Modul Sensor</th>
                            <th>Tipe Sensor</th>
                            <th>Nilai Preferensi (Vi)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasilRanking as $row): ?>
                            <?php
                            $badgeClass = match ($row['status']) {
                                'TERPILIH'  => 'badge-terpilih',
                                'CADANGAN'  => 'badge-cadangan',
                                default     => 'badge-diabaikan',
                            };
                            ?>
                            <tr>
                                <td class="fw-bold"><?= $row['peringkat'] ?></td>
                                <td><?= esc($row['kode_sensor']) ?></td>
                                <td><?= esc($row['nama_sensor']) ?></td>
                                <td><?= esc($row['nama_jenis']) ?></td>
                                <td class="fw-bold"><?= number_format($row['nilai_preferensi'], 4) ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= esc($row['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Grafik Perbandingan Nilai Preferensi (Vi)</h6>
            <canvas id="grafikSaw" height="90"></canvas>
        </div>
    </div>
</div>

<script>
    const labels = <?= json_encode(array_column($hasilRanking, 'nama_sensor')) ?>;
    const values = <?= json_encode(array_column($hasilRanking, 'nilai_preferensi')) ?>;

    new Chart(document.getElementById('grafikSaw'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nilai Preferensi (Vi)',
                data: values,
                backgroundColor: '#2E75B6'
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, max: 1 }
            }
        }
    });
</script>
</body>
</html>