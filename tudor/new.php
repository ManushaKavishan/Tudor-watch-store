<?php $page = 'new'; include 'includes/header.php'; require 'includes/products.php'; ?>
<main class="section">
  <div class="container">
    <h2 class="section-title">NEW ARRIVALS</h2>
    <div class="card-grid">
      <?php foreach (get_products(true) as $p): $price = number_format($p['price']); ?>
      <article class="card">
        <span class="badge">NEW</span>
        <img src="images/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
        <h3><?= e($p['name']) ?></h3>
        <p class="price">LKR <?= $price ?></p>
        <button class="cart-btn add-to-cart" aria-label="Add <?= e($p['name']) ?> to cart" data-name="<?= e($p['name']) ?>" data-price="<?= $price ?>">&#128722;</button>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
