<?php
require 'vendor/autoload.php';

use flight\database\PdoWrapper;
use App\Controllers\HomeController;

// 1. Ladda konfiguration
if (!file_exists(__DIR__ . '/config.php')) {
    die('Kopiera config.sample.php till config.php och fyll i dina databasuppgifter.');
}
$config = require __DIR__ . '/config.php';

// 2. Registrera databasanslutning via Flight::db()
Flight::register('db', PdoWrapper::class, [
    "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}",
    $config['db']['user'],
    $config['db']['pass'],
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
]);

// 3. Sökväg till vyerna
Flight::set('flight.views.path', __DIR__ . '/views');

// 4. Rutter
Flight::route('/', [HomeController::class, 'index']);

// Starta applikationen
Flight::start();