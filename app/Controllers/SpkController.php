<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;

class SpkController extends BaseController

{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $misi = $this->db->table('kategori_misi')->get()->getResultArray();
        $kriteria = $this->db->table('kriteria')->orderBy('id_kriteria', 'ASC')->get()->getResultArray();
        $bobotRows = $this->db->table('spk_bobot')->get()->getResultArray();

        $bobotDefault = [];
        foreach ($bobotRows as $row) {
            $bobotDefault[(int) $row['id_misi']][(int) $row['id_kriteria']] = (float) $row['nilai_bobot'];
        }

        return view('spk/form_saw', [
            'misi'         => $misi,
            'kriteria'     => $kriteria,
            'bobotDefault' => $bobotDefault,
        ]);
    }

    public function hitungSaw()
    {
        $idMisi = (int) $this->request->getPost('id_misi');
        $catatan = trim((string) $this->request->getPost('catatan'));
        $bobotInput = $this->request->getPost('bobot') ?? [];

        $bobotClean = [];
        foreach ($bobotInput as $idKriteria => $nilai) {
            $bobotClean[(int) $idKriteria] = (float) $nilai;
        }

        $totalBobot = array_sum($bobotClean);
        if (abs($totalBobot - 1.00) > 0.0001) {
            return redirect()->back()->withInput()->with(
                'error',
                'Total bobot kriteria wajib bernilai 1.00 (100%). Total saat ini: ' . number_format($totalBobot, 4)
            );
        }

        $kriteria = $this->db->table('kriteria')->orderBy('id_kriteria', 'ASC')->get()->getResultArray();
        $sensors = $this->db->table('sensor')
            ->select('sensor.*, jenis_sensor.nama_jenis')
            ->join('jenis_sensor', 'jenis_sensor.id_jenis = sensor.id_jenis')
            ->orderBy('sensor.id_sensor', 'ASC')
            ->get()->getResultArray();

        $nilaiRaw = $this->db->table('sensor_nilai')->get()->getResultArray();

        $matriksX = [];
        foreach ($nilaiRaw as $row) {
            $matriksX[(int) $row['id_sensor']][(int) $row['id_kriteria']] = (float) $row['nilai_riil'];
        }

        $ekstrem = [];
        foreach ($kriteria as $k) {
            $idk = (int) $k['id_kriteria'];
            $kolom = [];
            foreach ($sensors as $s) {
                $ids = (int) $s['id_sensor'];
                $kolom[] = $matriksX[$ids][$idk] ?? 0.0;
            }
            $ekstrem[$idk] = ($k['tipe_kriteria'] === 'benefit')
                ? (!empty($kolom) ? max($kolom) : 0.0)
                : (!empty($kolom) ? min($kolom) : 0.0);
        }

        $hasilRanking = [];
        foreach ($sensors as $s) {
            $ids = (int) $s['id_sensor'];
            $vi = 0.0;
            $rDetail = [];

            foreach ($kriteria as $k) {
                $idk = (int) $k['id_kriteria'];
                $xij = $matriksX[$ids][$idk] ?? 0.0;
                $ref = $ekstrem[$idk] ?? 0.0;

                if ($k['tipe_kriteria'] === 'benefit') {
                    $rij = ($ref > 0) ? ($xij / $ref) : 0.0;
                } else {
                    $rij = ($xij > 0) ? ($ref / $xij) : 0.0;
                }

                $wj = $bobotClean[$idk] ?? 0.0;
                $vi += ($wj * $rij);
                $rDetail[$idk] = round($rij, 4);
            }

            $hasilRanking[] = [
                'id_sensor'        => $ids,
                'kode_sensor'      => $s['kode_sensor'],
                'nama_sensor'      => $s['nama_sensor'],
                'nama_jenis'       => $s['nama_jenis'],
                'normalisasi'      => $rDetail,
                'nilai_preferensi' => round($vi, 4),
            ];
        }

        usort($hasilRanking, fn($a, $b) => $b['nilai_preferensi'] <=> $a['nilai_preferensi']);

        foreach ($hasilRanking as $idx => &$item) {
            $item['peringkat'] = $idx + 1;
            $item['status'] = match ($idx) {
                0       => 'TERPILIH',
                1       => 'CADANGAN',
                default => 'DIABAIKAN',
            };
        }
        unset($item);

        $idAnalisis = null;
        $firstUser = $this->db->table('users')->orderBy('id_user', 'ASC')->get()->getRowArray();
        if ($firstUser) {
            $this->db->transStart();
            $this->db->table('spk_analisis')->insert([
                'id_user' => (int) $firstUser['id_user'],
                'id_misi' => $idMisi,
                'catatan' => $catatan !== '' ? $catatan : 'Evaluasi otomatis metode SAW',
            ]);
            $idAnalisis = (int) $this->db->insertID();

            foreach ($hasilRanking as $row) {
                $this->db->table('spk_hasil_rank')->insert([
                    'id_analisis'      => $idAnalisis,
                    'id_sensor'        => $row['id_sensor'],
                    'nilai_preferensi' => $row['nilai_preferensi'],
                    'peringkat'        => $row['peringkat'],
                ]);
            }
            $this->db->transComplete();
        }

        $misiDipilih = $this->db->table('kategori_misi')->where('id_misi', $idMisi)->get()->getRowArray();

        return view('spk/hasil_saw', [
            'misi'         => $misiDipilih,
            'kriteria'     => $kriteria,
            'bobot'        => $bobotClean,
            'hasilRanking' => $hasilRanking,
            'idAnalisis'   => $idAnalisis,
            'catatan'      => $catatan,
        ]);
    }

    public function riwayat()
    {
        $riwayat = $this->db->table('spk_analisis')
            ->select('spk_analisis.*, kategori_misi.nama_misi, users.email')
            ->join('kategori_misi', 'kategori_misi.id_misi = spk_analisis.id_misi')
            ->join('users', 'users.id_user = spk_analisis.id_user', 'left')
            ->orderBy('spk_analisis.id_analisis', 'DESC')
            ->get()->getResultArray();

        return view('spk/riwayat_saw', [
            'riwayat' => $riwayat,
        ]);
    }

    public function detailRiwayat(int $idAnalisis)
    {
        $analisis = $this->db->table('spk_analisis')
            ->select('spk_analisis.*, kategori_misi.nama_misi, kategori_misi.deskripsi, users.email')
            ->join('kategori_misi', 'kategori_misi.id_misi = spk_analisis.id_misi')
            ->join('users', 'users.id_user = spk_analisis.id_user', 'left')
            ->where('spk_analisis.id_analisis', $idAnalisis)
            ->get()->getRowArray();

        if (! $analisis) {
            return redirect()->to('/spk/riwayat')->with('error', 'Data riwayat analisis tidak ditemukan.');
        }

        $ranking = $this->db->table('spk_hasil_rank')
            ->select('spk_hasil_rank.*, sensor.kode_sensor, sensor.nama_sensor, jenis_sensor.nama_jenis')
            ->join('sensor', 'sensor.id_sensor = spk_hasil_rank.id_sensor')
            ->join('jenis_sensor', 'jenis_sensor.id_jenis = sensor.id_jenis')
            ->where('spk_hasil_rank.id_analisis', $idAnalisis)
            ->orderBy('spk_hasil_rank.peringkat', 'ASC')
            ->get()->getResultArray();

        foreach ($ranking as $idx => &$item) {
            $item['status'] = match ($idx) {
                0       => 'TERPILIH',
                1       => 'CADANGAN',
                default => 'DIABAIKAN',
            };
        }
        unset($item);

        return view('spk/hasil_saw', [
            'misi'         => [
                'nama_misi' => $analisis['nama_misi'],
                'deskripsi' => $analisis['deskripsi'],
            ],
            'kriteria'     => [],
            'bobot'        => [],
            'hasilRanking' => $ranking,
            'idAnalisis'   => $idAnalisis,
            'catatan'      => $analisis['catatan'],
            'tglAnalisis'  => $analisis['tgl_analisis'],
        ]);
    }
    public function daftarSensor()
    {
        $sensors = $this->db->table('sensor')
            ->select('sensor.*, jenis_sensor.nama_jenis')
            ->join('jenis_sensor', 'jenis_sensor.id_jenis = sensor.id_jenis')
            ->orderBy('sensor.id_sensor', 'ASC')
            ->get()->getResultArray();

        $kriteria = $this->db->table('kriteria')
            ->orderBy('id_kriteria', 'ASC')
            ->get()->getResultArray();

        $nilaiRows = $this->db->table('sensor_nilai')->get()->getResultArray();

        $matriksNilai = [];
        foreach ($nilaiRows as $row) {
            $matriksNilai[(int) $row['id_sensor']][(int) $row['id_kriteria']] = (float) $row['nilai_riil'];
        }

        return view('spk/master_sensor', [
            'sensors'      => $sensors,
            'kriteria'     => $kriteria,
            'matriksNilai' => $matriksNilai,
        ]);
    }

    public function formTambahSensor()
    {
        $jenis = $this->db->table('jenis_sensor')
            ->orderBy('nama_jenis', 'ASC')
            ->get()->getResultArray();

        $kriteria = $this->db->table('kriteria')
            ->orderBy('id_kriteria', 'ASC')
            ->get()->getResultArray();

        return view('spk/form_sensor', [
            'jenis'    => $jenis,
            'kriteria' => $kriteria,
        ]);
    }

    public function simpanSensor()
    {
        $rules = [
            'id_jenis'    => 'required|integer',
            'kode_sensor' => 'required|max_length[20]|is_unique[sensor.kode_sensor]',
            'nama_sensor' => 'required|max_length[150]',
            'pabrikan'    => 'permit_empty|max_length[100]',
            'antarmuka'   => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $nilaiKriteria = $this->request->getPost('nilai_kriteria') ?? [];

        $this->db->transStart();

        $this->db->table('sensor')->insert([
            'id_jenis'    => (int) $this->request->getPost('id_jenis'),
            'kode_sensor' => strtoupper(trim((string) $this->request->getPost('kode_sensor'))),
            'nama_sensor' => trim((string) $this->request->getPost('nama_sensor')),
            'pabrikan'    => trim((string) $this->request->getPost('pabrikan')) ?: null,
            'antarmuka'   => trim((string) $this->request->getPost('antarmuka')) ?: null,
        ]);

        $idSensorBaru = (int) $this->db->insertID();

        foreach ($nilaiKriteria as $idKriteria => $nilaiRiil) {
            $this->db->table('sensor_nilai')->insert([
                'id_sensor'    => $idSensorBaru,
                'id_kriteria'  => (int) $idKriteria,
                'nilai_riil'   => (float) $nilaiRiil,
            ]);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data sensor ke database.');
        }

        return redirect()->to('/sensor')->with('success', 'Data sensor baru dan nilai kriterianya berhasil disimpan.');
    }
    public function hapusSensor(int $idSensor)
    {
        $sensor = $this->db->table('sensor')
            ->where('id_sensor', $idSensor)
            ->get()->getRowArray();

        if (! $sensor) {
            return redirect()->to('/sensor')->with('error', 'Data sensor tidak ditemukan.');
        }

        $this->db->transStart();

        // Hapus data turunan terlebih dahulu agar tidak terbentur foreign key
        $this->db->table('sensor_nilai')->where('id_sensor', $idSensor)->delete();
        $this->db->table('spk_hasil_rank')->where('id_sensor', $idSensor)->delete();
        $this->db->table('sensor')->where('id_sensor', $idSensor)->delete();

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->to('/sensor')->with('error', 'Gagal menghapus data sensor.');
        }

        return redirect()->to('/sensor')->with(
            'success',
            'Sensor "' . $sensor['nama_sensor'] . '" berhasil dihapus.'
        );
    }
    public function cetakPdf(int $idAnalisis)
    {
        $analisis = $this->db->table('spk_analisis')
            ->select('spk_analisis.*, kategori_misi.nama_misi, kategori_misi.deskripsi, users.email')
            ->join('kategori_misi', 'kategori_misi.id_misi = spk_analisis.id_misi')
            ->join('users', 'users.id_user = spk_analisis.id_user', 'left')
            ->where('spk_analisis.id_analisis', $idAnalisis)
            ->get()->getRowArray();

        if (! $analisis) {
            return redirect()->to('/spk/riwayat')->with('error', 'Data analisis untuk laporan PDF tidak ditemukan.');
        }

        $ranking = $this->db->table('spk_hasil_rank')
            ->select('spk_hasil_rank.*, sensor.kode_sensor, sensor.nama_sensor, jenis_sensor.nama_jenis')
            ->join('sensor', 'sensor.id_sensor = spk_hasil_rank.id_sensor')
            ->join('jenis_sensor', 'jenis_sensor.id_jenis = sensor.id_jenis')
            ->where('spk_hasil_rank.id_analisis', $idAnalisis)
            ->orderBy('spk_hasil_rank.peringkat', 'ASC')
            ->get()->getResultArray();

        foreach ($ranking as $idx => &$item) {
            $item['status'] = match ($idx) {
                0       => 'TERPILIH',
                1       => 'CADANGAN',
                default => 'DIABAIKAN',
            };
        }
        unset($item);

        $html = view('spk/laporan_pdf', [
            'analisis' => $analisis,
            'ranking'  => $ranking,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $namaFile = 'Laporan-SPK-SAW-' . $idAnalisis . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $namaFile . '"')
            ->setBody($dompdf->output());
    }
}
