<?php

declare(strict_types=1);

/** @var array{id: int, nim: string, nama: string, prodi: string} $mahasiswa */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Mahasiswa - Pola MVC</title>
</head>
<body>
    <h2>Ubah Data Mahasiswa</h2>

    <form method="POST" action="/mahasiswa/update">
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $mahasiswa['id'], ENT_QUOTES, 'UTF-8') ?>">
        <label>NIM: <input type="text" name="nim" value="<?= htmlspecialchars($mahasiswa['nim'], ENT_QUOTES, 'UTF-8') ?>" required></label><br>
        <label>Nama: <input type="text" name="nama" value="<?= htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8') ?>" required></label><br>
        <label>Prodi: <input type="text" name="prodi" value="<?= htmlspecialchars($mahasiswa['prodi'], ENT_QUOTES, 'UTF-8') ?>" required></label><br>
        <button type="submit">Simpan Perubahan</button>
        <a href="/">Batal</a>
    </form>
</body>
</html>
