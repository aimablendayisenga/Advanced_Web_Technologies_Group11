<?php
include __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_POST['regno']) || $_POST['regno'] === '') {
    header('Location: index.php?error=save');
    exit;
}

try {
    $pdo->prepare('DELETE FROM students WHERE regno = ?')->execute([$_POST['regno']]);
    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?error=save');
    exit;
}
