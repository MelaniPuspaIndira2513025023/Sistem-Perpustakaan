<?php
require 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $hp   = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $almt = mysqli_real_escape_string($conn, $_POST['alamat']);
    mysqli_query($conn, "INSERT INTO anggota (nama_anggota, no_hp, alamat) VALUES ('$nama','$hp','$almt')");
    header("Location: anggota.php"); exit;
}

if (isset($_POST['update'])) {
    $id   = (int)$_POST['id_anggota'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $hp   = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $almt = mysqli_real_escape_string($conn, $_POST['alamat']);
    mysqli_query($conn, "UPDATE anggota SET nama_anggota='$nama', no_hp='$hp', alamat='$almt' WHERE id_anggota=$id");
    header("Location: anggota.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota=$id");
    header("Location: anggota.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id_e = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota=$id_e"));
}

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$where = $cari !== '' ? "WHERE nama_anggota LIKE '%$cari%'" : "";
$rows = mysqli_query($conn, "SELECT * FROM anggota $where ORDER BY id_anggota DESC");

include 'nav.php';
?>
<h4 class="fw-bold mb-3">Data Anggota</h4>

<div class="card p-3 shadow-sm mb-4">
  <form method="POST" class="row g-2">
    <?php if($edit): ?><input type="hidden" name="id_anggota" value="<?= $edit['id_anggota'] ?>"><?php endif; ?>
    <div class="col-md-4"><input type="text" name="nama_anggota" class="form-control" placeholder="Nama anggota" required value="<?= $edit ? htmlspecialchars($edit['nama_anggota']) : '' ?>"></div>
    <div class="col-md-3"><input type="text" name="no_hp" class="form-control" placeholder="No. HP" required value="<?= $edit ? htmlspecialchars($edit['no_hp']) : '' ?>"></div>
    <div class="col-md-3"><input type="text" name="alamat" class="form-control" placeholder="Alamat" value="<?= $edit ? htmlspecialchars($edit['alamat']) : '' ?>"></div>
    <div class="col-md-2">
      <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-primary w-100"><?= $edit ? 'Update' : 'Simpan' ?></button>
    </div>
  </form>
</div>

<form method="GET" class="d-flex gap-2 mb-3" style="max-width:400px;">
  <input type="text" name="cari" class="form-control" placeholder="Cari nama anggota..." value="<?= htmlspecialchars($cari) ?>">
  <button type="submit" class="btn btn-primary">Cari</button>
  <a href="anggota.php" class="btn btn-secondary">Reset</a>
</form>

<div class="card shadow-sm">
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover mb-0">
      <thead class="table-primary">
        <tr><th>No</th><th>Nama Anggota</th><th>No. HP</th><th>Alamat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php $no=1; while($r = mysqli_fetch_assoc($rows)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($r['nama_anggota']) ?></td>
          <td><?= htmlspecialchars($r['no_hp']) ?></td>
          <td><?= htmlspecialchars($r['alamat']) ?></td>
          <td>
            <a href="anggota.php?edit=<?= $r['id_anggota'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="anggota.php?hapus=<?= $r['id_anggota'] ?>" onclick="return confirm('Hapus anggota?')" class="btn btn-danger btn-sm">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</div></body></html>
