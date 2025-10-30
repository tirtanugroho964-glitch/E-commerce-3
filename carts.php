<?php
session_start();

if(isset($_POST['clear_cart'])){
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Hitung total
$total = 0;
if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $c){
        $total += $c['price'] * $c['quantity'];
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Keranjang</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
    <a class="brand" href="index.php">Mini Shop</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart (<?php echo !empty($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
    </nav>
</header>
<main class="container">
<h1>Keranjang</h1>
<?php if(empty($_SESSION['cart'])): ?>
<p>Keranjang kosong. <a href="index.php">Belanja sekarang</a></p>
<?php else: ?>
<table class="cart-table">
<thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
<tbody>
<?php foreach($_SESSION['cart'] as $c): ?>
<tr>
<td><?php echo htmlspecialchars($c['name']); ?></td>
<td>Rp <?php echo number_format($c['price'],0,',','.'); ?></td>
<td><?php echo $c['quantity']; ?></td>
<td>Rp <?php echo number_format($c['price']*$c['quantity'],0,',','.'); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<p class="total">Total: Rp <?php echo number_format($total,0,',','.'); ?></p>
<form method="post">
    <button type="submit" name="clear_cart" class="btn">Kosongkan Keranjang</button>
    <a href="checkout.php" class="btn">Checkout</a>
</form>
<?php endif; ?>
</main>
</body>
</html>