<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — Kantin Ada</title>

<style>
:root {
  --red: #EE3535;
  --orange: #FA8E3C;
  --yellow: #FBB13C;
  --bg: #fffaf5;
  --text: #333;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', sans-serif;
}

body {
  background: var(--bg);
}

header {
  background: linear-gradient(90deg, var(--red), var(--orange));
  color: white;
  height: 60px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 25px;
  position: fixed;
  width: 100%;
  top: 0;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

header span {
  font-weight: bold;
}

.wrapper {
  display: flex;
  margin-top: 60px;
}

aside {
  width: 220px;
  height: calc(100vh - 60px);
  background: white;
  border-right: 1px solid #eee;
  position: fixed;
}

aside nav a {
  display: block;
  padding: 15px 20px;
  color: var(--text);
  text-decoration: none;
  transition: 0.3s;
  border-left: 4px solid transparent;
}

aside nav a:hover {
  background: #fff3e6;
  border-left: 4px solid var(--orange);
}

aside nav a.active {
  background: #ffe0cc;
  border-left: 4px solid var(--red);
  font-weight: bold;
}

main {
  margin-left: 220px;
  padding: 30px;
  width: 100%;
}

h1 {
  margin-bottom: 10px;
}

p {
  margin-bottom: 20px;
  color: #666;
}

.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  gap: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  transition: 0.3s;
  cursor: pointer;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card-icon {
  font-size: 25px;
  padding: 12px;
  border-radius: 10px;
  color: white;
}

.user { background: var(--red); }
.transaksi { background: var(--orange); }
.uang { background: var(--yellow); }
.status { background: #27ae60; }

.card-info {
  display: flex;
  flex-direction: column;
}

.card-label {
  font-size: 13px;
  color: #777;
}

.card-value {
  font-size: 18px;
  font-weight: bold;
}


.table-box {
  margin-top: 30px;
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 5px 10px rgba(0,0,0,0.05);
}

table {
  width: 100%;
  border-collapse: collapse;
}

table th, table td {
  padding: 10px;
  text-align: left;
}

table th {
  background: var(--orange);
  color: white;
}

table tr:nth-child(even) {
  background: #fff3e6;
}


.page { display: none; }
.page.active { display: block; }


.badge {
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}
.badge.green { background: #d5f5e3; color: #1e8449; }
.badge.red   { background: #fde8e8; color: #c0392b; }
.badge.orange { background: #fde8d8; color: #e67e22; }


.btn {
  padding: 7px 14px;
  border: none;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}
.btn-orange { background: var(--orange); color: white; }
.btn-red    { background: var(--red);    color: white; }
.btn-green  { background: #27ae60;       color: white; }
.btn-gray   { background: #bbb;          color: white; }
.btn:hover  { opacity: 0.85; }


.toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}


.form-box {
  background: white;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.07);
  margin-bottom: 24px;
}

.form-box h3 {
  margin-bottom: 16px;
  color: var(--red);
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 14px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  font-size: 13px;
  font-weight: 600;
  color: #555;
}

.form-group input,
.form-group select {
  padding: 9px 12px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 13px;
  outline: none;
  transition: 0.2s;
}

.form-group input:focus,
.form-group select:focus {
  border-color: var(--orange);
}

.monitor-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
}

.jam-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.07);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.jam-card .hari {
  font-weight: 700;
  font-size: 15px;
  color: #333;
  width: 100px;
}

.jam-card input[type="time"] {
  padding: 7px 10px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 13px;
  outline: none;
}

.jam-card input[type="time"]:focus {
  border-color: var(--orange);
}

.toggle {
  width: 42px;
  height: 24px;
  background: #ddd;
  border-radius: 20px;
  position: relative;
  cursor: pointer;
  transition: 0.3s;
}

.toggle.on { background: #27ae60; }

.toggle::after {
  content: '';
  position: absolute;
  width: 18px;
  height: 18px;
  background: white;
  border-radius: 50%;
  top: 3px;
  left: 3px;
  transition: 0.3s;
}

.toggle.on::after { left: 21px; }


.monitor-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 28px;
}

.monitor-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  box-shadow: 0 5px 15px rgba(0,0,0,0.07);
}

.monitor-card .big {
  font-size: 32px;
  font-weight: 800;
  color: var(--red);
}

.monitor-card .label {
  font-size: 13px;
  color: #888;
  margin-top: 4px;
}


.filter-bar {
  background: white;
  padding: 16px 20px;
  border-radius: 12px;
  display: flex;
  gap: 12px;
  align-items: center;
  margin-bottom: 20px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.06);
  flex-wrap: wrap;
}

.filter-bar label {
  font-size: 13px;
  font-weight: 600;
  color: #555;
}

.filter-bar input[type="date"] {
  padding: 7px 12px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 13px;
  outline: none;
}

.total-bar {
  background: linear-gradient(90deg, var(--red), var(--orange));
  color: white;
  padding: 16px 20px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.total-bar span { font-size: 14px; }
.total-bar strong { font-size: 20px; }

</style>
</head>

<body>

<header>
  <span>🍽️ E-Kantin</span>
  <span>Admin</span>
</header>

<div class="wrapper">

<aside>
  <nav>
    <a href="#" class="active" data-page="dashboard">Dashboard</a>
    <a href="#" data-page="user">Kelola User</a>
    <a href="#" data-page="monitoring">Monitoring</a>
    <a href="#" data-page="jam">Jam Operasional</a>
    <a href="#" data-page="laporan">Laporan</a>
  </nav>
</aside>

<main>
  <h1>Dashboard</h1>
  <p>Ringkasan aktivitas hari ini</p>

  <div class="cards">
    
    <div class="card">
      <div class="card-icon user">👥</div>
      <div class="card-info">
        <span class="card-label">Total User</span>
        <span class="card-value">128</span>
      </div>
    </div>

    <div class="card">
      <div class="card-icon transaksi">🛒</div>
      <div class="card-info">
        <span class="card-label">Transaksi</span>
        <span class="card-value">34</span>
      </div>
    </div>

    <div class="card">
      <div class="card-icon uang">💰</div>
      <div class="card-info">
        <span class="card-label">Pendapatan</span>
        <span class="card-value">Rp 820.000</span>
      </div>
    </div>

    <div class="card">
      <div class="card-icon status">📡</div>
      <div class="card-info">
        <span class="card-label">Status</span>
        <span class="card-value">Buka</span>
      </div>
    </div>

  </div>

  
  <div class="table-box">
    <h3>Transaksi Terbaru</h3>
    <table>
      <tr>
        <th>Nama</th>
        <th>Menu</th>
        <th>Total</th>
      </tr>
      <tr>
        <td>Andi</td>
        <td>Nasi Goreng</td>
        <td>Rp 15.000</td>
      </tr>
      <tr>
        <td>Siti</td>
        <td>Es Teh</td>
        <td>Rp 5.000</td>
      </tr>
    </table>
  </div>

  <div id="page-user" class="page">
    <h1>👥 Kelola User</h1>
    <p>Manajemen pengguna sistem kantin</p>

    <div class="form-box">
      <h3>➕ Tambah User Baru</h3>
      <div class="form-grid">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" placeholder="Masukkan nama...">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" placeholder="email@contoh.com">
        </div>
        <div class="form-group">
          <label>Role</label>
          <select>
            <option>Pembeli</option>
            <option>Guru</option>
            <option>Kasir</option>
            <option>Admin</option>
          </select>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" placeholder="••••••••">
        </div>
      </div>
      <br>
      <button class="btn btn-orange">Simpan User</button>
    </div>

    <div class="table-box">
      <div class="toolbar">
        <h3>Daftar User</h3>
        <input type="text" placeholder="🔍 Cari user..." style="padding:7px 12px;border:1px solid #ddd;border-radius:8px;font-size:13px;outline:none;">
      </div>
      <table>
        <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
        <tr>
          <td>1</td><td>Budi Santoso</td><td>budi@mail.com</td><td>Pembeli</td>
          <td><span class="badge green">Aktif</span></td>
          <td><button class="btn btn-orange">Edit</button> <button class="btn btn-red">Hapus</button></td>
        </tr>
        <tr>
          <td>2</td><td>Siti Rahayu</td><td>siti@mail.com</td><td>Kasir</td>
          <td><span class="badge green">Aktif</span></td>
          <td><button class="btn btn-orange">Edit</button> <button class="btn btn-red">Hapus</button></td>
        </tr>
        <tr>
          <td>3</td><td>Andi Wijaya</td><td>andi@mail.com</td><td>Pembeli</td>
          <td><span class="badge red">Nonaktif</span></td>
          <td><button class="btn btn-orange">Edit</button> <button class="btn btn-red">Hapus</button></td>
        </tr>
        <tr>
          <td>4</td><td>Dewi Lestari</td><td>dewi@mail.com</td><td>Admin</td>
          <td><span class="badge green">Aktif</span></td>
          <td><button class="btn btn-orange">Edit</button> <button class="btn btn-red">Hapus</button></td>
        </tr>
      </table>
    </div>
  </div>

  <div id="page-monitoring" class="page">
    <h1>📡 Monitoring</h1>
    <p>Pantau aktivitas kantin secara langsung</p>

    <div class="monitor-grid">
      <div class="monitor-card">
        <div class="big">34</div>
        <div class="label">Transaksi Hari Ini</div>
      </div>
      <div class="monitor-card">
        <div class="big" style="color:var(--orange)">12</div>
        <div class="label">Antrian Aktif</div>
      </div>
      <div class="monitor-card">
        <div class="big" style="color:#27ae60">Buka</div>
        <div class="label">Status Kantin</div>
      </div>
      <div class="monitor-card">
        <div class="big" style="color:#8e44ad">Rp 820rb</div>
        <div class="label">Total Pendapatan</div>
      </div>
    </div>

    <div class="table-box">
      <h3>Aktivitas Transaksi Berjalan</h3>
      <table>
        <tr><th>Waktu</th><th>Nama</th><th>Menu</th><th>Total</th><th>Status</th></tr>
        <tr>
          <td>10:02</td><td>Budi</td><td>Nasi Goreng</td><td>Rp 15.000</td>
          <td><span class="badge green">Selesai</span></td>
        </tr>
        <tr>
          <td>10:15</td><td>Siti</td><td>Es Teh + Gorengan</td><td>Rp 8.000</td>
          <td><span class="badge orange">Diproses</span></td>
        </tr>
        <tr>
          <td>10:22</td><td>Andi</td><td>Mie Ayam</td><td>Rp 12.000</td>
          <td><span class="badge orange">Diproses</span></td>
        </tr>
        <tr>
          <td>10:30</td><td>Dewi</td><td>Ayam Bakar</td><td>Rp 20.000</td>
          <td><span class="badge red">Menunggu</span></td>
        </tr>
      </table>
    </div>
  </div>

  <div id="page-jam" class="page">
    <h1>🕐 Jam Operasional</h1>
    <p>Atur jadwal buka dan tutup kantin setiap hari</p>

    <div class="jam-grid">
      <div class="jam-card">
        <span class="hari">Senin</span>
        <input type="time" value="07:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="15:00">
        <div class="toggle on" onclick="this.classList.toggle('on')"></div>
      </div>
      <div class="jam-card">
        <span class="hari">Selasa</span>
        <input type="time" value="07:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="15:00">
        <div class="toggle on" onclick="this.classList.toggle('on')"></div>
      </div>
      <div class="jam-card">
        <span class="hari">Rabu</span>
        <input type="time" value="07:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="15:00">
        <div class="toggle on" onclick="this.classList.toggle('on')"></div>
      </div>
      <div class="jam-card">
        <span class="hari">Kamis</span>
        <input type="time" value="07:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="15:00">
        <div class="toggle on" onclick="this.classList.toggle('on')"></div>
      </div>
      <div class="jam-card">
        <span class="hari">Jumat</span>
        <input type="time" value="07:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="11:30">
        <div class="toggle on" onclick="this.classList.toggle('on')"></div>
      </div>
      <div class="jam-card">
        <span class="hari">Sabtu</span>
        <input type="time" value="08:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="13:00">
        <div class="toggle" onclick="this.classList.toggle('on')"></div>
      </div>
      <div class="jam-card">
        <span class="hari">Minggu</span>
        <input type="time" value="00:00"> <span style="font-size:12px;color:#999">s/d</span>
        <input type="time" value="00:00">
        <div class="toggle" onclick="this.classList.toggle('on')"></div>
      </div>
    </div>
    <br>
    <button class="btn btn-orange">💾 Simpan Jadwal</button>
  </div>

  <div id="page-laporan" class="page">
    <h1>📊 Laporan Pembelian</h1>
    <p>Statistik dan riwayat transaksi kantin</p>

    <div class="filter-bar">
      <label>Dari:</label>
      <input type="date" value="2026-04-01">
      <label>Sampai:</label>
      <input type="date" value="2026-04-27">
      <button class="btn btn-orange">🔍 Filter</button>
      <button class="btn btn-gray">⬇️ Export</button>
    </div>

    <div class="total-bar">
      <span>Total Pendapatan Periode Ini</span>
      <strong>Rp 4.250.000</strong>
    </div>

    <div class="table-box">
      <h3>Riwayat Transaksi</h3>
      <table>
        <tr><th>Tanggal</th><th>Nama</th><th>Menu</th><th>Qty</th><th>Total</th><th>Status</th></tr>
        <tr>
          <td>27 Apr</td><td>Budi</td><td>Nasi Goreng</td><td>1</td><td>Rp 15.000</td>
          <td><span class="badge green">Lunas</span></td>
        </tr>
        <tr>
          <td>27 Apr</td><td>Siti</td><td>Es Teh</td><td>2</td><td>Rp 10.000</td>
          <td><span class="badge green">Lunas</span></td>
        </tr>
        <tr>
          <td>26 Apr</td><td>Andi</td><td>Mie Ayam</td><td>1</td><td>Rp 12.000</td>
          <td><span class="badge green">Lunas</span></td>
        </tr>
        <tr>
          <td>26 Apr</td><td>Dewi</td><td>Ayam Bakar</td><td>2</td><td>Rp 40.000</td>
          <td><span class="badge orange">Pending</span></td>
        </tr>
        <tr>
          <td>25 Apr</td><td>Rudi</td><td>Soto Ayam</td><td>1</td><td>Rp 13.000</td>
          <td><span class="badge green">Lunas</span></td>
        </tr>
      </table>
    </div>
  </div>

</main>

</div>
<script>
  const links = document.querySelectorAll('aside nav a');
  const pages = document.querySelectorAll('.page');

  links.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      links.forEach(l => l.classList.remove('active'));
      pages.forEach(p => p.classList.remove('active'));
      this.classList.add('active');
      document.getElementById('page-' + this.dataset.page).classList.add('active');
    });
  });
</script>

</body>
</html>