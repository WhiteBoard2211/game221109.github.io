<?php
include 'koneksi.php';
header('Content-Type: application/json');

$level = $_GET['level'] ?? 'provinsi';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($level) {
  case 'provinsi':
    $stmt = $conn->prepare("SELECT id, nama FROM provinsi ORDER BY nama");
    break;
  case 'kabupaten':
    $stmt = $conn->prepare("SELECT id, nama FROM kabupaten WHERE provinsi_id = ? ORDER BY nama");
    $stmt->bind_param("i", $id);
    break;
  case 'kecamatan':
    $stmt = $conn->prepare("SELECT id, nama FROM kecamatan WHERE kabupaten_id = ? ORDER BY nama");
    $stmt->bind_param("i", $id);
    break;
  case 'sekolah':
    $stmt = $conn->prepare("SELECT id, nama FROM sekolah WHERE kecamatan_id = ? ORDER BY nama");
    $stmt->bind_param("i", $id);
    break;
  case 'kelas':
    $stmt = $conn->prepare("SELECT id, nama FROM kelas WHERE sekolah_id = ? ORDER BY nama");
    $stmt->bind_param("i", $id);
    break;
  default:
    echo json_encode([]); exit;
}

$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) { $data[] = $row; }
echo json_encode($data);
