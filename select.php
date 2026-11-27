<?php
include __DIR__ . '/connection.php';

$edit = null;
$students = [];

try {
    if (isset($_GET['edit'])) {
        $statement = $pdo->prepare('SELECT * FROM students WHERE regno = ?');
        $statement->execute([$_GET['edit']]);
        $edit = $statement->fetch();
    }

    $students = $pdo->query('SELECT * FROM students ORDER BY regno')->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'Could not load students.';
}
