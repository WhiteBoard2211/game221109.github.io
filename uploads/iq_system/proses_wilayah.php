<?php
include "koneksi.php";

// Ambil semua parameter dari POST atau GET
$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? 'tambah';
$tipe = $_GET['tipe'] ?? $_POST['tipe'] ?? '';
$id   = $_GET['id'] ?? $_POST['id'] ?? null;
$nama = $_GET['nama'] ?? $_POST['nama'] ?? '';
$tab  = $_GET['tab'] ?? $_POST['tab'] ?? 'provinsi';

// Validasi tipe tabel
$allowed = ['provinsi', 'kabupaten', 'kecamatan', 'sekolah', 'kelas'];
if (!in_array($tipe, $allowed)) {
    die("Tipe tidak valid");
}

// =======================
// 🔹 Aksi Tambah Data
// =======================
if ($aksi === 'tambah') {
    switch ($tipe) {
        case 'provinsi':
            mysqli_query($conn, "INSERT INTO provinsi (nama) VALUES ('$nama')");
            break;

        case 'kabupaten':
            $provinsi_id = $_POST['provinsi_id'];
            mysqli_query($conn, "INSERT INTO kabupaten (provinsi_id, nama) VALUES ('$provinsi_id', '$nama')");
            break;

        case 'kecamatan':
            $kabupaten_id = $_POST['kabupaten_id'];
            mysqli_query($conn, "INSERT INTO kecamatan (kabupaten_id, nama) VALUES ('$kabupaten_id', '$nama')");
            break;

        case 'sekolah':
            $kecamatan_id = $_POST['kecamatan_id'];
            mysqli_query($conn, "INSERT INTO sekolah (kecamatan_id, nama) VALUES ('$kecamatan_id', '$nama')");
            break;

        case 'kelas':
            $sekolah_id = $_POST['sekolah_id'];
            mysqli_query($conn, "INSERT INTO kelas (sekolah_id, nama) VALUES ('$sekolah_id', '$nama')");
            break;
    }
}

// =======================
// 🔹 Aksi Edit Data
// =======================
elseif ($aksi === 'edit') {
    mysqli_query($conn, "UPDATE $tipe SET nama='$nama' WHERE id='$id'");
}

// =======================
// 🔹 Aksi Hapus Data
// =======================
elseif ($aksi === 'hapus') {
    mysqli_query($conn, "DELETE FROM $tipe WHERE id='$id'");
}

// =======================
// 🔹 Setelah semua aksi, redirect balik
// =======================
echo "<script>
  // simpan tab terakhir agar tetap di posisi user
  localStorage.setItem('activeTab', '$tab');
  window.location.href = 'manajemen_wilayah.php';
</script>";
exit;
?>
