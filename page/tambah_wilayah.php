<?php
include "config/koneksi.php";

$errors = [];
$form_values = [
    'id_wilayah' => '',
    'nama_desa' => '',
    'nama_kecamatan' => '',
    'kode_pos' => '',
    'nama_kabupaten' => '',
    'provinsi' => ''
];

if (isset($_POST['tambah'])) {
    foreach ($form_values as $key => $value) {
        $form_values[$key] = mysqli_real_escape_string($koneksi, trim($_POST[$key] ?? ''));
    }

    if ($form_values['id_wilayah'] === '') {
        $errors['id_wilayah'] = 'ID Wilayah harus diisi.';
    }
    if ($form_values['nama_desa'] === '') {
        $errors['nama_desa'] = 'Nama Desa harus diisi.';
    }
    if ($form_values['nama_kecamatan'] === '') {
        $errors['nama_kecamatan'] = 'Nama Kecamatan harus diisi.';
    }
    if ($form_values['kode_pos'] === '') {
        $errors['kode_pos'] = 'Kode Pos harus diisi.';
    }
    if ($form_values['nama_kabupaten'] === '') {
        $errors['nama_kabupaten'] = 'Nama Kabupaten harus diisi.';
    }
    if ($form_values['provinsi'] === '') {
        $errors['provinsi'] = 'Provinsi harus diisi.';
    }

    if (empty($errors)) {
        $cek = mysqli_query($koneksi, "SELECT id_wilayah FROM tabel_wilayah WHERE id_wilayah='{$form_values['id_wilayah']}'");
        if (mysqli_num_rows($cek) > 0) {
            $errors['id_wilayah'] = 'ID Wilayah sudah ada. Gunakan ID lain.';
        }
    }

    if (empty($errors)) {
        $insert = mysqli_query($koneksi, "INSERT INTO tabel_wilayah (id_wilayah, nama_desa, nama_kecamatan, kode_pos, nama_kabupaten, provinsi) VALUES ('{$form_values['id_wilayah']}', '{$form_values['nama_desa']}', '{$form_values['nama_kecamatan']}', '{$form_values['kode_pos']}', '{$form_values['nama_kabupaten']}', '{$form_values['provinsi']}')");
        if ($insert) {
            echo '<div class="alert alert-info alert-dismissible">'
                . '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'
                . '<h5><i class="icon fas fa-info"></i> Info </h5>'
                . '<h4>Berhasil Disimpan</h4></div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=wilayah">';
            exit;
        } else {
            $errors['form'] = 'Gagal menyimpan data wilayah: ' . mysqli_error($koneksi);
        }
    }
}
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Tambah Wilayah</h1>
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <?php if (!empty($errors['form'])) : ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?= htmlspecialchars($errors['form']); ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="">
                    <?php foreach (['id_wilayah' => 'ID Wilayah', 'nama_desa' => 'Nama Desa', 'nama_kecamatan' => 'Nama Kecamatan', 'kode_pos' => 'Kode Pos', 'nama_kabupaten' => 'Nama Kabupaten', 'provinsi' => 'Provinsi'] as $field => $label) : ?>
                        <div class="form-group">
                            <label for="<?= $field; ?>"><?= $label; ?></label>
                            <input type="text" name="<?= $field; ?>" id="<?= $field; ?>" class="form-control<?= isset($errors[$field]) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values[$field]); ?>">
                            <?php if (isset($errors[$field])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors[$field]); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <div class="card-footer">
                        <input type="submit" class="btn btn-primary" name="tambah" value="Simpan">
                        <a href="index.php?page=wilayah" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>