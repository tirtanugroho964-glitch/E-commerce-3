<?php
session_start();

// Daftar produk (array PHP)
$products = [
    ['id'=>1,'name'=>'Sepatu Nike','price'=>500.000,'description'=>'Doll','image_url'=>'assets/img/Pink & Yellow.jpg'],
    ['id'=>2,'name'=>'Hp Realme 10 pro 5G','price'=>3500000,'description'=>'Blue Doll','image_url'=>'assets/img/Blue.jpg'],
    ['id'=>3,'name'=>'Tas Sekolah','price'=>150.000,'description'=>'Doll','image_url'=>'assets/img/Tea Pot.jpg'],
    ['id'=>4,'name'=>'Jam Tangan','price'=>100.000,'description'=>'Doll','image_url'=>'assets/img/ghost.jpg'], 
    ['id'=>5,'name'=>'Kemeja','price'=>120.000,'description'=>'Doll','image_url'=>'img/kemejaga.jpeg']
];

// Handle add to cart
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add_cart'])){
    $id = intval($_POST['product_id']);
    $qty = 1;
    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]['quantity'] += $qty;
    } else {
        foreach($products as $p){
            if($p['id']==$id){
                $_SESSION['cart'][$id] = $p;
                $_SESSION['cart'][$id]['quantity'] = $qty;
            }
        }
    }
    header("Location: index.php");
    exit;
}

// Hitung total cart
$cart_count = 0;
if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $c) $cart_count += $c['quantity'];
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
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
    <a href="cart.php">Cart (<?php echo $cart_count; ?>)</a>
</nav>

</header>
<main class="container">
<h1>Product</h1>
<div class="grid">
<?php foreach($products as $p): ?>
<div class="card">
    <div class="thumb"><img src="<?php echo $p['image_url']; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>"></div>
    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
    <p class="price">Rp <?php echo number_format($p['price'],0,',','.'); ?></p>
    <form method="post">
        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
        <button type="submit" name="add_cart" class="btn">Tambah ke Keranjang</button>
    </form>
</div>
<?php endforeach; ?>
</div>
</main>
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Mini Shop</p>
</footer>
</body>
</html>