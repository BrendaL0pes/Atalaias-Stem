<?php
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

try {
    $count = (int) db()->query('SELECT COUNT(*) FROM skills')->fetchColumn();
    echo 'ok - skills: ' . $count;
} catch (PDOException $e) {
    echo 'codigo: ' . $e->getCode();
}
