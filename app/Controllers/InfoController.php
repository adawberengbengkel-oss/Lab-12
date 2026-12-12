<?php

declare(strict_types=1);

class InfoController
{
    public function about(): void
    {
        $penyusun = 'Rabiatul Adawiyah';
        $nim = '24.24.032999';
        $prodi = 'Pendidikan Teknologi Informasi - FBIT UMPR';

        echo '<h3>Informasi Aplikasi MVC</h3>';
        echo '<p>Penyusun: ' . htmlspecialchars($penyusun, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>NIM: ' . htmlspecialchars($nim, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>Program Studi: ' . htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p><a href="/">Kembali ke Daftar Mahasiswa</a></p>';
    }
}
