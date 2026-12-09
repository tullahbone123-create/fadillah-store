<?php
require_once __DIR__ . '/config/config.php';
header('Content-Type: text/plain; charset=utf-8');

echo "SCRIPT_NAME = " . ($_SERVER['SCRIPT_NAME'] ?? 'KOSONG') . PHP_EOL;
echo "REQUEST_URI = " . ($_SERVER['REQUEST_URI'] ?? 'KOSONG') . PHP_EOL;
echo "BASE_PATH = " . BASE_PATH . PHP_EOL;
echo "BASE_URL = " . BASE_URL . PHP_EOL;
