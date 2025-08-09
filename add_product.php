<?php
// add_product.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'config.php'; // provides $db (PDO)

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = trim($_POST['title'] ?? '');
    $price     = floatval($_POST['price'] ?? 0); // dollars (e.g., 39.00)
    $category  = trim($_POST['category'] ?? '');
    $badge     = trim($_POST['badge'] ?? '');
    $price_cents = (int) round($price * 100);

    // Basic validation
    if (!$title || $price_cents <= 0 || !$category) {
        $msg = 'Missing title/price/category.';
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $msg = 'Image upload failed.';
    } else {
        // Save image
        $uploadDir = __DIR__ . '/assets/img/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
            $msg = 'Invalid image type. Use JPG/PNG/WebP.';
        } else {
            $basename = preg_replace('/[^a-z0-9\-]+/i','-', strtolower(pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)));
            $filename = $basename . '-' . uniqid() . '.' . $ext;
            $destFs   = $uploadDir . $filename;              // filesystem path
            $destWeb  = 'assets/img/' . $filename;           // URL path

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $destFs)) {
                $msg = 'Could not save uploaded file.';
            } else {
                try {
                    $sql = "INSERT INTO products (title, price_cents, image_path, category, badge, is_active)
                            VALUES (?, ?, ?, ?, ?, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$title, $price_cents, $destWeb, $category, $badge ?: null]);
                    $msg = 'Product added ✔';
                } catch (PDOException $e) {
                    $msg = 'DB error: ' . $e->getMessage();
                }
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Product</title>
  <link rel="stylesheet" href="styles.css">
  <style>.form{max-width:560px;margin:24px auto;background:#fff;border:1px solid #eee;border-radius:12px;padding:20px}</style>
</head>
<body>
  <div class="form">
    <h2>Add Flower</h2>
    <?php if ($msg): ?><p class="alert"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <label>Title
        <input class="form-control" type="text" name="title" required>
      </label>
      <label>Price (AUD)
        <input class="form-control" type="number" step="0.01" min="0" name="price" placeholder="39.00" required>
      </label>
      <label>Category
        <input class="form-control" type="text" name="category" placeholder="Popular / Greens / Cactuses" required>
      </label>
      <label>Badge (optional)
        <input class="form-control" type="text" name="badge" placeholder="Sale / New">
      </label>
      <label>Image
        <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
      </label>
      <br>
      <button class="btn btn-primary" type="submit">Add Product</button>
      <a class="btn" href="index.php" style="margin-left:8px">Back</a>
    </form>
  </div>
</body>
</html>
