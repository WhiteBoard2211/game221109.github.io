<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>IQ System Dashboard</title>
  <link rel="stylesheet" href="style_modern.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="main.js"></script>
</head>
<body>
  <div class="navbar">
    <div>IQ System Dashboard</div>
    <div>
      <a href="index.php">Dashboard</a>
      <a href="manajemen_wilayah.php">Wilayah</a>
      <a href="tambah_siswa.php">Tambah Siswa</a>
    </div>
  </div>

  <div class="card">
    <h1>Data Rata-Rata IQ</h1>
    <canvas id="iqChart"></canvas>

    <!-- 🔹 Tambahkan tombol back -->
    <div id="backButtonContainer" style="text-align:center; margin-bottom:15px; display:none;">
      <button id="backButton" class="back-btn">← Kembali</button>
    </div>

    <div id="hierarchyContainer"></div>
  </div>
</body>
</html>
