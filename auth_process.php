<?php
include 'config.php';

$action = $_GET['action'];

if ($action == 'register') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = ($_POST['pass']);

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $pass]);
    header("Location: index.php?page=login");

} elseif ($action == 'login') {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND mot_de_passe = ?");
    $stmt->execute([$email], [$pass]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        header("Location: index.php?page=home");
    } else {
        echo "Identifiants incorrects.";
    }
}
?>