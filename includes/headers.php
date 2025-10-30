<?php
if(session_status() == PHP_SESSION_NONE) session_start();
require_once 'db.php';
$cart_count = 0;
if(!empty($_SESSION['user'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM carts WHERE id_user=?");
    $stmt->execute([$_SESSION['user']['id_user']]);
    $cart_count = $stmt->fetch()['total'] ?? 0;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Mini Shop</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
  <a class="brand" href="index.php">Mini Shop</a>
  <nav>
    <a href="index.php">Home</a>
    <a href="cart.php">Cart (<?php echo $cart_count; ?>)</a>
    <?php if(!empty($_SESSION['user'])): ?>
        <span>Hello, <?php echo htmlspecialchars($_SESSION['user']['username']); ?></span>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">