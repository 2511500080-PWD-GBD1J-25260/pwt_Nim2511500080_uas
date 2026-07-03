<?php
require_once "config/koneksi.php";

$petugas_list = mysqli_query($koneksi, "SELECT id_petugas, nama_petugas FROM tabel_petugas ORDER BY id_petugas");
$wilayah_list = mysqli_query($koneksi, "SELECT id_wilayah, nama_desa, nama_kecamatan FROM tabel_wilayah ORDER BY id_wilayah");

if (!isset($_GET['kd'])) {
    echo '<div class="alert alert-warning">Kunci data tidak ditemukan.</div>';
    return;
}

$kd = mysqli_real_escape_string($koneksi, $_GET['kd']);
$edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tabel_usaha WHERE id_usaha='$kd'"));

if (!$edit) {
    echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
    return;
}

$errors = [];
$form_values = [
    'id_usaha' => $edit['id_usaha'],
    'nama_usaha' => $edit['nama_usaha'],
    'nama_pemilik' => $edit['nama_pemilik'],
    'alamat_usaha' => $edit['alamat_usaha'],
    'kbli' => $edit['kbli'],
    'bentuk_usaha' => $edit['bentuk_usaha'],
    'jumlah_tenaga_kerja' => $edit['jumlah_tenaga_kerja'],
    'status_aktif' => $edit['status_aktif'],
    'id_petugas' => $edit['id_petugas'],
    'id_wilayah' => $edit['id_wilayah']
];

if (isset($_POST['update'])) {
    foreach ($form_values as $key => $value) {
        if ($key !== 'id_usaha') {
            $form_values[$key] = mysqli_real_escape_string($koneksi, trim($_POST[$key] ?? ''));
        }
    }

    if ($form_values['nama_usaha'] === '') {
        $errors['nama_usaha'] = 'Nama Usaha harus diisi.';
    }
    if ($form_values['nama_pemilik'] === '') {
        $errors['nama_pemilik'] = 'Nama Pemilik harus diisi.';
    }
    if ($form_values['alamat_usaha'] === '') {
        $errors['alamat_usaha'] = 'Alamat Usaha harus diisi.';
    }
    if ($form_values['kbli'] === '') {
        $errors['kbli'] = 'KBLI harus diisi.';
    }
    if ($form_values['bentuk_usaha'] === '') {
        $errors['bentuk_usaha'] = 'Bentuk Usaha harus diisi.';
    }
    if ($form_values['jumlah_tenaga_kerja'] === '') {
        $errors['jumlah_tenaga_kerja'] = 'Jumlah Tenaga Kerja harus diisi.';
    }
    if ($form_values['status_aktif'] === '') {
        $errors['status_aktif'] = 'Status Aktif harus diisi.';
    }
    if ($form_values['id_petugas'] === '') {
        $errors['id_petugas'] = 'ID Petugas harus diisi.';
    }
    if ($form_values['id_wilayah'] === '') {
        $errors['id_wilayah'] = 'ID Wilayah harus diisi.';
    }

    if (empty($errors)) {
        $cek_petugas = mysqli_query($koneksi, "SELECT 1 FROM tabel_petugas WHERE id_petugas='{$form_values['id_petugas']}'");
        if (mysqli_num_rows($cek_petugas) === 0) {
            $errors['id_petugas'] = 'ID Petugas tidak ditemukan.';
        }
    }

    if (empty($errors)) {
        $cek_wilayah = mysqli_query($koneksi, "SELECT 1 FROM tabel_wilayah WHERE id_wilayah='{$form_values['id_wilayah']}'");
        if (mysqli_num_rows($cek_wilayah) === 0) {
            $errors['id_wilayah'] = 'ID Wilayah tidak ditemukan.';
        }
    }

    if (empty($errors)) {
        $update = mysqli_query($koneksi, "UPDATE tabel_usaha SET
            nama_usaha='{$form_values['nama_usaha']}',
            nama_pemilik='{$form_values['nama_pemilik']}',
            alamat_usaha='{$form_values['alamat_usaha']}',
            kbli='{$form_values['kbli']}',
            bentuk_usaha='{$form_values['bentuk_usaha']}',
            jumlah_tenaga_kerja='{$form_values['jumlah_tenaga_kerja']}',
            status_aktif='{$form_values['status_aktif']}',
            id_petugas='{$form_values['id_petugas']}',
            id_wilayah='{$form_values['id_wilayah']}'
        WHERE id_usaha='{$form_values['id_usaha']}'");

        if ($update) {
            echo '<div class="alert alert-info alert-dismissible">'
                . '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'
                . '<h5><i class="icon fas fa-info"></i> Info </h5>'
                . '<h4>Berhasil Disimpan</h4></div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=usaha">';
            exit;
        } else {
            $errors['form'] = 'Gagal menyimpan data usaha: ' . mysqli_error($koneksi);
        }
    }
}
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Edit Usaha</h1>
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
                    <div class="form-group">
                        <label for="id_usaha">ID Usaha</label>
                        <input type="text" name="id_usaha" id="id_usaha" class="form-control" value="<?= htmlspecialchars($form_values['id_usaha']); ?>" readonly>
                    </div>
                    <?php foreach (['nama_usaha' => 'Nama Usaha', 'nama_pemilik' => 'Nama Pemilik', 'alamat_usaha' => 'Alamat Usaha', 'kbli' => 'KBLI', 'bentuk_usaha' => 'Bentuk Usaha', 'jumlah_tenaga_kerja' => 'Jumlah Tenaga Kerja', 'status_aktif' => 'Status Aktif'] as $field => $label) : ?>
                        <div class="form-group">
                            <label for="<?= $field; ?>"><?= $label; ?></label>
                            <?php if ($field === 'alamat_usaha') : ?>
                                <textarea name="<?= $field; ?>" id="<?= $field; ?>" class="form-control<?= isset($errors[$field]) ? ' is-invalid' : ''; ?>" rows="3"><?= htmlspecialchars($form_values[$field]); ?></textarea>
                            <?php elseif ($field === 'jumlah_tenaga_kerja') : ?>
                                <input type="number" min="0" name="<?= $field; ?>" id="<?= $field; ?>" class="form-control<?= isset($errors[$field]) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values[$field]); ?>">
                            <?php else : ?>
                                <input type="text" name="<?= $field; ?>" id="<?= $field; ?>" class="form-control<?= isset($errors[$field]) ? ' is-invalid' : ''; ?>" value="<?= htmlspecialchars($form_values[$field]); ?>">
                            <?php endif; ?>
                            <?php if (isset($errors[$field])) : ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors[$field]); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="form-group">
                        <label for="id_petugas">Petugas</label>
                        <select name="id_petugas" id="id_petugas" class="form-control<?= isset($errors['id_petugas']) ? ' is-invalid' : ''; ?>">
                            <option value="">Pilih Petugas</option>
                            <?php while ($row = mysqli_fetch_assoc($petugas_list)) : ?>
                                <option value="<?= htmlspecialchars($row['id_petugas']); ?>" <?= $form_values['id_petugas'] === $row['id_petugas'] ? 'selected' : ''; ?> >
                                    <?= htmlspecialchars($row['id_petugas'] . ' - ' . $row['nama_petugas']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <?php if (isset($errors['id_petugas'])) : ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['id_petugas']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="id_wilayah">Wilayah</label>
                        <select name="id_wilayah" id="id_wilayah" class="form-control<?= isset($errors['id_wilayah']) ? ' is-invalid' : ''; ?>">
                            <option value="">Pilih Wilayah</option>
                            <?php while ($row = mysqli_fetch_assoc($wilayah_list)) : ?>
                                <option value="<?= htmlspecialchars($row['id_wilayah']); ?>" <?= $form_values['id_wilayah'] === $row['id_wilayah'] ? 'selected' : ''; ?> >
                                    <?= htmlspecialchars($row['id_wilayah'] . ' - ' . $row['nama_desa'] . ' / ' . $row['nama_kecamatan']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <?php if (isset($errors['id_wilayah'])) : ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['id_wilayah']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <input type="submit" class="btn btn-primary" name="update" value="Simpan">
                        <a href="index.php?page=usaha" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>