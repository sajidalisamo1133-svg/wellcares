<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function getCartTotal($cart) {
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

switch($action) {
    case 'add':
        $name = $_POST['name'] ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $image = $_POST['image'] ?? '';
        $quantity = intval($_POST['quantity'] ?? 1);
        
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['name'] === $name) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['cart'][] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => $quantity
            ];
        }
        
        echo json_encode([
            'success' => true,
            'cart' => $_SESSION['cart'],
            'total' => getCartTotal($_SESSION['cart']),
            'count' => count($_SESSION['cart'])
        ]);
        break;
        
    case 'get':
        echo json_encode([
            'cart' => $_SESSION['cart'],
            'total' => getCartTotal($_SESSION['cart']),
            'count' => count($_SESSION['cart'])
        ]);
        break;
        
    case 'remove':
        $index = intval($_POST['index'] ?? -1);
        if ($index >= 0 && $index < count($_SESSION['cart'])) {
            array_splice($_SESSION['cart'], $index, 1);
        }
        echo json_encode([
            'success' => true,
            'cart' => $_SESSION['cart'],
            'total' => getCartTotal($_SESSION['cart']),
            'count' => count($_SESSION['cart'])
        ]);
        break;
        
    case 'update':
        $index = intval($_POST['index'] ?? -1);
        $quantity = max(1, intval($_POST['quantity'] ?? 1));
        if ($index >= 0 && $index < count($_SESSION['cart'])) {
            $_SESSION['cart'][$index]['quantity'] = $quantity;
        }
        echo json_encode([
            'success' => true,
            'cart' => $_SESSION['cart'],
            'total' => getCartTotal($_SESSION['cart']),
            'count' => count($_SESSION['cart'])
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>