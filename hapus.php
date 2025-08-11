<?php
require 'koneksi.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM contact WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header("Location: index.php");
}
