<?php
include 'koneksi.php';
include 'csrf.php';
$token = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Siswa</title>
  <link rel="stylesheet" href="style_modern.css">
  <style>
    .hidden { display: none; }
    .switch-btn {
      margin-top: 15px;
      background-color: #1976d2;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      width: 150px;
      margin-top: -1px;
    }
    .switch-btn:hover { background-color: #0277bd; }
  </style>
  <script>
    function toggleMode() {
      const manual = document.getElementById("manualForm");
      const otomatis = document.getElementById("autoForm");
      const toggleBtn = document.getElementById("modeToggle");

      const isManual = manual.style.display !== "none";
      manual.style.display = isManual ? "none" : "block";
      otomatis.style.display = isManual ? "block" : "none";
      toggleBtn.textContent = isManual ? "Tambah Manual" : "Import Data";
    }
  </script>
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
  <h2 style="text-align:center;">Tambah Data Siswa</h2>

  <!-- Form Tambah Manual -->
  <form id="manualForm" method="POST" action="proses_input.php">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">

    <label>Nama Siswa:</label>
    <input type="text" name="nama" required>

    <label>Skor IQ:</label>
    <input type="number" name="iq_score" min="1" required>

    <label>Gaya Belajar 1:</label>
    <input type="text" name="gaya_belajar_1" required>

    <label>Gaya Belajar 2:</label>
    <input type="text" name="gaya_belajar_2" required>

    <label>Kelas:</label>
    <select name="kelas_id" required>
      <option value="">-- Pilih Kelas --</option>
      <?php
      $query = "SELECT id, nama FROM kelas ORDER BY nama ASC";
      $result = mysqli_query($conn, $query);
      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<option value='{$row['id']}'>{$row['nama']}</option>";
          }
      } else {
          echo "<option value=''>Tidak ada data kelas</option>";
      }
      ?>
    </select>

    <div style="text-align:center; margin-top:12px;">
      <input type="submit" name="submit" value="Tambahkan" class="save-btn">
    </div>
  </form>

  <!-- Form Tambah Otomatis -->
  <form id="autoForm" class="hidden" method="POST" action="proses_upload_excel.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">

    <label>Pilih Kelas:</label>
    <select name="kelas_id" required>
      <option value="">-- Pilih Kelas --</option>
      <?php
      $query = "SELECT id, nama FROM kelas ORDER BY nama ASC";
      $result = mysqli_query($conn, $query);
      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<option value='{$row['id']}'>{$row['nama']}</option>";
          }
      } else {
          echo "<option value=''>Tidak ada data kelas</option>";
      }
      ?>
    </select>

    <label>Upload File Excel (.xlsx):</label>
    <input type="file" name="excel_file" accept=".xlsx" required>

    <div style="text-align:center; margin-top:12px;">
      <input type="submit" value="Import" class="save-btn">
    </div>
  </form>

  <!-- Tombol Toggle Mode -->
  <div style="text-align:center;">
    <button id="modeToggle" class="switch-btn" type="button" onclick="toggleMode()">Import Data</button>
  </div>
</div>

</body>
</html>
