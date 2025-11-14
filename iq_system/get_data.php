<?php
include "koneksi.php";

$level = $_GET['level'] ?? 'provinsi';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($level) {
  case 'provinsi':
    $sql = "SELECT p.id, p.nama, IFNULL(AVG(s.iq_score),0) AS rata_iq
            FROM provinsi p
            LEFT JOIN kabupaten k ON k.provinsi_id = p.id
            LEFT JOIN kecamatan kc ON kc.kabupaten_id = k.id
            LEFT JOIN sekolah sck ON sck.kecamatan_id = kc.id
            LEFT JOIN kelas kl ON kl.sekolah_id = sck.id
            LEFT JOIN siswa s ON s.kelas_id = kl.id
            GROUP BY p.id, p.nama";
    $stmt = $conn->prepare($sql);
    break;

  case 'kabupaten':
    $sql = "SELECT k.id, k.nama, IFNULL(AVG(s.iq_score),0) AS rata_iq
            FROM kabupaten k
            LEFT JOIN kecamatan kc ON kc.kabupaten_id = k.id
            LEFT JOIN sekolah sck ON sck.kecamatan_id = kc.id
            LEFT JOIN kelas kl ON kl.sekolah_id = sck.id
            LEFT JOIN siswa s ON s.kelas_id = kl.id
            WHERE k.provinsi_id = ?
            GROUP BY k.id, k.nama";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    break;

  case 'kecamatan':
    $sql = "SELECT kc.id, kc.nama, IFNULL(AVG(s.iq_score),0) AS rata_iq
            FROM kecamatan kc
            LEFT JOIN sekolah sck ON sck.kecamatan_id = kc.id
            LEFT JOIN kelas kl ON kl.sekolah_id = sck.id
            LEFT JOIN siswa s ON s.kelas_id = kl.id
            WHERE kc.kabupaten_id = ?
            GROUP BY kc.id, kc.nama";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    break;

  case 'sekolah':
    $sql = "SELECT sck.id, sck.nama, IFNULL(AVG(s.iq_score),0) AS rata_iq
            FROM sekolah sck
            LEFT JOIN kelas kl ON kl.sekolah_id = sck.id
            LEFT JOIN siswa s ON s.kelas_id = kl.id
            WHERE sck.kecamatan_id = ?
            GROUP BY sck.id, sck.nama";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    break;

  case 'kelas':
    $sql = "SELECT kl.id, kl.nama, IFNULL(AVG(s.iq_score),0) AS rata_iq
            FROM kelas kl
            LEFT JOIN siswa s ON s.kelas_id = kl.id
            WHERE kl.sekolah_id = ?
            GROUP BY kl.id, kl.nama";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    break;

  default:
    echo json_encode([]);
    exit;
}

$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) { $data[] = $row; }
echo json_encode($data);
?>
