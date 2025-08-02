<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../includes/db.php';

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM autores");
    $autores = $stmt->fetchColumn();
} catch (PDOException $e) {
    $autores = 0;
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM titulos");
    $libros = $stmt->fetchColumn();
} catch (PDOException $e) {
    $libros = 0;
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM contacto");
    $contactos = $stmt->fetchColumn();
} catch (PDOException $e) {
    $contactos = 0;
}

header('Content-Type: application/json');
echo json_encode([
    'authors' => $autores,
    'books' => $libros,
    'contact' => $contactos
]);
