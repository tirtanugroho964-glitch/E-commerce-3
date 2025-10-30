<?php
session_start();
if(isset($_POST['register'])){
    $_SESSION['user'] = ['name'=>$_POST['username']];
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
<h1>Register</h1>
<form method="post">
    <label>Username: <input type="text" name="username" required></label>
    <button type="submit" name="register" class="btn">Register</button>
</form>
<p><a href="index.php">Kembali ke Home</a></p>
</main>
</body>
</html>