<?php
require 'koneksi.php';

if (isset($_POST['tambah_kat'])) {
    $kat = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$kat')");
    header("Location: buku.php"); exit;
}

if (isset($_POST['simpan_buku'])) {
    $judul  = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok   = (int)$_POST['stok'];
    $id_kat = (int)$_POST['id_kategori'];
    mysqli_query($conn, "INSERT INTO buku (judul_buku, penulis, stok, id_kategori) VALUES ('$judul','$penulis',$stok,$id_kat)");
    header("Location: buku.php"); exit;
}

if (isset($_POST['update_buku'])) {
    $id     = (int)$_POST['id_buku'];
    $judul  = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok   = (int)$_POST['stok'];
    $id_kat = (int)$_POST['id_kategori'];
    mysqli_query($conn, "UPDATE buku SET judul_buku='$judul', penulis='$penulis', stok=$stok, id_kategori=$id_kat WHERE id_buku=$id");
    header("Location: buku.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku=$id");
    header("Location: buku.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id_e = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id_buku=$id_e"));
}

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$kat_filter = isset($_GET['kat']) ? (int)$_GET['kat'] : 0;

$where = "WHERE 1=1";
if ($cari !== '') $where .= " AND (b.judul_buku LIKE '%$cari%' OR b.penulis LIKE '%$cari%')";
if ($kat_filter > 0) $where .= " AND b.id_kategori = $kat_filter";

$buku_list = mysqli_query($conn, "
  SELECT b.*, k.nama_kategori
  FROM buku b JOIN kategori k ON b.id_kategori = k.id_kategori
  $where ORDER BY b.id_buku DESC
");
$kat1 = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$kat2 = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

include 'nav.php';
?>
<h4 class="fw-bold mb-3">Data Buku & Kategori</h4>

<div class="row g-3 mb-4">
  <div class="col-md-8">
    <div class="card p-3 shadow-sm">
      <h6 class="fw-bold"><?= $edit ? 'Edit Buku' : 'Tambah Buku' ?></h6>
      <form method="POST" class="row g-2">
        <?php if($edit): ?><input type="hidden" name="id_buku" value="<?= $edit['id_buku'] ?>"><?php endif; ?>
        <div class="col-md-4"><input type="text" name="judul_buku" class="form-control" placeholder="Judul buku" required value="<?= $edit ? htmlspecialchars($edit['judul_buku']) : '' ?>"></div>
        <div class="col-md-3"><input type="text" name="penulis" class="form-control" placeholder="Penulis" required value="<?= $edit ? htmlspecialchars($edit['penulis']) : '' ?>"></div>
        <div class="col-md-2"><input type="number" name="stok" class="form-control" placeholder="Stok" min="0" required value="<?= $edit ? $edit['stok'] : 1 ?>"></div>
        <div class="col-md-3">
          <select name="id_kategori" class="form-select" required>
            <option value="">Kategori</option>
            <?php while($k = mysqli_fetch_assoc($kat1)): ?>
              <option value="<?= $k['id_kategori'] ?>" <?= ($edit && $edit['id_kategori']==$k['id_kategori'])?'selected':'' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-12">
          <button type="submit" name="<?= $edit ? 'update_buku' : 'simpan_buku' ?>" class="btn btn-primary btn-sm"><?= $edit ? 'Update' : 'Simpan Buku' ?></button>
          <?php if($edit): ?><a href="buku.php" class="btn btn-secondary btn-sm">Batal</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card p-3 shadow-sm">
      <h6 class="fw-bold">Tambah Kategori</h6>
      <form method="POST" class="d-flex gap-2">
        <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori baru" required>
        <button type="submit" name="tambah_kat" class="btn btn-success btn-sm">Tambah</button>
      </form>
    </div>
  </div>
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5"><input type="text" name="cari" class="form-control" placeholder="Cari judul atau penulis..." value="<?= htmlspecialchars($cari) ?>"></div>
  <div class="col-md-4">
    <select name="kat" class="form-select">
      <option value="0">-- Semua Kategori --</option>
      <?php while($kf = mysqli_fetch_assoc($kat2)): ?>
        <option value="<?= $kf['id_kategori'] ?>" <?= $kat_filter==$kf['id_kategori']?'selected':'' ?>><?= htmlspecialchars($kf['nama_kategori']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3 d-flex gap-2">
    <button type="submit" class="btn btn-primary w-100">Filter</button>
    <a href="buku.php" class="btn btn-secondary">Reset</a>
  </div>
</form>

<div class="card shadow-sm">
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-primary">
        <tr><th>No</th><th>Judul Buku</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php $no=1; while($b = mysqli_fetch_assoc($buku_list)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($b['judul_buku']) ?></td>
          <td><?= htmlspecialchars($b['penulis']) ?></td>
          <td><?= htmlspecialchars($b['nama_kategori']) ?></td>
          <td><?= $b['stok'] ?></td>
          <td>
            <a href="buku.php?edit=<?= $b['id_buku'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="buku.php?hapus=<?= $b['id_buku'] ?>" onclick="return confirm('Hapus buku ini?')" class="btn btn-danger btn-sm">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</div></body></html>
