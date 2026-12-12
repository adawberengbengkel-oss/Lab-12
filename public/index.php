<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';
require_once __DIR__ . '/../app/Controllers/InfoController.php';

$router = new Router();
$mahasiswaController = new MahasiswaController();
$infoController = new InfoController();

$router->get('/', static fn () => $mahasiswaController->index());
$router->get('/about', static fn () => $infoController->about());
$router->get('/mahasiswa/edit', static fn () => $mahasiswaController->edit());

$router->post('/mahasiswa/store', static fn () => $mahasiswaController->store());
$router->post('/mahasiswa/update', static fn () => $mahasiswaController->update());
$router->post('/mahasiswa/delete', static fn () => $mahasiswaController->destroy());

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
