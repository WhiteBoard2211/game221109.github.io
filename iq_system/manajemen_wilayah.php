<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen Wilayah</title>
  <link rel="stylesheet" href="style_modern.css">
  <script>
    function showTab(tabId) {
      // sembunyikan semua tab
      document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
      document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));

      // tampilkan tab aktif
      document.getElementById(tabId).style.display = 'block';
      document.querySelector(`[data-tab="${tabId}"]`).classList.add('active');

      // simpan tab aktif ke localStorage
      localStorage.setItem('activeTab', tabId);
    }

    // tampilkan tab terakhir yg dipilih
    document.addEventListener("DOMContentLoaded", () => {
      const lastTab = localStorage.getItem('activeTab') || 'provinsi';
      showTab(lastTab);
    });

    // edit data
    function editData(tipe, id, nama) {
      const newName = prompt(`Edit nama ${tipe}:`, nama);
      if (newName && newName.trim() !== '') {
        const currentTab = localStorage.getItem('activeTab') || 'provinsi';
        window.location.href = `proses_wilayah.php?aksi=edit&tipe=${tipe}&id=${id}&nama=${encodeURIComponent(newName)}&tab=${currentTab}`;
      }
    }

    // hapus data
    function deleteData(tipe, id) {
      if (confirm(`Yakin ingin menghapus data ${tipe} ini?`)) {
        const currentTab = localStorage.getItem('activeTab') || 'provinsi';
        window.location.href = `proses_wilayah.php?aksi=hapus&tipe=${tipe}&id=${id}&tab=${currentTab}`;
      }
    }
  </script>
</head>
<body>
  <div class="navbar">
    <div> Manajemen Wilayah</div>
    <div>
      <a href="index.php">Dashboard</a>
      <a href="manajemen_wilayah.php">Wilayah</a>
      <a href="tambah_siswa.php">Tambah Siswa</a>
    </div>
  </div>

  <div class="card">
    <h1>Manajemen Wilayah</h1>

    <!-- 🔹 Tab Navigation -->
    <div class="tab-container">
      <button class="tab-button" data-tab="provinsi" onclick="showTab('provinsi')">Provinsi</button>
      <button class="tab-button" data-tab="kabupaten" onclick="showTab('kabupaten')">Kabupaten</button>
      <button class="tab-button" data-tab="kecamatan" onclick="showTab('kecamatan')">Kecamatan</button>
      <button class="tab-button" data-tab="sekolah" onclick="showTab('sekolah')">Sekolah</button>
      <button class="tab-button" data-tab="kelas" onclick="showTab('kelas')">Kelas</button>
    </div>

    <!-- =================== PROVINSI =================== -->
    <div id="provinsi" class="tab-content">
      <h2>Tambah Provinsi</h2>
      <form method="post" action="proses_wilayah.php">
        <input type="hidden" name="tipe" value="provinsi">
        <input type="hidden" name="tab" value="provinsi">
        <input type="text" name="nama" placeholder="Nama Provinsi" required>
        <input type="submit" value="Tambah Provinsi">
      </form>

      <table>
        <tr><th>ID</th><th>Nama Provinsi</th><th class="aksi-col">Aksi</th></tr>
        <?php
          $q = mysqli_query($conn, "SELECT * FROM provinsi ORDER BY id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['nama']}</td>
                    <td class='aksi-col'>
                      <button onclick=\"editData('provinsi', {$r['id']}, '{$r['nama']}')\">✏️</button>
                      <button onclick=\"deleteData('provinsi', {$r['id']})\">🗑️</button>
                    </td>
                  </tr>";
          }
        ?>
      </table>
    </div>

    <!-- =================== KABUPATEN =================== -->
    <div id="kabupaten" class="tab-content" style="display:none;">
      <h2>Tambah Kabupaten</h2>
      <form method="post" action="proses_wilayah.php">
        <input type="hidden" name="tipe" value="kabupaten">
        <input type="hidden" name="tab" value="kabupaten">
        <select name="provinsi_id" required>
          <option value="">--Pilih Provinsi--</option>
          <?php
            $p = mysqli_query($conn, "SELECT * FROM provinsi");
            while ($r = mysqli_fetch_assoc($p)) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
          ?>
        </select>
        <input type="text" name="nama" placeholder="Nama Kabupaten" required>
        <input type="submit" value="Tambah Kabupaten">
      </form>

      <table>
        <tr><th>ID</th><th>Provinsi</th><th>Nama Kabupaten</th><th class="aksi-col">Aksi</th></tr>
        <?php
          $q = mysqli_query($conn, "SELECT k.*, p.nama AS provinsi FROM kabupaten k JOIN provinsi p ON p.id=k.provinsi_id ORDER BY k.id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['provinsi']}</td>
                    <td>{$r['nama']}</td>
                    <td class='aksi-col'>
                      <button onclick=\"editData('kabupaten', {$r['id']}, '{$r['nama']}')\">✏️</button>
                      <button onclick=\"deleteData('kabupaten', {$r['id']})\">🗑️</button>
                    </td>
                  </tr>";
          }
        ?>
      </table>
    </div>

    <!-- =================== KECAMATAN =================== -->
    <div id="kecamatan" class="tab-content" style="display:none;">
      <h2>Tambah Kecamatan</h2>
      <form method="post" action="proses_wilayah.php">
        <input type="hidden" name="tipe" value="kecamatan">
        <input type="hidden" name="tab" value="kecamatan">
        <select name="kabupaten_id" required>
          <option value="">--Pilih Kabupaten--</option>
          <?php
            $k = mysqli_query($conn, "SELECT * FROM kabupaten");
            while ($r = mysqli_fetch_assoc($k)) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
          ?>
        </select>
        <input type="text" name="nama" placeholder="Nama Kecamatan" required>
        <input type="submit" value="Tambah Kecamatan">
      </form>

      <table>
        <tr><th>ID</th><th>Kabupaten</th><th>Nama Kecamatan</th><th class="aksi-col">Aksi</th></tr>
        <?php
          $q = mysqli_query($conn, "SELECT kc.*, k.nama AS kabupaten FROM kecamatan kc JOIN kabupaten k ON k.id=kc.kabupaten_id ORDER BY kc.id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['kabupaten']}</td>
                    <td>{$r['nama']}</td>
                    <td class='aksi-col'>
                      <button onclick=\"editData('kecamatan', {$r['id']}, '{$r['nama']}')\">✏️</button>
                      <button onclick=\"deleteData('kecamatan', {$r['id']})\">🗑️</button>
                    </td>
                  </tr>";
          }
        ?>
      </table>
    </div>

    <!-- =================== SEKOLAH =================== -->
    <div id="sekolah" class="tab-content" style="display:none;">
      <h2>Tambah Sekolah</h2>
      <form method="post" action="proses_wilayah.php">
        <input type="hidden" name="tipe" value="sekolah">
        <input type="hidden" name="tab" value="sekolah">
        <select name="kecamatan_id" required>
          <option value="">--Pilih Kecamatan--</option>
          <?php
            $kc = mysqli_query($conn, "SELECT * FROM kecamatan");
            while ($r = mysqli_fetch_assoc($kc)) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
          ?>
        </select>
        <input type="text" name="nama" placeholder="Nama Sekolah" required>
        <input type="submit" value="Tambah Sekolah">
      </form>

      <table>
        <tr><th>ID</th><th>Kecamatan</th><th>Nama Sekolah</th><th class="aksi-col">Aksi</th></tr>
        <?php
          $q = mysqli_query($conn, "SELECT s.*, kc.nama AS kecamatan FROM sekolah s JOIN kecamatan kc ON kc.id=s.kecamatan_id ORDER BY s.id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['kecamatan']}</td>
                    <td>{$r['nama']}</td>
                    <td class='aksi-col'>
                      <button onclick=\"editData('sekolah', {$r['id']}, '{$r['nama']}')\">✏️</button>
                      <button onclick=\"deleteData('sekolah', {$r['id']})\">🗑️</button>
                    </td>
                  </tr>";
          }
        ?>
      </table>
    </div>

    <!-- =================== KELAS =================== -->
    <div id="kelas" class="tab-content" style="display:none;">
      <h2>Tambah Kelas</h2>
      <form method="post" action="proses_wilayah.php">
        <input type="hidden" name="tipe" value="kelas">
        <input type="hidden" name="tab" value="kelas">
        <select name="sekolah_id" required>
          <option value="">--Pilih Sekolah--</option>
          <?php
            $s = mysqli_query($conn, "SELECT * FROM sekolah");
            while ($r = mysqli_fetch_assoc($s)) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
          ?>
        </select>
        <input type="text" name="nama" placeholder="Nama Kelas" required>
        <input type="submit" value="Tambah Kelas">
      </form>

      <table>
        <tr><th>ID</th><th>Sekolah</th><th>Nama Kelas</th><th class="aksi-col">Aksi</th></tr>
        <?php
          $q = mysqli_query($conn, "SELECT kl.*, s.nama AS sekolah FROM kelas kl JOIN sekolah s ON s.id=kl.sekolah_id ORDER BY kl.id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['sekolah']}</td>
                    <td>{$r['nama']}</td>
                    <td class='aksi-col'>
                      <button onclick=\"editData('kelas', {$r['id']}, '{$r['nama']}')\">✏️</button>
                      <button onclick=\"deleteData('kelas', {$r['id']})\">🗑️</button>
                    </td>
                  </tr>";
          }
        ?>
      </table>
    </div>
  </div>
  
</body>
</html>
