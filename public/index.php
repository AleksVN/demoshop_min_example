<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Category.php';
require_once __DIR__ . '/../src/Product.php';

use App\Database;
use App\Category;
use App\Product;

$pdo = Database::getConnection();
$categoryModel = new Category($pdo);
$productModel = new Product($pdo);

$selectedCategory = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : null;
$selectedSort = $_GET['sort'] ?? 'new';

$categories = $categoryModel->all();
$products = $productModel->getList($selectedCategory, $selectedSort);

$jsInitial = json_encode([
    'categories' => $categories,
    'products' => $products,
    'selectedCategory' => $selectedCategory,
    'selectedSort' => $selectedSort
], JSON_UNESCAPED_UNICODE);
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Категорії і товари — Demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <div class="row">
    <div class="col-md-3">
      <h5>Категорії</h5>
      <ul class="list-group" id="categories-list"></ul>
    </div>
    <div class="col-md-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Товари</h5>
        <div>
          <select id="sort-select" class="form-select">
            <option value="cheap">Спочатку дешевші</option>
            <option value="alpha">По алфавіту</option>
            <option value="new">Спочатку нові</option>
          </select>
        </div>
      </div>

      <div id="products-list" class="row g-3"></div>
    </div>
  </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="productModalLabel">Товар</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="product-modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрити</button>
        <button type="button" class="btn btn-primary">Оформити</button>
      </div>
    </div>
  </div>
</div>

<script>
  window.__INITIAL__ = <?php echo $jsInitial; ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
