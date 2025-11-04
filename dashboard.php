<?php
session_start();
require_once __DIR__ . '/db.php';

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$namalengkap = (string)($_SESSION['namalengkap'] ?? '');

// Ambil daftar pendaftar
$stmt = $pdo->prepare('SELECT nim, nama_mk, registered_at FROM registrations ORDER BY registered_at DESC');
$stmt->execute();
$registrations = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard — Pendaftaran Kelas Khusus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://unpkg.com/htmx.org@1.9.2"></script>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Selamat datang, <?php echo e($namalengkap); ?>!</h4>
    <a href="logout.php" class="btn btn-outline-danger">Logout</a>
  </div>

  <div class="row">
    <div class="col-md-5">
      <div class="card mb-3">
        <div class="card-body" id="registration-form">
          <h5 class="mb-3">Form Pendaftaran</h5>
          <form hx-post="add_registration.php" hx-target="#registration-form" hx-swap="outerHTML">
            <div class="mb-3">
              <label class="form-label">NIM</label>
              <input name="nim" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Nama Mata Kuliah</label>
              <input name="nama_mk" class="form-control" required>
            </div>
            <div id="reg-feedback"></div>
            <button class="btn btn-primary w-100">Daftar</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Daftar Pendaftar</h5>
          <?php if (count($registrations) > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead>
                <tr>
                  <th>No</th>
                  <th>NIM</th>
                  <th>Nama Mata Kuliah</th>
                  <th>Tanggal Daftar</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($registrations as $i => $reg): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= e($reg['nim']) ?></td>
                  <td><?= e($reg['nama_mk']) ?></td>
                  <td><?= e($reg['registered_at']) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php else: ?>
            <p class="text-muted">Belum ada pendaftar.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
