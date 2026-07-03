<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Tambah Data Petugas</h1>
            </div>
        </div>
    </div>
</div>
<?php
include "config/koneksi.php";

$carikode = mysqli_query($koneksi, "SELECT MAX(CAST(id_petugas AS UNSIGNED)) AS maxid FROM tabel_petugas") or die(mysqli_error($koneksi));
$datakode = mysqli_fetch_assoc($carikode);
$kode = isset($datakode['maxid']) && $datakode['maxid'] !== null ? (int)$datakode['maxid'] + 1 : 1;
$hasilkode = (string)$kode;
$error_message = '';
$errors = [];
$form_values = [
    'id_petugas' => $hasilkode,
    'nama_petugas' => '',
    'jabatan' => '',
    'no_hp' => '',
    'email' => ''
];

if (isset($_POST['tambah'])) {
    $form_values['id_petugas'] = mysqli_real_escape_string($koneksi, trim($_POST['id_petugas']));
    $form_values['nama_petugas'] = mysqli_real_escape_string($koneksi, trim($_POST['nama_petugas']));
    $form_values['jabatan'] = mysqli_real_escape_string($koneksi, trim($_POST['jabatan']));
    $form_values['no_hp'] = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
    $form_values['email'] = mysqli_real_escape_string($koneksi, trim($_POST['email']));

    if ($form_values['id_petugas'] === '') {
        $errors['id_petugas'] = 'ID Petugas harus diisi.';
    }
    if ($form_values['nama_petugas'] === '') {
        $errors['nama_petugas'] = 'Nama Petugas harus diisi.';
    }
    if ($form_values['jabatan'] === '') {
        $errors['jabatan'] = 'Jabatan harus diisi.';
    }
    if ($form_values['no_hp'] === '') {
        $errors['no_hp'] = 'No HP harus diisi.';
    }
    if ($form_values['email'] === '') {
        $errors['email'] = 'Email harus diisi.';
    }

    if (empty($errors)) {
        $cek = mysqli_query($koneksi, "SELECT id_petugas, no_hp, email FROM tabel_petugas WHERE id_petugas='{$form_values['id_petugas']}' OR no_hp='{$form_values['no_hp']}' OR email='{$form_values['email']}'");
        while ($row = mysqli_fetch_assoc($cek)) {
            if ($row['id_petugas'] === $form_values['id_petugas']) {
                $errors['id_petugas'] = 'ID Petugas sudah ada. Gunakan ID lain.';
            }
            if ($row['no_hp'] === $form_values['no_hp']) {
                $errors['no_hp'] = 'No HP sudah terdaftar.';
            }
            if ($row['email'] === $form_values['email']) {
                $errors['email'] = 'Email sudah terdaftar.';
            }
        }
    }

    if (empty($errors)) {
        $insert = mysqli_query($koneksi, "INSERT INTO tabel_petugas (id_petugas, nama_petugas, jabatan, no_hp, email) VALUES ('{$form_values['id_petugas']}', '{$form_values['nama_petugas']}', '{$form_values['jabatan']}', '{$form_values['no_hp']}', '{$form_values['email']}')");
        if ($insert) {
            $insertuser = mysqli_query($koneksi, "INSERT INTO tabel_users (Username, Password, role) VALUES ('{$form_values['id_petugas']}', '12345', 'petugas')");
            if ($insertuser) {
                echo '<div class="alert alert-info alert-dismissible">'
                    . '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'
                    . '<h5><i class="icon fas fa-info"></i> Info </h5>'
                    . '<h4>Berhasil Disimpan</h4></div>';
                echo '<meta http-equiv="refresh" content="1;url=index.php?page=petugas">';
                exit;
            }
            mysqli_query($koneksi, "DELETE FROM tabel_petugas WHERE id_petugas='{$form_values['id_petugas']}'");
            $error_message = 'Gagal membuat user: ' . mysqli_error($koneksi);
        } else {
            $error_message = 'Gagal menyimpan data petugas: ' . mysqli_error($koneksi);
        }
    }
}
?>
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="card-body p-2">
                    <form method="POST" action="">
                        <?php if (!empty($error_message)) : ?>
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <?= htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="id_petugas">ID Petugas</label>
                            <input type="text" name="id_petugas" id="id_petugas" class="form-control<?= isset($errors['id_petugas']) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars(isset($_POST['id_petugas']) ? $_POST['id_petugas'] : ''); ?>">
                            <?php if (isset($errors['id_petugas'])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['id_petugas']); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="nama_petugas">Nama Petugas</label>
                            <input type="text" name="nama_petugas" id="nama_petugas" class="form-control<?= isset($errors['nama_petugas']) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values['nama_petugas']); ?>">
                            <?php if (isset($errors['nama_petugas'])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['nama_petugas']); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="jabatan">Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan" class="form-control<?= isset($errors['jabatan']) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values['jabatan']); ?>">
                            <?php if (isset($errors['jabatan'])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['jabatan']); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No HP</label>
                            <input type="text" name="no_hp" id="no_hp" class="form-control<?= isset($errors['no_hp']) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values['no_hp']); ?>">
                            <?php if (isset($errors['no_hp'])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['no_hp']); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control<?= isset($errors['email']) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values['email']); ?>">
                            <?php if (isset($errors['email'])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['email']); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer">
                            <input type="submit" class="btn btn-primary" name="tambah" value="Simpan">
                            <a href="index.php?page=petugas" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>