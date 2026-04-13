<?php
session_start();

// Cek login
if(!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit;
}

// Logout
if(isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(to right, #4facfe, #00f2fe);
  font-family: 'Segoe UI', sans-serif;
  overflow-x: hidden;
}

/* Card */
.card {
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Sidebar */
.sidebar {
  height: 100vh;
  background: #1e1e2f;
  color: white;
  padding: 20px;
}

.sidebar a {
  color: white;
  display: block;
  margin: 15px 0;
  text-decoration: none;
  cursor: pointer;
}

.sidebar a:hover {
  color: #00f2fe;
}

/* 🎉 CONFETTI */
.confetti {
  position: fixed;
  width: 10px;
  height: 10px;
  top: -10px;
  animation: fall linear forwards;
  z-index: 999;
}

@keyframes fall {
  to {
    transform: translateY(100vh) rotate(360deg);
    opacity: 0;
  }
}

/* 🌫️ SMOKE */
.smoke {
  position: fixed;
  bottom: -50px;
  width: 20px;
  height: 20px;
  background: rgba(255,255,255,0.3);
  border-radius: 50%;
  animation: smokeUp 8s infinite ease-in;
  z-index: 0;
}

@keyframes smokeUp {
  0% { transform: translateY(0) scale(0.5); opacity: 0; }
  50% { opacity: 0.6; }
  100% { transform: translateY(-800px) scale(1.5); opacity: 0; }
}

/* Animasi teks */
.animate-text {
  animation: zoomIn 1s ease;
}

@keyframes zoomIn {
  from { transform: scale(0.5); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>
</head>

<body>

<!-- 🎉 Confetti -->
<div id="confetti-container"></div>

<!-- 🌫️ Smoke -->
<div class="smoke" style="left:10%"></div>
<div class="smoke" style="left:30%"></div>
<div class="smoke" style="left:50%"></div>
<div class="smoke" style="left:70%"></div>
<div class="smoke" style="left:90%"></div>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <h4>🎓 Dashboard</h4>
      <p>👤 <?= htmlspecialchars($_SESSION["username"]); ?></p>

      <a onclick="showPage('home')">Home</a>
      <a onclick="showPage('mahasiswa')">Data Mahasiswa</a>

      <form method="POST" class="mt-4">
        <button class="btn btn-danger w-100" name="logout">Logout</button>
      </form>
    </div>

    <!-- Content -->
    <div class="col-md-10 p-4">

      <!-- HOME -->
      <div id="homePage">
        <h2 class="text-white animate-text">Selamat Datang di Dashboard</h2>
      </div>

      <!-- DATA MAHASISWA -->
      <div id="mahasiswaPage" style="display:none;">
        <h2 class="mb-3 text-white">Data Mahasiswa</h2>

        <div class="card p-3 mb-3">
          <input type="hidden" id="editIndex">
          <div class="row">
            <div class="col-md-4"><input type="text" id="nama" class="form-control" placeholder="Nama"></div>
            <div class="col-md-4"><input type="text" id="nim" class="form-control" placeholder="NIM"></div>
            <div class="col-md-4"><input type="text" id="jurusan" class="form-control" placeholder="Jurusan"></div>
          </div>
          <button class="btn btn-primary mt-3" onclick="simpanData()">Simpan</button>
        </div>

        <div class="card p-3">
          <table class="table">
            <thead>
              <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="tabelMahasiswa"></tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
let dataMahasiswa = [];

// Navigasi
function showPage(page) {
  document.getElementById('homePage').style.display = 'none';
  document.getElementById('mahasiswaPage').style.display = 'none';
  document.getElementById(page + 'Page').style.display = 'block';
}

// CRUD
function simpanData() {
  let nama = document.getElementById('nama').value;
  let nim = document.getElementById('nim').value;
  let jurusan = document.getElementById('jurusan').value;
  let index = document.getElementById('editIndex').value;

  if(nama === '' || nim === '' || jurusan === '') {
    alert('Semua field harus diisi!');
    return;
  }

  if (index === '') {
    dataMahasiswa.push({ nama, nim, jurusan });
  } else {
    dataMahasiswa[index] = { nama, nim, jurusan };
    document.getElementById('editIndex').value = '';
  }

  renderTable();
  document.getElementById('nama').value = '';
  document.getElementById('nim').value = '';
  document.getElementById('jurusan').value = '';
}

function renderTable() {
  let table = document.getElementById('tabelMahasiswa');
  table.innerHTML = '';

  dataMahasiswa.forEach((mhs, index) => {
    table.innerHTML += `
      <tr>
        <td>${mhs.nama}</td>
        <td>${mhs.nim}</td>
        <td>${mhs.jurusan}</td>
        <td>
          <button class="btn btn-warning btn-sm" onclick="editData(${index})">Edit</button>
          <button class="btn btn-danger btn-sm" onclick="hapusData(${index})">Hapus</button>
        </td>
      </tr>
    `;
  });
}

function editData(index) {
  let mhs = dataMahasiswa[index];
  document.getElementById('nama').value = mhs.nama;
  document.getElementById('nim').value = mhs.nim;
  document.getElementById('jurusan').value = mhs.jurusan;
  document.getElementById('editIndex').value = index;
}

function hapusData(index) {
  if(confirm('Yakin ingin menghapus?')) {
    dataMahasiswa.splice(index, 1);
    renderTable();
  }
}

// 🎉 Confetti hanya SEKALI saat load
window.onload = function() {
  const container = document.getElementById("confetti-container");

  for (let i = 0; i < 80; i++) {
    let confetti = document.createElement("div");
    confetti.classList.add("confetti");

    confetti.style.left = Math.random() * 100 + "vw";
    confetti.style.backgroundColor =
      ["red", "yellow", "blue", "green", "pink", "orange"][Math.floor(Math.random() * 6)];

    confetti.style.animationDuration = (Math.random() * 3 + 2) + "s";

    container.appendChild(confetti);

    setTimeout(() => {
      confetti.remove();
    }, 5000);
  }
};
</script>

</body>
</html>