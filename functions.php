<?php
// Pastikan config.php di-include dengan path yang benar
$configPath = __DIR__ . '/includes/config.php';
if (file_exists($configPath)) {
    require_once $configPath;
} else {
    die("File config.php tidak ditemukan di: " . $configPath);
}

// Fungsi untuk mendapatkan base URL
function base_url() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    return $protocol . $_SERVER['HTTP_HOST'] . str_replace($_SERVER['DOCUMENT_ROOT'], '', dirname($_SERVER['SCRIPT_FILENAME']));
}

// Fungsi untuk mendapatkan data pegawai
function get_pegawai() {
    global $conn;
    $query = "SELECT * FROM pegawai ORDER BY nama ASC";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        die("Query error: " . mysqli_error($conn));
    }
    
    $pegawai = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $pegawai[] = $row;
    }
    
    return $pegawai;
}

// Fungsi untuk menghitung nilai akhir
function hitung_nilai_akhir($nilai_sasaran, $nilai_perilaku) {
    return (0.7 * $nilai_sasaran) + (0.3 * $nilai_perilaku);
}

// Fungsi untuk menghitung nilai total aspek
function hitung_nilai_aspek($ncf, $nsf) {
    return (0.6 * $ncf) + (0.4 * $nsf);
}

// Fungsi untuk mendapatkan bobot nilai gap
function get_bobot_gap($gap) {
    switch ($gap) {
        case 0: return 5;
        case 1:
        case -1: return 4.5;
        case 2:
        case -2: return 3;
        case 3:
        case -3: return 2;
        case 4:
        case -4: return 1;
        default: return 0;
    }
}
?>