<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Category.php';
require_once __DIR__ . '/../src/Product.php';

use App\Database;
use App\Category;
use App\Product;

header('Content-Type: application/json; charset=utf-8');
$pdo = Database::getConnection();
$categoryModel = new Category($pdo);
$productModel = new Product($pdo);

$action = $_GET['action'] ?? 'products';

if ($action === 'products') {
    $cat = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : null;
    $sort = $_GET['sort'] ?? 'new';
    $products = $productModel->getList($cat, $sort);
    echo json_encode(['products' => $products], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'product') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $product = $productModel->find($id);
    if ($product) echo json_encode(['product' => $product], JSON_UNESCAPED_UNICODE);
    else echo json_encode(['error' => 'Not found']);
    exit;
}

if ($action === 'categories') {
    $cats = $categoryModel->all();
    echo json_encode(['categories' => $cats], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'bad request']);
