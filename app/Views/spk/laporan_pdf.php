<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil SPK SAW #<?= (int) $analisis['id_analisis'] ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .header { border-bottom: 2px solid #1F4E79; padding-bottom: 10px; margin-bottom: 16px; }
        .judul { font-size: 16px; font-weight: bold; color: #1F4E79; margin: 0 0 4px 0; }
        .meta { font-size: 11px; color: #555; }
        .box-misi { background: #F4F6F9; padding: 10px 12px; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #CBD5E1; padding: 8px; text-align: left; }
        th { background-color: #1F4E79; color: #fff; font-size: 11px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .status-terpilih { color: #275A13; font-weight: bold; }
        .status-cadangan { color: #9C5B12; font-weight: bold; }
        .status-diabaikan { color: #9E0000; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <p class="judul">LAPORAN EVALUASI PEMILIHAN SENSOR NAVIGASI ROBOT SAR</p>
        <div class="meta">
            Metode: Simple Additive Weighting (SAW) &nbsp;|&nbsp;
            ID Analisis: #<?= (int) $analisis['id_analisis'] ?> &nbsp;|&nbsp;
            Tanggal: <?= esc($analisis['tgl_analisis']) ?>
        </div>
    </div>

    <div class="box-misi">
        <div class="bold">Misi: <?= esc($analisis['nama_misi']) ?></div>
        <div><?= esc($analisis['deskripsi'] ?? '-') ?></div>
        <div style="margin-top: 6px;"><strong>Catatan:</strong> <?= esc($analisis['catatan'] ?? '-') ?></div>
    </div>

    <div class="bold">Hasil Perankingan Alternatif Sensor</div>
    <table>
        <thead>
            <tr>
                <th class="center" style="width: 55px;">Rank</th>
                <th style="width: 90px;">Kode</th>
                <th>Nama Modul Sensor</th>
                <th>Tipe Sensor</th>
                <th class="center" style="width: 95px;">Nilai (Vi)</th>
                <th class="center" style="width: 100px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ranking as $row): ?>
                <?php
                $cls = match ($row['status']) {
                    'TERPILIH'  => 'status-terpilih',
                    'CADANGAN'  => 'status-cadangan',
                    default     => 'status-diabaikan',
                };
                ?>
                <tr>
                    <td class="center bold"><?= (int) $row['peringkat'] ?></td>
                    <td><?= esc($row['kode_sensor']) ?></td>
                    <td><?= esc($row['nama_sensor']) ?></td>
                    <td><?= esc($row['nama_jenis']) ?></td>
                    <td class="center bold"><?= number_format((float) $row['nilai_preferensi'], 4) ?></td>
                    <td class="center <?= $cls ?>"><?= esc($row['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>