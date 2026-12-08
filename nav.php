<?php $hal = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Perpustakaan Sederhana</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Perpustakaan Pintar</a>
    <div class="navbar-nav">
      <a class="nav-link <?= $hal=='index.php'?'active':'' ?>" href="index.php">Dashboard</a>
      <a class="nav-link <?= $hal=='buku.php'?'active':'' ?>" href="buku.php">Buku & Kategori</a>
      <a class="nav-link <?= $hal=='anggota.php'?'active':'' ?>" href="anggota.php">Anggota</a>
      <a class="nav-link <?= $hal=='peminjaman.php'?'active':'' ?>" href="peminjaman.php">Peminjaman & Laporan</a>
    </div>
  </div>
</nav>
<div class="container pb-5">
