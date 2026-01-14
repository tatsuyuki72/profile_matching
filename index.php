<?php
require_once __DIR__ . '/functions.php';

$pegawai = get_pegawai();

// Urutkan pegawai berdasarkan nilai akhir tertinggi
usort($pegawai, function($a, $b) {
    $nilai_a = hitung_nilai_akhir($a['nilai_sasaran'], $a['nilai_perilaku']);
    $nilai_b = hitung_nilai_akhir($b['nilai_sasaran'], $b['nilai_perilaku']);
    return $nilai_b <=> $nilai_a;
});

include __DIR__ . '/includes/header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary text-white">
        <h4 class="m-0 font-weight-bold">Data Penilaian Pegawai</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Ranking</th>
                        <th>Nama Pegawai</th>
                        <th>Sasaran Kerja</th>
                        <th>Perilaku</th>
                        <th>Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pegawai as $index => $p): 
                        $nilai_akhir = hitung_nilai_akhir($p['nilai_sasaran'], $p['nilai_perilaku']);
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($p['nama']) ?></td>
                        <td><?= number_format($p['nilai_sasaran'], 2) ?></td>
                        <td><?= number_format($p['nilai_perilaku'], 2) ?></td>
                        <td><?= number_format($nilai_akhir, 3) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-success text-white">
        <h4 class="m-0 font-weight-bold">Pegawai Terbaik</h4>
    </div>
    <div class="card-body">
        <?php $top_pegawai = array_slice($pegawai, 0, 2); ?>
        <div class="row">
            <?php foreach ($top_pegawai as $index => $tp): 
                $nilai = hitung_nilai_akhir($tp['nilai_sasaran'], $tp['nilai_perilaku']);
            ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-left-success shadow">
                    <div class="card-body">
                        <h5 class="card-title">Peringkat <?= $index + 1 ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($tp['nama']) ?></h6>
                        <p class="card-text">
                            <strong>Nilai Akhir:</strong> <?= number_format($nilai, 3) ?><br>
                            <span class="badge badge-success">Mendapat Penghargaan</span>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="alert alert-info mt-3">
            <strong>Penghargaan:</strong> Parsel sembako senilai Rp 500.000
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>