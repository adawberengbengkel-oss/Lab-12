<?php

declare(strict_types=1);

require_once __DIR__ . '/../Models/MahasiswaModel.php';

class MahasiswaController
{
    private MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index(): void
    {
        $mahasiswaList = $this->model->all();
        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function store(): void
    {
        $this->model->create(
            (string) ($_POST['nim'] ?? ''),
            (string) ($_POST['nama'] ?? ''),
            (string) ($_POST['prodi'] ?? 'Pendidikan Teknologi Informasi')
        );

        header('Location: /');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $mahasiswa = $this->model->find($id);

        if ($mahasiswa === null) {
            header('Location: /');
            exit;
        }

        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->model->update(
            $id,
            (string) ($_POST['nim'] ?? ''),
            (string) ($_POST['nama'] ?? ''),
            (string) ($_POST['prodi'] ?? 'Pendidikan Teknologi Informasi')
        );

        header('Location: /');
        exit;
    }

    public function destroy(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->model->delete($id);

        header('Location: /');
        exit;
    }
}
