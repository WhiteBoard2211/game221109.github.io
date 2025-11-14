let currentLevel = "provinsi";
let currentId = null;
let chart;
let historyStack = []; // 🔹 untuk melacak hierarki yang sudah dibuka

document.addEventListener("DOMContentLoaded", () => {
    loadData("provinsi");
    setupBackButton();
});

function setupBackButton() {
    const backButton = document.getElementById("backButton");
    backButton.addEventListener("click", () => {
        if (historyStack.length > 0) {
            const prev = historyStack.pop(); // ambil langkah sebelumnya
            loadData(prev.level, prev.id);
        }
    });
}

function loadData(level, id = null) {
    fetch(`get_data.php?level=${level}${id ? "&id=" + id : ""}`)
        .then(res => res.json())
        .then(data => {
            currentLevel = level;
            currentId = id;
            updateChart(data, level);
            renderHierarchy(data, level);
            updateBackButton(); // 🔹 update tombol back tiap kali load data
        });
}

function updateBackButton() {
    const backContainer = document.getElementById("backButtonContainer");
    if (currentLevel === "provinsi") {
        backContainer.style.display = "none"; // level teratas → tidak muncul
    } else {
        backContainer.style.display = "block";
    }
}

function goDeeper(level, id) {
    // simpan posisi sebelum pindah
    historyStack.push({ level: currentLevel, id: currentId });

    switch (level) {
        case "provinsi": loadData("kabupaten", id); break;
        case "kabupaten": loadData("kecamatan", id); break;
        case "kecamatan": loadData("sekolah", id); break;
        case "sekolah": loadData("kelas", id); break;
        default:
            window.location.href = `data_siswa.php?kelas_id=${id}`;
            break;

    }
}

function updateChart(data, level) {
    const ctx = document.getElementById("iqChart");
    const labels = data.map(d => d.nama);
    const values = data.map(d => parseFloat(d.rata_iq).toFixed(2));

    if (chart) chart.destroy();

    chart = new Chart(ctx, {
    type: "bar",
    data: {
        labels,
        datasets: [{
            label: `Rata-rata IQ per ${capitalize(level)}`,
            data: values,
            borderWidth: 2,
            backgroundColor: "#2ECC71",
            borderColor: "#27AE60",
            hoverBackgroundColor: "#F1C40F",
            hoverBorderColor: "#F39C12"
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2, // rasio 2:1 biar melebar, tidak gepeng
 // 🔹 biar tinggi chart sesuai CSS
        plugins: {
            legend: {
                labels: { font: { size: 14 } }
            }
        },
        scales: {
            x: {
                ticks: { font: { size: 13 } }
            },
            y: {
                beginAtZero: true,
                ticks: { font: { size: 13 } }
            }
        },
        onClick: (e, elements) => {
            if (elements.length > 0) {
                const index = elements[0].index;
                const selected = data[index];
                goDeeper(level, selected.id);
            }
        }
    }
});

}

function renderHierarchy(data, level) {
    const container = document.getElementById("hierarchyContainer");
    container.innerHTML = "";

    data.forEach(item => {
        const div = document.createElement("div");
        div.className = "data-card";
        div.innerHTML = `
            <div class="info">
                <h3>${item.nama}</h3>
                <p>${capitalize(level)} | Rata-rata IQ:</p>
            </div>
            <div class="value">${parseFloat(item.rata_iq).toFixed(2)}</div>
        `;
        div.onclick = () => goDeeper(level, item.id);
        container.appendChild(div);
    });
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function deleteData(tipe, id) {
  if (confirm(`Yakin ingin menghapus data ${tipe} ini?`)) {
    const currentTab = localStorage.getItem('activeTab') || 'provinsi';
    const isEditing = document.querySelector("table")?.classList.contains("editing");
    const editParam = isEditing ? "&edit=1" : "";
    window.location.href = `proses_wilayah.php?aksi=hapus&tipe=${encodeURIComponent(tipe)}&id=${encodeURIComponent(id)}&tab=${encodeURIComponent(currentTab)}${editParam}`;
  }
}

// === Tambahan untuk mode edit di halaman data_siswa ===
function toggleEditMode() {
  const table = document.querySelector("table");
  if (!table) return;

  const editButton = document.getElementById("editToggle");
  const isEditing = table.classList.toggle("editing");

  const dataView = table.querySelectorAll(".data-view");
  const dataEdit = table.querySelectorAll(".data-edit");
  const aksiCol = table.querySelectorAll(".aksi-col");

  // tampilkan/ sembunyikan elemen edit vs view
  dataView.forEach(el => el.style.display = isEditing ? "none" : "");
  dataEdit.forEach(el => el.style.display = isEditing ? "" : "none");
  aksiCol.forEach(el => el.style.display = isEditing ? "" : "none");

  // 🔹 Tambahan: sembunyikan kolom Nama Sekolah & Kelas saat mode edit
  const sekolahCols = table.querySelectorAll("td:nth-child(3), th:nth-child(3)");
  const kelasCols   = table.querySelectorAll("td:nth-child(4), th:nth-child(4)");

  sekolahCols.forEach(el => el.style.display = isEditing ? "none" : "");
  kelasCols.forEach(el => el.style.display = isEditing ? "none" : "");

  // ubah teks tombol
  if (editButton) {
    editButton.textContent = isEditing ? "✔ Selesai" : "✎ Edit";
  }

  // tampilkan atau sembunyikan tombol hapus semua
    const hapusSemuaBtn = document.getElementById("hapusSemuaBtn");
    if (hapusSemuaBtn) {
    hapusSemuaBtn.style.display = isEditing ? "inline-block" : "none";
}

function toggleEditMode() {
  const table = document.querySelector("table");
  if (!table) return;

  const editButton = document.getElementById("editToggle");
  const hapusSemuaBtn = document.getElementById("hapusSemuaBtn");
  const isEditing = table.classList.toggle("editing");

  const dataView = table.querySelectorAll(".data-view");
  const dataEdit = table.querySelectorAll(".data-edit");
  const aksiCol = table.querySelectorAll(".aksi-col");

  // tampilkan/ sembunyikan elemen edit vs view
  dataView.forEach(el => el.style.display = isEditing ? "none" : "");
  dataEdit.forEach(el => el.style.display = isEditing ? "" : "none");
  aksiCol.forEach(el => el.style.display = isEditing ? "" : "none");

  // sembunyikan kolom sekolah & kelas saat edit
  const sekolahCols = table.querySelectorAll("td:nth-child(3), th:nth-child(3)");
  const kelasCols   = table.querySelectorAll("td:nth-child(4), th:nth-child(4)");
  sekolahCols.forEach(el => el.style.display = isEditing ? "none" : "");
  kelasCols.forEach(el => el.style.display = isEditing ? "none" : "");

  // ubah teks tombol
  editButton.textContent = isEditing ? "✔ Selesai" : "✎ Edit";

  // tampilkan atau sembunyikan tombol hapus semua
  if (hapusSemuaBtn) hapusSemuaBtn.style.display = isEditing ? "inline-block" : "none";
}



document.addEventListener("DOMContentLoaded", () => {
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get("edit") === "1") {
    const table = document.querySelector("table");
    if (table && !table.classList.contains("editing")) {
      toggleEditMode();
    }
  }
});
}
