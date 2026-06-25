<?php
require_once 'pdo.php';
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY name ASC");
$products = $stmt->fetchAll();
?>

<section class="page-header">
    <div class="container">
        <h1>Our Shoe Collection</h1>
        <p>Premium footwear curated just for you.</p>
    </div>
</section>

<section class="products-section">
    <div class="container">
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>">
                        <div class="overlay">
                            <button class="btn btn-view-more">Quick View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="brand"><?php echo h($product['brand']); ?></span>
                        <h3><?php echo h($product['name']); ?></h3>
                        <p class="description"><?php echo h($product['description']); ?></p>
                        <div class="product-footer">
                            <span class="price">$<?php echo h($product['price']); ?></span>
                            <button class="btn btn-add"><i class="fas fa-shopping-cart"></i> Add</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
