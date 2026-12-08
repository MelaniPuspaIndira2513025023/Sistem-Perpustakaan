<?php
require 'koneksi.php';

if (isset($_POST['pinjam'])) {
    $id_agt = (int)$_POST['id_anggota'];
    $id_bk  = (int)$_POST['id_buku'];
    $jml    = (int)$_POST['jumlah'];
    $tgl    = $_POST['tanggal_pinjam'];

    mysqli_query($conn, "INSERT INTO peminjaman (id_anggota, tanggal_pinjam, status) VALUES ($id_agt, '$tgl', 'Dipinjam')");
    $id_p = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) VALUES ($id_p, $id_bk, $jml)");
    mysqli_query($conn, "UPDATE buku SET stok = stok - $jml WHERE id_buku = $id_bk");
    header("Location: peminjaman.php"); exit;
}

if (isset($_GET['kembali'])) {
    $id_p = (int)$_GET['kembali'];
    $tgl_k = date('Y-m-d');
    $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tanggal_pinjam FROM peminjaman WHERE id_peminjaman=$id_p"));
    $hari = floor((strtotime($tgl_k) - strtotime($p['tanggal_pinjam'])) / 86400);
    $denda = ($hari > 7) ? (($hari - 7) * 2000) : 0;

    mysqli_query($conn, "UPDATE peminjaman SET tanggal_kembali='$tgl_k', denda=$denda, status='Kembali' WHERE id_peminjaman=$id_p");
    $det = mysqli_query($conn, "SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_peminjaman=$id_p");
    while($d = mysqli_fetch_assoc($det)){
        mysqli_query($conn, "UPDATE buku SET stok = stok + {$d['jumlah']} WHERE id_buku = {$d['id_buku']}");
    }
    header("Location: peminjaman.php"); exit;
}

$agt_q = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama_anggota ASC");
$bk_q  = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul_buku ASC");

$trx_q = mysqli_query($conn, "
  SELECT p.*, a.nama_anggota, b.judul_buku, dp.jumlah
  FROM peminjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
  JOIN buku b ON dp.id_buku = b.id_buku
  ORDER BY p.id_peminjaman DESC
");

$rekap_kat = mysqli_query($conn, "
  SELECT k.nama_kategori,
         COUNT(b.id_buku) AS jml_judul,
         COALESCE(SUM(b.stok),0) AS tot_stok,
         COALESCE(ROUND(AVG(b.stok),1),0) AS rata_stok,
         COALESCE(MIN(b.stok),0) AS min_stok,
         COALESCE(MAX(b.stok),0) AS max_stok
  FROM kategori k LEFT JOIN buku b ON k.id_kategori = b.id_kategori
  GROUP BY k.id_kategori, k.nama_kategori
");

include 'nav.php';
?>
<h4 class="fw-bold mb-3">Transaksi Peminjaman & Rekapitulasi</h4>

<div class="card p-3 shadow-sm mb-4">
  <form method="POST" class="row g-2">
    <div class="col-md-3">
      <select name="id_anggota" class="form-select" required>
        <option value="">-- Pilih Anggota --</option>
        <?php while($a = mysqli_fetch_assoc($agt_q)): ?>
          <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama_anggota']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <select name="id_buku" class="form-select" required>
        <option value="">-- Pilih Buku --</option>
        <?php while($b = mysqli_fetch_assoc($bk_q)): ?>
          <option value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul_buku']) ?> (Stok: <?= $b['stok'] ?>)</option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-2"><input type="number" name="jumlah" class="form-control" min="1" value="1" required></div>
    <div class="col-md-3"><input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-12"><button type="submit" name="pinjam" class="btn btn-primary btn-sm">Pinjam Buku</button></div>
  </form>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header bg-white fw-bold">Daftar Peminjaman & Pengembalian</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-primary">
        <tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Denda</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php while($t = mysqli_fetch_assoc($trx_q)): ?>
        <tr>
          <td>#<?= $t['id_peminjaman'] ?></td>
          <td><?= htmlspecialchars($t['nama_anggota']) ?></td>
          <td><?= htmlspecialchars($t['judul_buku']) ?> (<?= $t['jumlah'] ?>)</td>
          <td><?= $t['tanggal_pinjam'] ?></td>
          <td><?= $t['tanggal_kembali'] ?: '-' ?></td>
          <td>Rp <?= number_format($t['denda'], 0, ',', '.') ?></td>
          <td><span class="badge <?= $t['status']=='Kembali'?'bg-success':'bg-warning text-dark' ?>"><?= $t['status'] ?></span></td>
          <td>
            <?php if($t['status']=='Dipinjam'): ?>
              <a href="peminjaman.php?kembali=<?= $t['id_peminjaman'] ?>" class="btn btn-success btn-sm">Kembalikan</a>
            <?php else: ?> - <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white fw-bold">Laporan Rekapitulasi Stok per Kategori (GROUP BY & Agregat)</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered mb-0">
      <thead class="table-secondary">
        <tr><th>Kategori</th><th>Jumlah Judul</th><th>Total Stok</th><th>Rata-rata</th><th>Min</th><th>Max</th></tr>
      </thead>
      <tbody>
        <?php while($rk = mysqli_fetch_assoc($rekap_kat)): ?>
        <tr>
          <td><?= htmlspecialchars($rk['nama_kategori']) ?></td>
          <td><?= $rk['jml_judul'] ?></td>
          <td><?= $rk['tot_stok'] ?></td>
          <td><?= $rk['rata_stok'] ?></td>
          <td><?= $rk['min_stok'] ?></td>
          <td><?= $rk['max_stok'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</div></body></html>
