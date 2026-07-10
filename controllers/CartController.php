<?php
class CartController {
    public function index() {
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        $errors = [];
        foreach ($cart as $key => $item) {
            $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($item['id']);
            if (!$product) {
                unset($_SESSION['cart'][$key]);
                continue;
            }
            if ($product['stock'] == 0) {
                $errors[] = ['name' => $product['name'], 'msg' => 'This item is out of stock and has been removed.'];
                unset($_SESSION['cart'][$key]);
                continue;
            }
            if ($item['qty'] > $product['stock']) {
                $_SESSION['cart'][$key]['qty'] = $product['stock'];
                $item['qty'] = $product['stock'];
                $errors[] = ['name' => $product['name'], 'msg' => 'Only ' . $product['stock'] . ' available. Quantity adjusted.'];
            }
            $product['qty'] = $item['qty'];
            $items[] = $product;
        }
        $subtotal = array_sum(array_map(function($i) { return $i['price'] * $i['qty']; }, $items));
        $shipping = $subtotal > 100 ? 0 : 9.99;
        render('cart', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping, 'stockErrors' => $errors, 'error' => $_GET['error'] ?? null]);
    }

    public function add() {
        $id = intval($_POST['id'] ?? 0);
        $qty = max(1, intval($_POST['qty'] ?? 1));
        $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($id);
        if (!$product || $product['stock'] == 0) {
            $count = array_sum(array_column($_SESSION['cart'] ?? [], 'qty'));
            if ($this->isJson()) jsonResponse(['success' => false, 'error' => $product ? 'Out of stock' : 'Product not found', 'count' => $count]);
            redirect('/cart?error=' . urlencode($product ? 'This item is out of stock' : 'Product not found'));
        }
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] === $id) {
                $newQty = $item['qty'] + $qty;
                if ($newQty > $product['stock']) {
                    if ($this->isJson()) jsonResponse(['success' => false, 'error' => "Only {$product['stock']} available", 'count' => array_sum(array_column($_SESSION['cart'], 'qty'))]);
                    redirect('/cart?error=' . urlencode("Only {$product['stock']} of \"{$product['name']}\" available"));
                }
                $item['qty'] = $newQty;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = ['id' => $id, 'qty' => $qty];
        }
        $count = array_sum(array_column($_SESSION['cart'], 'qty'));
        if ($this->isJson()) jsonResponse(['success' => true, 'count' => $count]);
        redirect('/cart');
    }

    public function update() {
        $id = intval($_POST['id'] ?? 0);
        $qty = intval($_POST['qty'] ?? 0);
        if (!isset($_SESSION['cart'])) redirect('/cart');
        if ($qty <= 0) {
            $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($i) => $i['id'] !== $id));
        } else {
            $product = db()->prepare('SELECT stock FROM products WHERE id = ?')->get($id);
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] === $id) {
                    $item['qty'] = $product && $qty > $product['stock'] ? $product['stock'] : $qty;
                    break;
                }
            }
        }
        redirect('/cart');
    }

    public function remove($id) {
        if (isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($i) => $i['id'] !== intval($id)));
        }
        redirect('/cart');
    }

    public function checkout() {
        requireAuth();
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        foreach ($cart as $item) {
            $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($item['id']);
            if ($product) { $product['qty'] = $item['qty']; $items[] = $product; }
        }
        if (empty($items)) redirect('/cart');
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));
        $shipThresh = floatval(getSetting('shipping_threshold') ?: 100);
        $shipCost = floatval(getSetting('shipping_cost') ?: 9.99);
        $shipping = $subtotal > $shipThresh ? 0 : $shipCost;
        $taxRate = floatval(getSetting('tax_rate') ?: 0);
        $tax = $subtotal * $taxRate / 100;
        render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping + $tax, 'error' => null]);
    }

    public function checkoutPost() {
        requireAuth();
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        foreach ($cart as $item) {
            $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($item['id']);
            if ($product) { $product['qty'] = $item['qty']; $items[] = $product; }
        }
        if (empty($items)) redirect('/cart');

        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));
        $shipThresh = floatval(getSetting('shipping_threshold') ?: 100);
        $shipCost = floatval(getSetting('shipping_cost') ?: 9.99);
        $shipping = $subtotal > $shipThresh ? 0 : $shipCost;

        $discount = 0;
        $couponCode = $_POST['coupon_code'] ?? '';
        if ($couponCode) {
            $coupon = db()->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1')->get(strtoupper($couponCode));
            if ($coupon && (!$coupon['expires_at'] || strtotime($coupon['expires_at']) >= time()) && ($coupon['max_uses'] == 0 || $coupon['used_count'] < $coupon['max_uses']) && $subtotal >= $coupon['min_order']) {
                $discount = $coupon['discount_type'] === 'percentage' ? ($subtotal * $coupon['discount_value'] / 100) : $coupon['discount_value'];
                db()->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?')->run($coupon['id']);
            }
        }

        $taxRate = floatval(getSetting('tax_rate') ?: 0);
        $tax = $subtotal * $taxRate / 100;
        $total = max(0, $subtotal + $shipping + $tax - $discount);
        $shippingAddress = $_POST['shipping_address'] ?? '';
        $paymentMethod = $_POST['payment_method'] ?? 'cod';
        $notes = $_POST['notes'] ?? '';

        if (!$shippingAddress) {
            render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping + $tax, 'error' => 'Shipping address is required']);
            return;
        }

        foreach ($items as $item) {
            $fresh = db()->prepare('SELECT stock FROM products WHERE id = ?')->get($item['id']);
            if (!$fresh || $fresh['stock'] < $item['qty']) {
                $maxAvail = $fresh ? $fresh['stock'] : 0;
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping + $tax, 'error' => "\"{$item['name']}\" has insufficient stock. " . ($maxAvail > 0 ? "Only $maxAvail available." : 'This item is out of stock.') . ' Please adjust your cart.']);
                return;
            }
        }

        $paymentStatus = 'pending';
        $finalNotes = $notes;

        if ($paymentMethod === 'card') {
            $cardNumber = preg_replace('/\s/', '', $_POST['card_number'] ?? '');
            $cardName = trim($_POST['card_name'] ?? '');
            $cardExpiry = trim($_POST['card_expiry'] ?? '');
            $cardCvv = trim($_POST['card_cvv'] ?? '');

            if (!$cardNumber || !$cardName || !$cardExpiry || !$cardCvv) {
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping, 'error' => 'All card fields are required']);
                return;
            }
            if (strlen($cardNumber) !== 16 || !ctype_digit($cardNumber)) {
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping, 'error' => 'Invalid card number. Must be 16 digits.']);
                return;
            }
            if (!luhnCheck($cardNumber)) {
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping, 'error' => 'Invalid card number. Please check and try again.']);
                return;
            }
            if (!preg_match('/^\d{2}\/\d{2}$/', $cardExpiry)) {
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping, 'error' => 'Invalid expiry date. Use MM/YY format.']);
                return;
            }
            if (strlen($cardCvv) < 3) {
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping, 'error' => 'Invalid CVV.']);
                return;
            }

            $cardType = detectCardType($cardNumber);
            $lastFour = substr($cardNumber, -4);
            $finalNotes = "Card payment: $cardType ending in $lastFour | $cardName | Exp: $cardExpiry" . ($notes ? " | $notes" : "");
            $paymentStatus = 'paid';
        }

        if ($paymentMethod === 'paypal') {
            $paypalEmail = trim($_POST['paypal_email'] ?? '');
            if (!$paypalEmail || !filter_var($paypalEmail, FILTER_VALIDATE_EMAIL)) {
                render('checkout', ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'tax' => $tax, 'total' => $subtotal + $shipping, 'error' => 'A valid PayPal email address is required']);
                return;
            }
            $finalNotes = "PayPal payment: $paypalEmail" . ($notes ? " | $notes" : "");
            $paymentStatus = 'paid';
        }

        $orderNumber = 'MED-' . time() . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $orderStatus = ($paymentMethod === 'card' || $paymentMethod === 'paypal') ? 'processing' : 'pending';

        $result = db()->prepare('INSERT INTO orders (user_id, order_number, total, subtotal, shipping, tax, payment_method, payment_status, shipping_address, notes, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->run(
            $_SESSION['user']['id'], $orderNumber, $total, $subtotal, $shipping, $tax, $paymentMethod, $paymentStatus, $shippingAddress, $finalNotes, $orderStatus
        );
        $orderId = $result['lastInsertRowid'];

        foreach ($items as $item) {
            $itemResult = db()->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) VALUES (?,?,?,?,?,?)')->run($orderId, $item['id'], $item['name'], $item['price'], $item['qty'], $item['price'] * $item['qty']);
            $orderItemId = $itemResult['lastInsertRowid'];
            $oldStock = $item['stock'];
            $newStock = $oldStock - $item['qty'];
            db()->prepare('UPDATE products SET stock = ? WHERE id = ? AND stock >= ?')->run($newStock, $item['id'], $item['qty']);
            db()->prepare('INSERT INTO inventory_log (product_id, user_id, type, quantity, stock_before, stock_after, reference_type, reference_id) VALUES (?,?,?,?,?,?,?,?)')
                ->run($item['id'], $_SESSION['user']['id'], 'outbound', -$item['qty'], $oldStock, $newStock, 'order', $orderId);

            if ($item['prescription_required']) {
                $availableLots = db()->prepare('SELECT * FROM lot_items WHERE product_id = ? AND status = ? ORDER BY expiration_date ASC LIMIT ?')->all($item['id'], 'available', $item['qty']);
                $allocated = 0;
                foreach ($availableLots as $lot) {
                    $take = min($lot['quantity'], $item['qty'] - $allocated);
                    db()->prepare('UPDATE lot_items SET status = ?, order_item_id = ? WHERE id = ?')->run('allocated', $orderItemId, $lot['id']);
                    $allocated += $take;
                    if ($allocated >= $item['qty']) break;
                }
            }
        }

        $_SESSION['cart'] = [];
        redirect('/account?order=' . $orderNumber);
    }

    private function isJson() {
        return (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'json') !== false);
    }
}
