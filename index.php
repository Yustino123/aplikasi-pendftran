<?php
session_start();
require_once __DIR__ . '/db.php';


function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }


// Jika sudah login redirect ke dashboard
if (isset($_SESSION['user_id'])) {
header('Location: dashboard.php');
exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pendaftaran Kelas Khusus — Login / Registrasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://unpkg.com/htmx.org@1.9.2"></script>
</head>
<body class="bg-light">
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm">
<div class="card-body">
<h3 class="card-title mb-4">Pendaftaran Kelas Khusus</h3>


<div class="row">
<div class="col-md-6">
<h5>Login</h5>
<form id="login-form" hx-post="login.php" hx-swap="outerHTML">
<div class="mb-3">
<label class="form-label">Username</label>
<input name="username" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Password</label>
<input name="password" type="password" class="form-control" required>
</div>
<div id="login-feedback"></div>
<button class="btn btn-primary">Login</button>
</form>
</div>


<div class="col-md-6">
<h5>Registrasi</h5>
<form id="register-form" hx-post="register.php" hx-target="#register-form" hx-swap="outerHTML">
<div class="mb-3">
<label class="form-label">Username</label>
<input name="username" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Password</label>
<input name="password" type="password" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Nama Lengkap</label>
<input name="namalengkap" class="form-control" required>
</div>
<div id="register-feedback"></div>
<button class="btn btn-success">Buat Akun</button>
</form>
</div>
</html>