<?php
class ApiController {
    public function search() {
        $q = $_GET['q'] ?? '';
        if (strlen($q) < 2) jsonResponse([]);
        $products = db()->prepare("SELECT id, name, slug, price FROM products WHERE name LIKE ? OR description LIKE ? LIMIT 8")->all("%$q%", "%$q%");
        jsonResponse($products);
    }

    public function recommendations($productId) {
        $userId = $_SESSION['user']['id'] ?? null;
        $ai = new AIEngine();
        $recommendations = $ai->getRecommendations($userId, $productId, 4);
        jsonResponse(['recommendations' => $recommendations]);
    }

    public function reviews() {
        if (!isset($_SESSION['user'])) jsonResponse(['error' => 'Please login to leave a review'], 401);
        $productId = intval($_POST['product_id'] ?? 0);
        $rating = intval($_POST['rating'] ?? 0);
        $comment = $_POST['comment'] ?? '';
        if (!$productId || !$rating) jsonResponse(['error' => 'Product ID and rating required'], 400);

        $existing = db()->prepare('SELECT id FROM reviews WHERE product_id = ? AND user_id = ?')->get($productId, $_SESSION['user']['id']);
        if ($existing) {
            db()->prepare('UPDATE reviews SET rating = ?, comment = ? WHERE id = ?')->run($rating, $comment, $existing['id']);
        } else {
            db()->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?,?,?,?)')->run($productId, $_SESSION['user']['id'], $rating, $comment);
        }
        jsonResponse(['success' => true]);
    }

    public function wishlist() {
        if (!isset($_SESSION['user'])) jsonResponse(['error' => 'Not authenticated'], 401);
        $items = db()->prepare('SELECT p.*, w.id as wishlist_id FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?')->all($_SESSION['user']['id']);
        jsonResponse(['items' => $items]);
    }

    public function wishlistAdd() {
        if (!isset($_SESSION['user'])) jsonResponse(['error' => 'Not authenticated'], 401);
        $productId = intval($_POST['product_id'] ?? 0);
        try {
            db()->prepare('INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?,?)')->run($_SESSION['user']['id'], $productId);
            jsonResponse(['success' => true]);
        } catch (Exception $e) {
            jsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    public function wishlistRemove() {
        if (!isset($_SESSION['user'])) jsonResponse(['error' => 'Not authenticated'], 401);
        db()->prepare('DELETE FROM wishlist WHERE user_id = ? AND product_id = ?')->run($_SESSION['user']['id'], intval($_POST['product_id'] ?? 0));
        jsonResponse(['success' => true]);
    }

    public function newsletter() {
        $email = $_POST['email'] ?? '';
        if (!$email) jsonResponse(['error' => 'Email required'], 400);
        try {
            db()->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)')->run($email);
            jsonResponse(['success' => true, 'message' => 'Thank you for subscribing!']);
        } catch (Exception $e) {
            jsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    public function couponValidate() {
        $code = $_POST['code'] ?? '';
        $subtotal = floatval($_POST['subtotal'] ?? 0);
        if (!$code) jsonResponse(['valid' => false, 'error' => 'No coupon code provided']);

        $coupon = db()->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1')->get(strtoupper($code));
        if (!$coupon) jsonResponse(['valid' => false, 'error' => 'Invalid coupon code']);
        if ($coupon['max_uses'] > 0 && $coupon['used_count'] >= $coupon['max_uses']) jsonResponse(['valid' => false, 'error' => 'Coupon has reached maximum usage limit']);
        if ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()) jsonResponse(['valid' => false, 'error' => 'Coupon has expired']);
        if ($subtotal < $coupon['min_order']) jsonResponse(['valid' => false, 'error' => 'Minimum order amount of $' . number_format($coupon['min_order'], 2) . ' required']);

        $discount = $coupon['discount_type'] === 'percentage' ? ($subtotal * $coupon['discount_value'] / 100) : $coupon['discount_value'];
        jsonResponse(['valid' => true, 'discount' => $discount, 'code' => $coupon['code'], 'discount_type' => $coupon['discount_type'], 'discount_value' => $coupon['discount_value']]);
    }

    public function reorder($orderId) {
        if (!isset($_SESSION['user'])) jsonResponse(['error' => 'Not authenticated'], 401);
        $items = db()->prepare('SELECT oi.product_id, oi.quantity FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.id = ? AND o.user_id = ?')
            ->all($orderId, $_SESSION['user']['id']);
        if (empty($items)) jsonResponse(['success' => false, 'error' => 'Order not found']);

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $skipped = [];
        foreach ($items as $item) {
            $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($item['product_id']);
            if (!$product || $product['stock'] == 0) {
                $skipped[] = $product ? $product['name'] : 'Unknown product';
                continue;
            }
            $found = false;
            foreach ($_SESSION['cart'] as &$cartItem) {
                if ($cartItem['id'] === $item['product_id']) {
                    $cartItem['qty'] = min($cartItem['qty'] + $item['quantity'], $product['stock']);
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = ['id' => $item['product_id'], 'qty' => min($item['quantity'], $product['stock'])];
            }
        }
        $count = array_sum(array_column($_SESSION['cart'], 'qty'));
        jsonResponse(['success' => true, 'count' => $count, 'skipped' => $skipped]);
    }

    public function tracking($orderId) {
        if (!isset($_SESSION['user'])) jsonResponse(['error' => 'Not authenticated'], 401);
        $order = db()->prepare('SELECT id, user_id FROM orders WHERE id = ?')->get($orderId);
        if (!$order || $order['user_id'] !== $_SESSION['user']['id']) jsonResponse(['error' => 'Order not found'], 404);
        $events = db()->prepare('SELECT * FROM tracking_events WHERE order_id = ? ORDER BY event_date ASC')->all($orderId);
        jsonResponse(['events' => $events]);
    }
}
