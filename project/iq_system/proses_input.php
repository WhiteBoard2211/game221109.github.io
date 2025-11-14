<?php
include 'koneksi.php';
include 'csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($token)) {
        die('CSRF token invalid');
    }

    $nama = trim($_POST['nama']);
    $iq_score = intval($_POST['iq_score']);
    $kelas_id = intval($_POST['kelas_id']);
    $gaya_belajar_1 = trim($_POST['gaya_belajar_1'] ?? '');
    $gaya_belajar_2 = trim($_POST['gaya_belajar_2'] ?? '');

    if ($nama !== '' && $iq_score > 0 && $kelas_id > 0) {
        // gunakan prepared statement biar aman dari SQL injection
        $stmt = $conn->prepare("
            INSERT INTO siswa (kelas_id, nama, iq_score, gaya_belajar_1, gaya_belajar_2)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isiss", $kelas_id, $nama, $iq_score, $gaya_belajar_1, $gaya_belajar_2);

        if ($stmt->execute()) {
            header("Location: data_siswa.php?kelas_id=$kelas_id&status=success");
            exit;
        } else {
            echo "Gagal menyimpan data: " . htmlspecialchars($stmt->error);
        }
    } else {
        echo "Data tidak valid.";
    }
} else {
    echo "Akses tidak sah.";
}
?>
