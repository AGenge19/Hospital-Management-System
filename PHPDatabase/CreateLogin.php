<?php
session_start();
require_once '../dbCon.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
$role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_SPECIAL_CHARS);

$stmt = $pdo->prepare("SELECT userId, username, passwordHASH, role, FROM UserT
WHERE username = :username AND role = :role ");

$stmt->execute([':username' => $username, 'role' => ['passwordHash']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['passwordHash'])) {
    $_SESSION['userid'] = $user['userId'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'patient') {
        header('Location: ../HTML5Froms/[atient_dashboard.html');
    } else if ($user['role'] === 'doctor') {
        header(Location: ../HTML5Froms/doctor_dahsboard.html);
    } else {
        head('Location: ../HTML5Froms/admin_panel.html');
    }
    exit();
} else {
    $_SESSION['error'] = 'Invalid username. password, or role';
    header('Locatiom: ..?HTML5Forms/login.html');
    exit();
}

}

?>