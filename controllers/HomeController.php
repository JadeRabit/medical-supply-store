<?php
class HomeController {
    public function index() {
        $featured = db()->prepare('SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 8')->all();
        $categories = db()->prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c')->all();
        $latest = db()->prepare('SELECT * FROM products ORDER BY created_at DESC LIMIT 4')->all();
        $banners = db()->prepare('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC')->all();
        $landingReviews = db()->prepare('
            SELECT r.rating, r.comment, r.created_at, u.name as user_name, p.name as product_name, p.slug as product_slug
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            JOIN products p ON r.product_id = p.id
            ORDER BY RAND() LIMIT 4
        ')->all();

        render('index', compact('featured', 'categories', 'latest', 'banners', 'landingReviews'));
    }

    public function account() {
        requireAuth();
        $userId = $_SESSION['user']['id'];
        $orders = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC')->all($userId);
        $orderCount = count($orders);
        $wishlistItems = db()->prepare('SELECT p.*, w.id as wishlist_id FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?')->all($userId);
        $wishlistCount = count($wishlistItems);
        $reviewCount = db()->prepare('SELECT COUNT(*) as c FROM reviews WHERE user_id = ?')->get($userId)['c'];
        $addresses = db()->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC')->all($userId);
        $addressCount = count($addresses);

        $activity = db()->prepare('
            (SELECT \'order\' as type, CONCAT(\'Placed order #\', order_number) as text, created_at as date FROM orders WHERE user_id = ?)
            UNION ALL
            (SELECT \'review\' as type, \'Reviewed a product\' as text, created_at as date FROM reviews WHERE user_id = ?)
            UNION ALL
            (SELECT \'wishlist\' as type, \'Added item to wishlist\' as text, created_at as date FROM wishlist WHERE user_id = ?)
            ORDER BY date DESC LIMIT 5
        ')->all($userId, $userId, $userId);
        $activity = array_map(function($a) {
            $icons = ['order' => 'fa-shopping-bag', 'review' => 'fa-star', 'wishlist' => 'fa-heart'];
            $a['icon'] = $icons[$a['type']] ?? 'fa-circle';
            return $a;
        }, $activity);

        $tab = $_GET['tab'] ?? 'profile';
        $successMsg = $_GET['success'] ?? ($_GET['order'] ? 'Order #' . $_GET['order'] . ' placed successfully!' : null);
        $errorMsg = $_GET['error'] ?? null;

        render('account', compact('orders', 'orderCount', 'wishlistItems', 'wishlistCount', 'reviewCount', 'addresses', 'addressCount', 'activity', 'tab', 'successMsg', 'errorMsg'));
    }

    public function accountPost() {
        requireAuth();
        $userId = $_SESSION['user']['id'];
        $action = $_POST['_action'] ?? '';

        if ($action === 'profile') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            if (!$name || !$email) redirect('/account?error=Name and email are required');
            db()->prepare('UPDATE users SET name=?, email=?, phone=?, address=? WHERE id=?')->run($name, $email, $phone, $address, $userId);
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            redirect('/account?success=Profile updated successfully');

        } elseif ($action === 'password') {
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if (!$current || !$new || !$confirm) redirect('/account?error=All password fields are required');
            if ($new !== $confirm) redirect('/account?error=New passwords do not match');
            if (strlen($new) < 6) redirect('/account?error=Password must be at least 6 characters');
            $user = db()->prepare('SELECT * FROM users WHERE id = ?')->get($userId);
            if (!$user || !password_verify($current, $user['password'])) redirect('/account?error=Current password is incorrect');
            $hashed = password_hash($new, PASSWORD_BCRYPT);
            db()->prepare('UPDATE users SET password=? WHERE id=?')->run($hashed, $userId);
            redirect('/account?success=Password changed successfully');

        } elseif ($action === 'address_add') {
            $label = $_POST['label'] ?? 'Home';
            $street = $_POST['street'] ?? '';
            $city = $_POST['city'] ?? '';
            $state = $_POST['state'] ?? '';
            $zip = $_POST['zip'] ?? '';
            $country = $_POST['country'] ?? 'US';
            $isDefault = isset($_POST['is_default']) ? 1 : 0;
            if (!$street || !$city || !$state || !$zip) redirect('/account?error=Street, city, state, and zip are required');
            $hasAddresses = db()->prepare('SELECT COUNT(*) as c FROM addresses WHERE user_id = ?')->get($userId);
            $makeDefault = $isDefault || $hasAddresses['c'] === 0 ? 1 : 0;
            if ($makeDefault) db()->prepare('UPDATE addresses SET is_default=0 WHERE user_id=?')->run($userId);
            db()->prepare('INSERT INTO addresses (user_id, label, street, city, state, zip, country, is_default) VALUES (?,?,?,?,?,?,?,?)')
                ->run($userId, $label, $street, $city, $state, $zip, $country, $makeDefault);
            redirect('/account?success=Address added');

        } elseif ($action === 'address_edit') {
            $id = $_POST['id'] ?? 0;
            $addr = db()->prepare('SELECT * FROM addresses WHERE id=? AND user_id=?')->get($id, $userId);
            if (!$addr) redirect('/account?error=Address not found');
            db()->prepare('UPDATE addresses SET label=?, street=?, city=?, state=?, zip=?, country=? WHERE id=?')
                ->run($_POST['label'] ?? $addr['label'], $_POST['street'] ?? '', $_POST['city'] ?? '', $_POST['state'] ?? '', $_POST['zip'] ?? '', $_POST['country'] ?? 'US', $id);
            redirect('/account?success=Address updated');

        } elseif ($action === 'address_delete') {
            $id = $_POST['id'] ?? 0;
            $addr = db()->prepare('SELECT * FROM addresses WHERE id=? AND user_id=?')->get($id, $userId);
            if (!$addr) redirect('/account?error=Address not found');
            db()->prepare('DELETE FROM addresses WHERE id=?')->run($id);
            if ($addr['is_default']) {
                $next = db()->prepare('SELECT id FROM addresses WHERE user_id=? ORDER BY created_at DESC LIMIT 1')->get($userId);
                if ($next) db()->prepare('UPDATE addresses SET is_default=1 WHERE id=?')->run($next['id']);
            }
            redirect('/account?success=Address deleted');

        } elseif ($action === 'address_default') {
            $id = $_POST['id'] ?? 0;
            $addr = db()->prepare('SELECT * FROM addresses WHERE id=? AND user_id=?')->get($id, $userId);
            if (!$addr) redirect('/account?error=Address not found');
            db()->prepare('UPDATE addresses SET is_default=0 WHERE user_id=?')->run($userId);
            db()->prepare('UPDATE addresses SET is_default=1 WHERE id=?')->run($id);
            redirect('/account?success=Default address updated');
        }
    }

    public function orderDetail($id) {
        requireAuth();
        $order = db()->prepare('SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?')
            ->get($id, $_SESSION['user']['id']);
        if (!$order) { http_response_code(404); view('404', ['title' => 'Not Found']); return; }
        $items = db()->prepare('SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?')->all($order['id']);
        $trackingEvents = db()->prepare('SELECT * FROM tracking_events WHERE order_id = ? ORDER BY event_date ASC')->all($id);
        $lots = db()->prepare('
            SELECT li.*, p.name as product_name FROM lot_items li
            JOIN order_items oi ON li.order_item_id = oi.id
            JOIN products p ON li.product_id = p.id
            WHERE oi.order_id = ?
        ')->all($id);
        render('order-detail', compact('order', 'items', 'trackingEvents', 'lots'));
    }
}
