<?php
session_start();
require_once '../dbCon.php';

if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'admin') {
    header('Location: ...HTML5Froms/Login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
$role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_SPECIAL_CHARS);

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("INSERT INTO UserT (username, passwordHash, email, role) VALUES 
(:username, :passwordHash, :email, :email)");

$stmt->execute([
    ':username' => $username,
    ':passwordHash' => $passwordHash,
    ':email' => $email,
    ':role' => $role
]);

}

?>