<?php
session_start();

if(empty($_SESSION['cart'])){
    echo "<p>Keranjang kosong. <a href='index.php'>Belanja sekarang</a></p>";
    exit;
}

// Hitung total
$total = 0;
foreach($_SESSION['cart'] as $c){
    $total += $c['price']*$c['quantity'];
}

// Konfirmasi checkout
if(isset($_POST['checkout'])){
    unset($_SESSION['cart']);
    echo "<p>Pesanan berhasil! <a href='index.php'>Kembali ke toko</a></p>";
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Checkout</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
<h1>Checkout</h1>
<p>Total Belanja: Rp <?php echo number_format($total,0,',','.'); ?></p>
<form method="post">
<button type="submit" name="checkout" class="btn">Konfirmasi Pesanan</button>
</form>
</main>
</body>
</html>