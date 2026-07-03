<?php
if ($_SESSION['level'] != 'petugas' && $_SESSION['level'] != 'admin') {
    echo "<script>
    alert('Akses ditolak');
    window.location='login.php';
    </script>";
    exit;
}
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Data Wilayah</h1>
            </div>
        </div>
    </div>
</div>

<?php
include "config/koneksi.php";

if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    $kd = mysqli_real_escape_string($koneksi, $_GET['kd']);
    $query = mysqli_query($koneksi, "DELETE FROM tabel_wilayah WHERE id_wilayah='$kd'");
    if ($query) {
        echo "<div class='alert alert-warning'>Berhasil Di Hapus</div>";
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=wilayah">';
    }
}
?>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <a href="index.php?page=tambah_wilayah" class="btn btn-primary btn-sm mb-3">Tambah Wilayah</a>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>ID Wilayah</th>
                            <th>Nama Desa</th>
                            <th>Nama Kecamatan</th>
                            <th>Kode Pos</th>
                            <th>Nama Kabupaten</th>
                            <th>Provinsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        $query = mysqli_query($koneksi, "SELECT * FROM tabel_wilayah");
                        while ($result = mysqli_fetch_assoc($query)) {
                            $no++;
                            ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= htmlspecialchars($result['id_wilayah']); ?></td>
                            <td><?= htmlspecialchars($result['nama_desa']); ?></td>
                            <td><?= htmlspecialchars($result['nama_kecamatan']); ?></td>
                            <td><?= htmlspecialchars($result['kode_pos']); ?></td>
                            <td><?= htmlspecialchars($result['nama_kabupaten']); ?></td>
                            <td><?= htmlspecialchars($result['provinsi']); ?></td>
                            <td>
                                <a href="index.php?page=wilayah&action=hapus&kd=<?= urlencode($result['id_wilayah']); ?>" class="badge badge-danger">Hapus</a>
                                <a href="index.php?page=edit_wilayah&kd=<?= urlencode($result['id_wilayah']); ?>" class="badge badge-warning">Edit</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>