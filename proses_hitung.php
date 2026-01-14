<?php
require_once __DIR__ . '/functions.php';

// Data standar dari jurnal
$profil_pencapaian = [
    'sasaran_kerja' => ['A1' => 5, 'A2' => 3, 'A3' => 4],
    'perilaku' => ['B1' => 4, 'B2' => 4, 'B3' => 3, 'B4' => 3]
];

// Data pegawai dari database
$pegawai = get_pegawai();

// Proses perhitungan profile matching
foreach ($pegawai as &$p) {
    // Data contoh penilaian (dalam implementasi nyata, ini harus dari database)
    $penilaian = [
        'Fatimah, A.Md' => [
            'sasaran_kerja' => ['A1' => 5, 'A2' => 3, 'A3' => 4],
            'perilaku' => ['B1' => 5, 'B2' => 4, 'B3' => 4, 'B4' => 2]
        ],
        // Data lainnya...
    ];
    
    if (isset($penilaian[$p['nama']])) {
        $nilai_pegawai = $penilaian[$p['nama']];
        
        // Hitung GAP
        $gap_sasaran = [];
        foreach ($nilai_pegawai['sasaran_kerja'] as $k => $v) {
            $gap_sasaran[$k] = $v - $profil_pencapaian['sasaran_kerja'][$k];
        }
        
        $gap_perilaku = [];
        foreach ($nilai_pegawai['perilaku'] as $k => $v) {
            $gap_perilaku[$k] = $v - $profil_pencapaian['perilaku'][$k];
        }
        
        // Konversi GAP ke bobot
        $bobot_sasaran = array_map('get_bobot_gap', $gap_sasaran);
        $bobot_perilaku = array_map('get_bobot_gap', $gap_perilaku);
        
        // Hitung Core Factor dan Secondary Factor untuk sasaran kerja
        $ncf_sasaran = ($bobot_sasaran['A1'] + $bobot_sasaran['A3']) / 2;
        $nsf_sasaran = $bobot_sasaran['A2'];
        
        // Hitung nilai total sasaran kerja
        $nilai_sasaran = hitung_nilai_aspek($ncf_sasaran, $nsf_sasaran);
        
        // Hitung Core Factor dan Secondary Factor untuk perilaku
        $ncf_perilaku = ($bobot_perilaku['B1'] + $bobot_perilaku['B2']) / 2;
        $nsf_perilaku = ($bobot_perilaku['B3'] + $bobot_perilaku['B4']) / 2;
        
        // Hitung nilai total perilaku
        $nilai_perilaku = hitung_nilai_aspek($ncf_perilaku, $nsf_perilaku);
        
        // Update nilai di database
        $query = "UPDATE pegawai SET 
                 nilai_sasaran = '" . $nilai_sasaran . "', 
                 nilai_perilaku = '" . $nilai_perilaku . "' 
                 WHERE nama = '" . clean_input($p['nama']) . "'";
        
        if (!mysqli_query($conn, $query)) {
            die("Update error: " . mysqli_error($conn));
        }
    }
}

header("Location: " . base_url());
exit();
?>