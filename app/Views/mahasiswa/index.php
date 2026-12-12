<?php

declare(strict_types=1);

/** @var array<int, array{id: int, nim: string, nama: string, prodi: string}> $mahasiswaList */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa - Pola MVC</title>
</head>
<body>
    <h2>Daftar Mahasiswa (MVC) - Rabiatul Adawiyah (24.24.032999)</h2>
    <p><a href="/about">Tentang Aplikasi</a></p>

    <form method="POST" action="/mahasiswa/store">
        <label>NIM: <input type="text" name="nim" required></label><br>
        <label>Nama: <input type="text" name="nama" required></label><br>
        <label>Prodi: <input type="text" name="prodi" value="Pendidikan Teknologi Informasi" required></label><br>
        <button type="submit">Tambah</button>
    </form>

    <hr>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mahasiswaList as $item): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="/mahasiswa/edit?id=<?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?>">Ubah</a>
                        <form method="POST" action="/mahasiswa/delete" style="display:inline;">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
