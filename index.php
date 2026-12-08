<?php
require 'koneksi.php';
include 'nav.php';

$buku    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml, COALESCE(SUM(stok),0) AS stok FROM buku"));
$anggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM anggota"));
$pinjam  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM peminjaman WHERE status='Dipinjam'"));
$denda   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(denda),0) AS total FROM peminjaman"));

$aktif = mysqli_query($conn, "
  SELECT p.id_peminjaman, a.nama_anggota, b.judul_buku, dp.jumlah, p.tanggal_pinjam
  FROM peminjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
  JOIN buku b ON dp.id_buku = b.id_buku
  WHERE p.status = 'Dipinjam'
  ORDER BY p.id_peminjaman DESC
");
?>
<h4 class="fw-bold mb-3">Dashboard Perpustakaan</h4>
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card p-3 shadow-sm">
      <small class="text-muted">Judul Buku / Stok</small>
      <h4 class="fw-bold text-primary mb-0"><?= $buku['jml'] ?> <small class="fs-6 text-muted">(<?= $buku['stok'] ?> eks)</small></h4>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 shadow-sm">
      <small class="text-muted">Total Anggota</small>
      <h4 class="fw-bold text-success mb-0"><?= $anggota['jml'] ?> Orang</h4>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 shadow-sm">
      <small class="text-muted">Sedang Dipinjam</small>
      <h4 class="fw-bold text-warning mb-0"><?= $pinjam['jml'] ?> Transaksi</h4>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 shadow-sm">
      <small class="text-muted">Total Denda</small>
      <h4 class="fw-bold text-danger mb-0">Rp <?= number_format($denda['total'], 0, ',', '.') ?></h4>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white fw-bold">Peminjaman yang Masih Berlangsung</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped mb-0">
      <thead class="table-primary">
        <tr><th>ID</th><th>Anggota</th><th>Judul Buku</th><th>Jumlah</th><th>Tanggal Pinjam</th></tr>
      </thead>
      <tbody>
        <?php while($r = mysqli_fetch_assoc($aktif)): ?>
        <tr>
          <td>#<?= $r['id_peminjaman'] ?></td>
          <td><?= htmlspecialchars($r['nama_anggota']) ?></td>
          <td><?= htmlspecialchars($r['judul_buku']) ?></td>
          <td><?= $r['jumlah'] ?></td>
          <td><?= $r['tanggal_pinjam'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</div></body></html>
