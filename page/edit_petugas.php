<?php
require_once "config/koneksi.php";

if (!isset($_GET['kd'])) {
    echo '<div class="alert alert-warning">Kunci data tidak ditemukan.</div>';
    return;
}

$kd = mysqli_real_escape_string($koneksi, $_GET['kd']);
$edit = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tabel_petugas WHERE id_petugas ='$kd' "));

if (!$edit) {
    echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
    return;
}

if (isset($_POST['update'])) {
    $id_petugas = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    $update = mysqli_query($koneksi, "UPDATE tabel_petugas SET 
        nama_petugas='$nama_petugas',
        jabatan='$jabatan',
        no_hp='$no_hp',
        email='$email'
    WHERE id_petugas='$id_petugas'");

    if ($update) {
        echo '<div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-info"></i> Info </h5>
            <h4>Berhasil Disimpan</h4></div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=petugas">';
    } else {
        echo '<div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-info"></i> Info </h5>
            <h4>Gagal Disimpan: ' . mysqli_error($koneksi) . '</h4></div>';
    }
}
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Edit Petugas</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="card-body p-2">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="id_petugas">ID Petugas</label>
                            <input type="text" name="id_petugas" id="id_petugas" class="form-control" value="<?= $edit['id_petugas']; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="nama_petugas">Nama Petugas</label>
                            <input type="text" name="nama_petugas" id="nama_petugas" class="form-control" value="<?= $edit['nama_petugas']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="jabatan">Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan" class="form-control" value="<?= $edit['jabatan']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No HP</label>
                            <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?= $edit['no_hp']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= $edit['email']; ?>" required>
                        </div>
                        <div class="card-footer">
                            <input type="submit" class="btn btn-primary" name="update" value="Simpan">
                            <a href="index.php?page=petugas" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>