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
                <h1 class="m-0 text-dark">Data Usaha</h1>
            </div>
        </div>
    </div>
</div>

<?php
include "config/koneksi.php";

if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    $kd = mysqli_real_escape_string($koneksi, $_GET['kd']);
    $query = mysqli_query($koneksi, "DELETE FROM tabel_usaha WHERE id_usaha='$kd'");
    if ($query) {
        echo "<div class='alert alert-warning'>Berhasil Di Hapus</div>";
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=usaha">';
    } else {
        echo "<div class='alert alert-danger'>Gagal menghapus: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <a href="index.php?page=tambah_usaha" class="btn btn-primary btn-sm mb-3">Tambah Usaha</a>
                <table class="table table-striped table-bordered table-sm">
                    <thead>
                        <tr>
                            <th class="text-center">NO</th>
                            <th class="text-center">ID Usaha</th>
                            <th>Nama Usaha</th>
                            <th>Nama Pemilik</th>
                            <th class="text-center">KBLI</th>
                            <th>Bentuk Usaha</th>
                            <th class="text-center">Jumlah Tenaga Kerja</th>
                            <th class="text-center">Status Aktif</th>
                            <th>Nama Petugas</th>
                            <th>Nama Desa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        $query = mysqli_query($koneksi, "SELECT u.*, p.nama_petugas, w.nama_desa FROM tabel_usaha u LEFT JOIN tabel_petugas p ON u.id_petugas = p.id_petugas LEFT JOIN tabel_wilayah w ON u.id_wilayah = w.id_wilayah");
                        while ($result = mysqli_fetch_assoc($query)) {
                            $no++;
                            ?>
                        <tr>
                            <td class="text-center align-middle"><?= $no; ?></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($result['id_usaha']); ?></td>
                            <td class="align-middle"><?= htmlspecialchars($result['nama_usaha']); ?></td>
                            <td class="align-middle"><?= htmlspecialchars($result['nama_pemilik']); ?></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($result['kbli']); ?></td>
                            <td class="align-middle"><?= htmlspecialchars($result['bentuk_usaha']); ?></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($result['jumlah_tenaga_kerja']); ?></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($result['status_aktif']); ?></td>
                            <td class="align-middle"><?= htmlspecialchars($result['nama_petugas'] ?: $result['id_petugas']); ?></td>
                            <td class="align-middle"><?= htmlspecialchars($result['nama_desa'] ?: $result['id_wilayah']); ?></td>
                            <td class="text-center align-middle">
                                <a href="index.php?page=usaha&action=hapus&kd=<?= urlencode($result['id_usaha']); ?>" class="badge badge-danger" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                                <a href="index.php?page=edit_usaha&kd=<?= urlencode($result['id_usaha']); ?>" class="badge badge-warning">Edit</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>