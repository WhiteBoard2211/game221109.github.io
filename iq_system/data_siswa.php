<?php
include 'koneksi.php';
include 'csrf.php';

$kelas_id = isset($_GET['kelas_id']) ? intval($_GET['kelas_id']) : 0;

// Ambil data kelas dan sekolah
$kelas_query = mysqli_query($conn, "
    SELECT kelas.nama AS nama_kelas, sekolah.nama AS nama_sekolah
    FROM kelas
    JOIN sekolah ON kelas.sekolah_id = sekolah.id
    WHERE kelas.id = $kelas_id
");
$kelas = mysqli_fetch_assoc($kelas_query);
$kelas_nama = $kelas ? $kelas['nama_kelas'] : '-';
$sekolah_nama = $kelas ? $kelas['nama_sekolah'] : '-';

// Ambil data siswa + join untuk keamanan ke kelas
$siswa_query = mysqli_query($conn, "
    SELECT siswa.*, kelas.nama AS nama_kelas, sekolah.nama AS nama_sekolah
    FROM siswa
    JOIN kelas ON siswa.kelas_id = kelas.id
    JOIN sekolah ON kelas.sekolah_id = sekolah.id
    WHERE siswa.kelas_id = $kelas_id
    ORDER BY siswa.id ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa - <?php echo htmlspecialchars($kelas_nama); ?></title>
  <link rel="stylesheet" href="style_modern.css">
  <script src="main.js"></script>
</head>
<body>

<div class="navbar">
  <div><strong>IQ System</strong></div>
  <div>
    <a href="index.php">Dashboard</a>
    <a href="manajemen_wilayah.php">Wilayah</a>
    <a href="tambah_siswa.php">Tambah Siswa</a>
  </div>
</div>

<div class="card">
  <h1 style="text-align:center;">
    <?php echo htmlspecialchars($sekolah_nama); ?> <br>
    Daftar Siswa Kelas <?php echo htmlspecialchars($kelas_nama); ?>
  </h1>

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
  <button onclick="window.history.back()" class="back-btn">← Kembali</button>

  <div style="display:flex; gap:8px; align-items:center;">
    <button id="hapusSemuaBtn" class="delete-all-btn" style="display:none; background-color:#d32f2f; color:white;" 
      onclick="hapusSemua(<?php echo $kelas_id; ?>)">🗑 Hapus Semua</button>
    <button id="editToggle" class="back-btn" onclick="toggleEditMode()">✎ Edit</button>
  </div>
</div>


  <table>
    <thead>
      <tr>
        <th style="width:40px;">No</th>
        <th>Nama</th>
        <th>Nama Sekolah</th>
        <th>Kelas</th>
        <th>Skor IQ</th>
        <th>Gaya Belajar 1</th>
        <th>Gaya Belajar 2</th>
        <th class="aksi-col" style="display:none;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = mysqli_fetch_assoc($siswa_query)) {
          $csrf = urlencode($_SESSION['csrf_token'] ?? '');

          echo "
          <tr>
            <td>{$no}</td>

            <!-- Kolom Nama (editable) -->
            <td>
              <span class='data-view'>" . htmlspecialchars($row['nama']) . "</span>
              <input class='data-edit' type='text' name='nama' value='" . htmlspecialchars($row['nama']) . "' style='display:none; width:95%;'>
            </td>

            <!-- Kolom Sekolah (readonly) -->
            <td><span>" . htmlspecialchars($row['nama_sekolah']) . "</span></td>

            <!-- Kolom Kelas (readonly) -->
            <td><span>" . htmlspecialchars($row['nama_kelas']) . "</span></td>

            <!-- Kolom IQ (editable) -->
            <td>
              <span class='data-view'>" . htmlspecialchars($row['iq_score']) . "</span>
              <input class='data-edit' type='number' name='iq_score' value='" . htmlspecialchars($row['iq_score']) . "' style='display:none; width:70px;'>
            </td>

            <!-- Kolom Gaya Belajar 1 (editable) -->
            <td>
              <span class='data-view'>" . htmlspecialchars($row['gaya_belajar_1'] ?? '-') . "</span>
              <input class='data-edit' type='text' name='gaya_belajar_1' value='" . htmlspecialchars($row['gaya_belajar_1'] ?? '', ENT_QUOTES) . "' style='display:none; width:95%;'>
            </td>

            <!-- Kolom Gaya Belajar 2 (editable) -->
            <td>
              <span class='data-view'>" . htmlspecialchars($row['gaya_belajar_2'] ?? '-') . "</span>
              <input class='data-edit' type='text' name='gaya_belajar_2' value='" . htmlspecialchars($row['gaya_belajar_2'] ?? '', ENT_QUOTES) . "' style='display:none; width:95%;'>
            </td>

            <!-- Tombol Aksi -->
            <td class='aksi-col' style='display:none;'>
              <form method='POST' action='proses_siswa.php' style='display:inline;'>
                <input type='hidden' name='id' value='{$row['id']}'>
                <input type='hidden' name='kelas_id' value='{$kelas_id}'>
                <input type='hidden' name='csrf_token' value='" . htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES) . "'>

                <input type='hidden' name='nama' class='nama-input' value='" . htmlspecialchars($row['nama'], ENT_QUOTES) . "'>
                <input type='hidden' name='iq_score' class='iq-input' value='" . htmlspecialchars($row['iq_score'], ENT_QUOTES) . "'>
                <input type='hidden' name='gaya_belajar_1' class='gb1-input' value='" . htmlspecialchars($row['gaya_belajar_1'] ?? '', ENT_QUOTES) . "'>
                <input type='hidden' name='gaya_belajar_2' class='gb2-input' value='" . htmlspecialchars($row['gaya_belajar_2'] ?? '', ENT_QUOTES) . "'>

                <button type='submit' name='aksi' value='update' class='save-btn'>Simpan</button>
              </form>

              <a href='proses_siswa.php?aksi=hapus&id={$row['id']}&kelas_id={$kelas_id}&csrf_token={$csrf}'
                 onclick=\"return confirm('Yakin ingin menghapus data ini?');\"
                 class='cancel-btn' style='background-color:#d32f2f; color:white;'>Hapus</a>
            </td>
          </tr>";
          $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<script>
// sinkronisasi input edit ke form hidden sebelum kirim
document.addEventListener('input', function(e) {
  if (e.target.classList.contains('data-edit')) {
    const tr = e.target.closest('tr');
    const namaInput = tr.querySelector('.nama-input');
    const iqInput = tr.querySelector('.iq-input');
    const gb1Input = tr.querySelector('.gb1-input');
    const gb2Input = tr.querySelector('.gb2-input');

    if (e.target.name === 'nama' && namaInput) namaInput.value = e.target.value;
    if (e.target.name === 'iq_score' && iqInput) iqInput.value = e.target.value;
    if (e.target.name === 'gaya_belajar_1' && gb1Input) gb1Input.value = e.target.value;
    if (e.target.name === 'gaya_belajar_2' && gb2Input) gb2Input.value = e.target.value;
  }
});

function hapusSemua(kelasId) {
  if (confirm("Yakin ingin menghapus semua data siswa di kelas ini?")) {
    const token = encodeURIComponent("<?php echo $_SESSION['csrf_token'] ?? ''; ?>");
    window.location.href = `proses_siswa.php?aksi=hapus_semua&kelas_id=${kelasId}&csrf_token=${token}`;
  }
}

</script>

</body>
</html>
