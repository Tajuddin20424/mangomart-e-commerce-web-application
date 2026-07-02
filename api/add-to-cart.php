<?php
// api/add-to-cart.php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cart.php';

$auth = new Auth();
$data = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$auth->isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first']); // Login na thakle DB update hobe na
        exit;
    }
    
    $user_id = $_SESSION['user_id']; // Session check
    $product_id = $data['product_id'] ?? 0;
    $quantity_kg = $data['quantity_kg'] ?? 1;
    
    $cart = new Cart();
    $result = $cart->addToCart($user_id, $product_id, $quantity_kg); // Cart class call
    echo json_encode($result);
}
?>