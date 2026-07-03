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
                <h1 class="m-0 text-dark">Data Petugas</h1>
            </div>
        </div>
    </div>
</div>

<?php
include "config/koneksi.php";

if (isset($_GET['action']) && $_GET['action'] == "hapus") {
    $kd = $_GET['kd'];
    $query = mysqli_query($koneksi, "DELETE FROM tabel_petugas WHERE id_petugas='$kd'");

    if ($query) {
        echo "<div class='alert alert-warning'>Berhasil Di Hapus</div>";
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=petugas">';
    }
}
?>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">

                <a href="index.php?page=tambah_petugas" class="btn btn-primary btn-sm mb-3">
                    Tambah Petugas
                </a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>ID Petugas</th>
                            <th>Nama Petugas</th>
                            <th>Jabatan</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        $query = mysqli_query($koneksi, "SELECT * FROM tabel_petugas");
                        while ($result = mysqli_fetch_array($query)) {
                            $no++;
                            ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $result['id_petugas']; ?></td>
                            <td><?= $result['nama_petugas']; ?></td>
                            <td><?= $result['jabatan']; ?></td>
                            <td><?= $result['no_hp']; ?></td>
                            <td><?= $result['email']; ?></td>
                            <td>
                                <a href="index.php?page=petugas&action=hapus&kd=<?= $result['id_petugas'] ?>">
                                    <span class="badge badge-danger">Hapus</span>
                                </a>

                                <a href="index.php?page=edit_petugas&kd=<?= $result['id_petugas'] ?>">
                                    <span class="badge badge-warning">Edit</span>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>