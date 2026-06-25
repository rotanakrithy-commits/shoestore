<?php
require_once 'pdo.php';
include 'header.php';
?>

<section class="hero">
    <div class="container hero-content">
        <h1>Step Into Style and Security</h1>
        <p>Explore our exclusive collection of premium footwear with the peace of mind you deserve.</p>
        <div class="hero-btns">
            <a href="products.php" class="btn btn-primary">Shop Now</a>
            <a href="about.php" class="btn btn-secondary">Learn More</a>
        </div>
    </div>
</section>

<section class="featured">
    <div class="container">
        <h2 class="section-title">Featured Collection</h2>
        <div class="featured-grid">
            <?php
            // Fetch 3 featured products
            $stmt = $pdo->query("SELECT * FROM products LIMIT 3");
            while ($row = $stmt->fetch()):
            ?>
            <div class="product-card featured-card">
                <div class="product-image">
                    <img src="<?php echo h($row['image']); ?>" alt="<?php echo h($row['name']); ?>">
                </div>
                <div class="product-info">
                    <span class="brand"><?php echo h($row['brand']); ?></span>
                    <h3><?php echo h($row['name']); ?></h3>
                    <p class="price">$<?php echo h($row['price']); ?></p>
                    <a href="products.php" class="btn-view">View Details</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="intro">
    <div class="container intro-content">
        <div class="intro-text">
            <h2>Why Choose ShoeStore?</h2>
            <p>We combine the latest trends in footwear with state-of-the-art security for your shopping experience. Our portal is built with modern technologies to ensure your data is always protected.</p>
            <ul>
                <li><i class="fas fa-check-circle"></i> Secure Authentication</li>
                <li><i class="fas fa-check-circle"></i> Premium Quality Products</li>
                <li><i class="fas fa-check-circle"></i> Responsive Design</li>
                <li><i class="fas fa-check-circle"></i> Fast & Reliable Service</li>
            </ul>
        </div>
        <div class="intro-image">
            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&q=80&w=600" alt="Shoe Store Interior">
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
