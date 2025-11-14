<?php
include 'koneksi.php';
include 'csrf.php';

function csrf_verify() {
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($token)) {
        die('CSRF token invalid');
    }
}

$aksi = $_POST['aksi'] ?? ($_GET['aksi'] ?? '');
$kelas_id = $_POST['kelas_id'] ?? ($_GET['kelas_id'] ?? 0);

// === UPDATE DATA ===
if ($aksi == 'update') {
  $id = (int)($_POST['id'] ?? 0);
  $nama = $_POST['nama'] ?? '';
  $iq_score = (int)($_POST['iq_score'] ?? 0);
  $gaya_belajar_1 = $_POST['gaya_belajar_1'] ?? '';
  $gaya_belajar_2 = $_POST['gaya_belajar_2'] ?? '';

  $stmt = $conn->prepare("UPDATE siswa SET nama = ?, iq_score = ?, gaya_belajar_1 = ?, gaya_belajar_2 = ? WHERE id = ?");
  $stmt->bind_param("sissi", $nama, $iq_score, $gaya_belajar_1, $gaya_belajar_2, $id);
  $stmt->execute();
}


// === HAPUS DATA ===
if ($aksi == 'hapus') {
    // Gunakan token dari GET (karena tombol hapus pakai link)
    $token = $_GET['csrf_token'] ?? ($_POST['csrf_token'] ?? '');
    if (!validateCSRFToken($token)) {
        die('CSRF token invalid');
    }

    $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM siswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// === HAPUS SEMUA DATA DALAM KELAS ===
if ($aksi == 'hapus_semua') {
    $token = $_GET['csrf_token'] ?? '';
    if (!validateCSRFToken($token)) {
        die('CSRF token invalid');
    }

    $kelas_id = (int)($_GET['kelas_id'] ?? 0);
    if ($kelas_id > 0) {
        $stmt = $conn->prepare("DELETE FROM siswa WHERE kelas_id = ?");
        $stmt->bind_param("i", $kelas_id);
        $stmt->execute();
    }
}


// === TAMBAH DATA ===
if ($aksi == 'tambah') {
  $nama = $_POST['nama'] ?? '';
  $kelas_id = (int)($_POST['kelas_id'] ?? 0);
  $iq_score = (int)($_POST['iq_score'] ?? 0);
  $gaya_belajar_1 = $_POST['gaya_belajar_1'] ?? '';
  $gaya_belajar_2 = $_POST['gaya_belajar_2'] ?? '';

  $stmt = $conn->prepare("INSERT INTO siswa (kelas_id, nama, iq_score, gaya_belajar_1, gaya_belajar_2) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("isiss", $kelas_id, $nama, $iq_score, $gaya_belajar_1, $gaya_belajar_2);
  $stmt->execute();
}

// Redirect kembali ke halaman kelas
header("Location: data_siswa.php?kelas_id=" . intval($kelas_id));
exit;



?>
