<?php
session_start();

// Handle Login
if(isset($_POST['login'])){
    $_SESSION['user'] = ['name'=>$_POST['username']];
    header("Location: index.php");
    exit;
}

// Handle logout
if(isset($_GET['logout'])){
    unset($_SESSION['user']);
    unset($_SESSION['cart']);
    header("Location: index.php");
    exit;
}

// Daftar produk
$products = [
    ['id'=>1,'name'=>'Pink & Yellow Dolls','price'=>7500000,'description'=>'Ghost','image_url'=>'assets/img/Pink & Yellow.jpg'],
    ['id'=>2,'name'=>'Blue Doll','price'=>3500000,'description'=>'Blue Doll','image_url'=>'assets/img/Blue.jpg'],
    ['id'=>3,'name'=>'Tea Pot Dolls','price'=>1200000,'description'=>'Doll','image_url'=>'assets/img/Tea Pot.jpg'],
    ['id'=>4,'name'=>'Ghost Doll','price'=>5200000,'description'=>'Doll','image_url'=>'assets/img/ghost.jpg'],
     ['id'=>5,'name'=>'Duo Hearts Doll','price'=>6300000,'description'=>'Doll','image_url'=>'assets/img/Heart.jpg'],
];

// Tambah ke cart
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
        <?php if(!empty($_SESSION['user'])): ?>
            <span>Halo, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
            <a href="index.php?logout=1">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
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