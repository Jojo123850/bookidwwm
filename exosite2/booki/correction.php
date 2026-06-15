<?php
/**
 * Exemple de gestion des hébergements avec PDO
 */

// 1. Configuration de la connexion à la base de données
$host = 'localhost';
$db   = 'booki_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

/**
 * AJOUTER UN HÉBERGEMENT
 */
function addAccommodation($pdo, $name, $price, $rating, $image) {
    $sql = "INSERT INTO accommodations (name, price, rating, image) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$name, $price, $rating, $image]);
}

/**
 * MODIFIER UN HÉBERGEMENT
 */
function updateAccommodation($pdo, $id, $name, $price, $rating, $image) {
    $sql = "UPDATE accommodations SET name = ?, price = ?, rating = ?, image = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$name, $price, $rating, $image, $id]);
}

/**
 * SUPPRIMER UN HÉBERGEMENT
 */
function deleteAccommodation($pdo, $id) {
    $sql = "DELETE FROM accommodations WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

// Exemple d'utilisation pour une suppression via un paramètre GET
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    deleteAccommodation($pdo, $_GET['id']);
    header('Location: index.php');
    exit;
}
?>