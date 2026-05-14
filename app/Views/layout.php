<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akademik App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
/* 🎨 WARNA UTAMA */
:root {
    --crimson: #991B1B;
    --slate: #475569;
    --bg: #F8FAFC;
    --text: #0F172A;
}

/* 🌐 BODY */
body {
    background-color: var(--bg);
    font-family: 'Segoe UI', sans-serif;
    color: var(--text);
}

/* 🟥 NAVBAR */
.navbar {
    background-color: var(--crimson);
    padding: 12px 20px;
}

.navbar-brand {
    color: #fff !important;
    letter-spacing: 1px;
}

.nav-link {
    color: #f1f5f9 !important;
    transition: 0.2s;
}

.nav-link:hover {
    color: #fecaca !important;
}

/* 🧱 CARD */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* 🟥 HEADER CARD */
.card-header {
    background-color: var(--crimson);
    color: white;
    font-weight: 600;
}

/* 🔘 BUTTON */
.btn {
    border-radius: 6px;
}

.btn-primary {
    background-color: var(--crimson);
    border: none;
}

.btn-primary:hover {
    background-color: #7f1d1d;
}

/* Outline button */
.btn-outline-primary {
    border-color: var(--crimson);
    color: var(--crimson);
}

.btn-outline-primary:hover {
    background-color: var(--crimson);
    color: white;
}

/* 📊 TABLE */
.table thead {
    background-color: #e2e8f0;
}

.table-hover tbody tr:hover {
    background-color: #f1f5f9;
}

/* ✨ INPUT */
.form-control {
    border-radius: 6px;
    border: 1px solid #cbd5f5;
}

.form-control:focus {
    border-color: var(--crimson);
    box-shadow: 0 0 0 0.2rem rgba(153,27,27,0.15);
}

/* 📦 SPACING */
.container {
    margin-top: 30px;
}
    </style>

  </head>

  <body>

  <!-- 🟥 NAVBAR -->
  <nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">AKADEMIK</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/mahasiswa') ?>">Mahasiswa</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/dosen') ?>">Dosen</a>
          </li>

        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTENT -->
  <div class="container mb-5">
    <?= $this->renderSection('content') ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>