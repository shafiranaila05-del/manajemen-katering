<?php
declare(strict_types=1);
require_once __DIR__ . '/config/auth.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Manajemen Katering</title>
  <link rel="stylesheet" href="assets/css/style.css?v=20261221-2">
</head>
<body>
  <aside class="sidebar">
    <div class="brand">
      <span class="brand-mark-small">K</span>
      <span class="brand-text"><strong>Katering</strong><span>Management</span></span>
    </div>
    <nav aria-label="Navigasi utama">
      <a href="#dashboard" class="nav-link active" data-section="dashboard"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 12 12 4l9 8"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/></svg></span>Ringkasan</a>
      <a href="#menus" class="nav-link" data-section="menus"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg></span>Menu</a>
      <a href="#orders" class="nav-link" data-section="orders"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M6 3h12l2 4v14H4V7z"/><path d="M4 7h16M9 11h6"/></svg></span>Pesanan</a>
      <a href="#kitchen" class="nav-link" data-section="kitchen"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M7 3v8M4 3v5c0 2 1.5 3 3 3s3-1 3-3V3M7 11v10M15 3v18M15 3c4 2 4 8 0 10"/></svg></span>Dapur</a>
      <a href="#ai" class="nav-link" data-section="ai"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="m12 3 1.4 4.1L17 9l-3.6 1.9L12 15l-1.4-4.1L7 9l3.6-1.9z"/><path d="m18 15 .8 2.2L21 18l-2.2.8L18 21l-.8-2.2L15 18l2.2-.8z"/></svg></span>Rekomendasi AI</a>
      <a href="#history" class="nav-link" data-section="history"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/></svg></span>Riwayat</a>
    </nav>
    <div class="sidebar-footer">
      <span>Petugas aktif</span>
      <strong><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></strong>
      <a href="logout.php">Keluar dari aplikasi</a>
    </div>
  </aside>

  <main class="main-content">
    <header class="topbar">
      <button id="menuToggle" class="menu-toggle" aria-label="Buka menu">☰</button>
      <div class="topbar-greeting">
        <small>Selamat datang kembali</small>
        <strong><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></strong>
      </div>
    </header>
    <div id="globalAlert" class="alert hidden" role="alert"></div>

    <section id="dashboard" class="page-section active">
      <div class="dashboard-header">
        <div>
          <h1>Selamat Datang di Katering</h1>
          <p>Kelola pesanan, menu, dapur, dan riwayat dalam satu ruang kerja yang rapi.</p>
        </div>
        <div class="petugas-chip">Petugas login<strong><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></strong></div>
      </div>

      <div class="section-heading">
        <div><h2>Ringkasan Operasional</h2><p>Informasi terbaru untuk mendukung kegiatan harian.</p></div>
      </div>
      <div class="stats-grid" id="statsGrid"></div>

      <div class="dashboard-grid">
        <section class="summary-card">
          <div class="summary-card-header">
            <div><h2>Aktivitas Pesanan Terbaru</h2><p>Pesanan terakhir yang masuk ke sistem.</p></div>
          </div>
          <div id="recentOrders" class="activity-list"></div>
        </section>
        <section class="summary-card">
          <div class="summary-card-header">
            <div><h2>Ringkasan Menu Favorit</h2><p>Menu aktif pilihan untuk operasional.</p></div>
          </div>
          <div id="favoriteMenus" class="favorite-list"></div>
        </section>
      </div>
    </section>

    <section id="menus" class="page-section">
      <div class="section-heading">
        <div><h1>Manajemen Menu</h1><p>Kelola menu aktif dan nonaktif dalam tampilan kartu.</p></div>
        <button class="btn btn-primary" id="showMenuForm">+ Tambah Menu</button>
      </div>
      <form id="menuForm" class="panel hidden">
        <input type="hidden" id="menuId">
        <div class="form-grid">
          <label>Nama menu<input id="menuName" required maxlength="150"></label>
          <label>Kategori<select id="menuCategory" required><option value="nasi_kotak">Nasi kotak</option><option value="prasmanan">Prasmanan</option><option value="kue">Kue</option></select></label>
          <label>Harga per porsi<input id="menuPrice" type="number" min="0" step="100" required></label>
          <label>Alergen (pisahkan koma)<input id="menuAllergens" placeholder="kacang, telur"></label>
        </div>
        <div class="panel-actions">
          <button class="btn btn-primary" type="submit">Simpan Menu</button>
          <button class="btn btn-secondary" type="button" id="cancelMenu">Batal</button>
        </div>
      </form>
      <div id="menuGrid" class="menu-grid"></div>
    </section>

    <section id="orders" class="page-section">
      <div class="section-heading">
        <div><h1>Pesanan</h1><p>Tambah pesanan baru dan pantau statusnya.</p></div>
        <button class="btn btn-primary" id="showOrderForm">+ Tambah Pesanan</button>
      </div>
      <form id="orderForm" class="panel hidden">
        <div class="form-grid">
          <label>Nama pemesan<input id="customerName" required maxlength="150"></label>
          <label>Nomor HP<input id="phone" required maxlength="20"></label>
          <label>Tanggal acara<input id="eventDate" type="date" required></label>
          <label>Alamat pengantaran<textarea id="deliveryAddress" required maxlength="1000"></textarea></label>
        </div>
        <div id="orderItems"></div>
        <div class="panel-actions">
          <button type="button" class="btn btn-secondary" id="addOrderItem">+ Tambah Menu</button>
          <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
        </div>
      </form>
      <div class="table-wrap"><table><thead><tr><th>Pemesan</th><th>Tanggal</th><th>Menu</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="orderTable"></tbody></table></div>
    </section>

    <section id="kitchen" class="page-section">
      <div class="section-heading"><div><h1>Daftar Kerja Dapur</h1><p>Pesanan aktif, diurutkan berdasarkan acara terdekat.</p></div></div>
      <div id="kitchenList" class="card-grid"></div>
    </section>

    <section id="ai" class="page-section">
      <div class="section-heading"><div><h1>Rekomendasi Menu AI</h1><p>Dapatkan pilihan menu sesuai kebutuhan acara.</p></div></div>
      <div class="ai-layout">
        <div class="ai-intro">
          <div class="ai-symbol" aria-hidden="true">✦</div>
          <h2>Rekomendasi untuk acara Anda</h2>
          <p>Deskripsikan kebutuhan acara dan AI memilih dari menu aktif yang tersedia.</p>
        </div>
        <form id="aiForm" class="panel ai-form">
          <label>Deskripsi acara<textarea id="eventDescription" required maxlength="1000" placeholder="Contoh: acara keluarga dengan suasana santai"></textarea></label>
          <div class="form-grid">
            <label>Jumlah orang<input id="people" type="number" min="1" required></label>
            <label>Alergi (pisahkan koma)<input id="allergies" placeholder="udang, kacang"></label>
          </div>
          <button type="submit" class="btn btn-primary">Minta Rekomendasi</button>
        </form>
      </div>
      <div id="aiResults" class="card-grid ai-results"></div>
      <p class="muted">Jika AI gagal, petugas tetap dapat memilih menu manual pada formulir pesanan.</p>
    </section>

    <section id="history" class="page-section">
      <div class="section-heading"><div><h1>Riwayat Pemesan</h1><p>Cari riwayat pesanan berdasarkan nomor HP.</p></div></div>
      <form id="historyForm" class="search-form">
        <input id="historyPhone" placeholder="Masukkan nomor HP" required>
        <button class="btn btn-primary">Cari Riwayat</button>
      </form>
      <div id="historyResults" class="card-grid"></div>
    </section>
  </main>
  <script src="assets/js/app.js?v=20261221-3"></script>
</body>
</html>
