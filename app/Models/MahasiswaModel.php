<?php

declare(strict_types=1);

class MahasiswaModel
{
    /** @var array<int, array{id: int, nim: string, nama: string, prodi: string}> */
    private array $items;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['mvc_mahasiswa'])) {
            $_SESSION['mvc_mahasiswa'] = [
                1 => ['id' => 1, 'nim' => '24.24.032999', 'nama' => 'Rabiatul Adawiyah', 'prodi' => 'Pendidikan Teknologi Informasi'],
                2 => ['id' => 2, 'nim' => '24.24.032255', 'nama' => 'Rahmansyah', 'prodi' => 'Pendidikan Teknologi Informasi'],
            ];
        }

        $this->items = &$_SESSION['mvc_mahasiswa'];
    }

    /** @return array<int, array{id: int, nim: string, nama: string, prodi: string}> */
    public function all(): array
    {
        return array_values($this->items);
    }

    /** @return array{id: int, nim: string, nama: string, prodi: string}|null */
    public function find(int $id): ?array
    {
        return $this->items[$id] ?? null;
    }

    public function create(string $nim, string $nama, string $prodi): void
    {
        $nextId = empty($this->items) ? 1 : (max(array_keys($this->items)) + 1);
        $this->items[$nextId] = [
            'id' => $nextId,
            'nim' => trim($nim),
            'nama' => trim($nama),
            'prodi' => trim($prodi),
        ];
    }

    public function update(int $id, string $nim, string $nama, string $prodi): void
    {
        if (!isset($this->items[$id])) {
            return;
        }

        $this->items[$id] = [
            'id' => $id,
            'nim' => trim($nim),
            'nama' => trim($nama),
            'prodi' => trim($prodi),
        ];
    }

    public function delete(int $id): void
    {
        unset($this->items[$id]);
    }
}
