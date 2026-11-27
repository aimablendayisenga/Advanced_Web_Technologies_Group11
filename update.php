<?php
include __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = ['regno', 'firstname', 'lastname', 'location', 'email'];
foreach ($fields as $field) {
    if (!isset($_POST[$field]) || $_POST[$field] === '') {
        header('Location: index.php?error=save');
        exit;
    }
}

try {
    $pdo->prepare(
        'UPDATE students SET firstname = ?, lastname = ?, location = ?, email = ? WHERE regno = ?'
    )->execute([
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['location'],
        $_POST['email'],
        $_POST['regno'],
    ]);
    header('Location:index.php');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?error=' . ($e->getCode() == 23000 ? 'duplicate' : 'save'));
    exit;
}
