<?php
include 'koneksi.php';
include 'csrf.php';
require_once __DIR__ . '/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($token)) {
        die('CSRF token invalid');
    }

    $kelas_id = intval($_POST['kelas_id'] ?? 0);
    if ($kelas_id <= 0) die("Kelas tidak valid.");

    if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
        die("Upload file gagal.");
    }

    $file_tmp = $_FILES['excel_file']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($file_tmp);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $count = 0;
        foreach ($rows as $i => $row) {
            // lewati baris yang tidak punya angka di kolom pertama
            if (!is_numeric($row[0] ?? null)) continue;

            $nama = trim($row[1] ?? '');
            $iq_score = intval($row[5] ?? 0);
            $gaya_belajar_1 = trim($row[8] ?? '');
            $gaya_belajar_2 = trim($row[9] ?? '');

            if ($nama === '' || $iq_score <= 0) continue;

            $stmt = $conn->prepare("INSERT INTO siswa (kelas_id, nama, iq_score, gaya_belajar_1, gaya_belajar_2)
                                    VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isiss", $kelas_id, $nama, $iq_score, $gaya_belajar_1, $gaya_belajar_2);
            $stmt->execute();
            $count++;
        }

        echo "<script>alert('Berhasil menambahkan {$count} data siswa dari Excel!');
              window.location='data_siswa.php?kelas_id={$kelas_id}';</script>";
    } catch (Exception $e) {
        echo "Gagal memproses file Excel: " . $e->getMessage();
    }
} else {
    echo "Akses tidak sah.";
}
?>
