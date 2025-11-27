<?php
require 'config/config.php';

try {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM hewan WHERE id=:id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header("Location: index.php?status=deleted");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
