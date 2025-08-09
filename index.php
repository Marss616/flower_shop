<?php
require_once 'config.php'; // must create $db = new PDO(...)

$selectedCat = $_GET['cat'] ?? 'All';

// Get categories (distinct)
$categoriesStmt = $db->query("SELECT 'All' AS cat
UNION ALL
SELECT DISTINCT category AS cat FROM products WHERE is_active=1 ORDER BY cat");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

// Get products (optionally filtered)
if ($selectedCat && $selectedCat !== 'All') {
    $stmt = $db->prepare("SELECT id, title, price_cents, image_path, category, badge
                          FROM products
                          WHERE is_active=1 AND category = ?
                          ORDER BY created_at DESC");
    $stmt->execute([$selectedCat]);
} else {
    $stmt = $db->query("SELECT id, title, price_cents, image_path, category, badge
                        FROM products
                        WHERE is_active=1
                        ORDER BY created_at DESC");
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Fiorella-ish | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets\css\styles.css">
</head>
<body>

<!-- Header -->
<header class="header">
  <div class="container header__top">
    <div>Free shipping over $50</div>
    <div>
      <a href="#" aria-label="Search">🔎</a>
      <a href="login.php" style="margin-left:12px">Login</a>
      <a href="registration.php" style="margin-left:12px">Sign Up</a>
      <a href="logout.php" style="margin-left:12px">Sign Out</a>
      <a href="cart.php" style="margin-left:12px">Cart (0)</a>
    </div>
  </div>

  <div class="container header__brand">
    <div class="brand__logo">FIORELLO</div>
    <nav class="brand__nav" aria-label="Primary">
      <ul>
        <li><a href="#" class="is-active">Home</a></li>
        <li><a href="#">Pages</a></li>
        <li><a href="#">Shop</a></li>
        <li><a href="#">Portfolio</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Elements</a></li>
      </ul>
    </nav>
  </div>
</header>

<!-- Hero -->
<section class="hero">
  <div class="container hero__wrap">
    <div>
      <div class="hero__eyebrow">Send <span style="color:#e11d48">flowers</span> like</div>
      <h1 class="hero__title">you mean it.</h1>
      <p class="hero__subtitle">
        Whether it's for a wedding, a thank-you, or just because—our flowers make it special.
      </p>
      <p style="margin-top:18px">
        <a class="btn btn-primary" href="#shop">Shop now</a>
      </p>
    </div>
    <div>
      <img class="hero__image" src="assets/img/flower.png" alt="Pink tulips" />
    </div>
  </div>
</section>

<!-- Filters -->
<section class="container" id="shop">
  <div class="filters">
    <ul class="filter__list" role="tablist" aria-label="Categories">
      <?php foreach ($categories as $i => $cat): ?>
        <li>
          <button class="filter__btn" data-filter="<?= htmlspecialchars($cat) ?>" aria-selected="<?= $i===0 ? 'true' : 'false' ?>">
            <?= htmlspecialchars($cat) ?>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="filter__tools">
      <button class="filter__btn">Filter ▾</button>
    </div>
  </div>

  <!-- Product grid -->
    <div class="grid" id="productGrid">
    <?php foreach ($products as $p): ?>
        <article class="card" data-cat="<?= htmlspecialchars($p['category']) ?>">
        <div style="position:relative">
            <?php if (!empty($p['badge'])): ?>
            <span class="badge"><?= htmlspecialchars($p['badge']) ?></span>
            <?php endif; ?>
            <img class="card__media" src="<?= htmlspecialchars($p['image_path']) ?>"
                alt="<?= htmlspecialchars($p['title']) ?>">
        </div>
        <div class="card__body">
            <h3><?= htmlspecialchars($p['title']) ?></h3>
            <div class="card__price">
            $<?= number_format($p['price_cents'] / 100, 2) ?>
            </div>
        </div>
        </article>
    <?php endforeach; ?>
    </div>
</section>


<!-- Footer -->
<footer class="footer">
  <div class="container footer__content">
    <div>© <?= date('Y') ?> Fiorello. All rights reserved.</div>
    <div>
      <a href="#">Privacy</a> ·
      <a href="#">Terms</a> ·
      <a href="#">Contact</a>
    </div>
  </div>
</footer>

<script>
const buttons = document.querySelectorAll('[data-filter]');
const cards = document.querySelectorAll('#productGrid .card');

<ul class="filter__list" aria-label="Categories">
  <?php foreach ($categories as $cat): ?>
    <?php $active = ($cat === ($selectedCat ?? 'All')); ?>
    <li>
      <a class="filter__btn<?= $active ? ' is-active' : '' ?>"
         href="?cat=<?= urlencode($cat) ?>">
        <?= htmlspecialchars($cat) ?>
      </a>
    </li>
  <?php endforeach; ?>
</ul>

</body>
</html>
