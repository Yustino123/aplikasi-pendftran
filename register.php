<?php
// register.php
session_start();
require_once __DIR__ . '/db.php';


function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}


$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$namalengkap = trim((string)($_POST['namalengkap'] ?? ''));


$errors = [];
if ($username === '') $errors[] = 'Username wajib diisi.';
if ($password === '') $errors[] = 'Password wajib diisi.';
if ($namalengkap === '') $errors[] = 'Nama lengkap wajib diisi.';


if (!empty($errors)) {
echo "<div class=\"alert alert-danger\">" . e(implode('<br>', $errors)) . "</div>";
echo file_get_contents(__DIR__ . '/_register_form_fragment.html');
exit;
}


// cek unik username
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);
if ($stmt->fetch()) {
echo "<div class=\"alert alert-danger\">Username sudah terpakai.</div>";
echo file_get_contents(__DIR__ . '/_register_form_fragment.html');
exit;
}


$pw_hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, password, namalengkap) VALUES (?, ?, ?)');
$stmt->execute([$username, $pw_hash, $namalengkap]);


// Balikan fragment sukses yang akan menggantikan form registrasi
echo "<div class='alert alert-success'>Akun berhasil dibuat, silakan login.</div>";