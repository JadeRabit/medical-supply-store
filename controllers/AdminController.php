<?php
class AdminController {
    public function login() {
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') redirect('/admin');
        view('admin/login', ['title' => 'Admin Login', 'error' => null]);
    }

    public function loginPost() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $user = db()->prepare('SELECT * FROM users WHERE email = ? AND role = ?')->get($email, 'admin');
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
            redirect('/admin');
        }
        view('admin/login', ['title' => 'Admin Login', 'error' => 'Invalid credentials']);
    }

    public function logout() {
        session_destroy();
        redirect('/admin/login');
    }

    public function dashboard() {
        requireAdmin();
        $totalProducts = db()->prepare('SELECT COUNT(*) as c FROM products')->get()['c'];
        $totalOrders = db()->prepare('SELECT COUNT(*) as c FROM orders')->get()['c'];
        $totalUsers = db()->prepare('SELECT COUNT(*) as c FROM users WHERE role = ?')->get('customer')['c'];
        $revenue = db()->prepare("SELECT COALESCE(SUM(total),0) as c FROM orders WHERE status != 'cancelled'")->get()['c'];
        $recentOrders = db()->prepare('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5')->all();
        $lowStock = db()->prepare('SELECT * FROM products WHERE reorder_point > 0 AND stock <= reorder_point ORDER BY stock ASC LIMIT 5')->all();
        if (empty($lowStock)) {
            $stockLow = db()->prepare('SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5')->all();
            if (!empty($stockLow)) $lowStock = $stockLow;
        }
        $pendingReviews = db()->prepare('SELECT COUNT(*) as c FROM reviews')->get()['c'];

        $ai = new AIEngine();
        $insights = $ai->getSalesInsights('month');
        $predictions = $ai->inventoryPredictions();
        $segments = $ai->customerSegmentation();

        renderAdmin('admin/dashboard', compact('totalProducts', 'totalOrders', 'totalUsers', 'revenue', 'recentOrders', 'lowStock', 'pendingReviews', 'insights', 'predictions', 'segments'));
    }

    public function products() {
        requireAdmin();
        $products = db()->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC')->all();
        renderAdmin('admin/products', compact('products'));
    }

    public function productAdd() {
        requireAdmin();
        $categories = db()->prepare('SELECT * FROM categories')->all();
        renderAdmin('admin/product-form', ['product' => null, 'categories' => $categories, 'error' => null]);
    }

    public function productAddPost() {
        requireAdmin();
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $comparePrice = floatval($_POST['compare_price'] ?? 0) ?: null;
        $stock = intval($_POST['stock'] ?? 0);
        $categoryId = intval($_POST['category_id'] ?? 0) ?: null;
        $featured = isset($_POST['featured']) ? 1 : 0;
        $prescription = isset($_POST['prescription_required']) ? 1 : 0;
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $name));
        $slug = trim($slug, '-');
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . '/' . $filename);
            $image = '/uploads/' . $filename;
        }
        try {
            db()->prepare('INSERT INTO products (name, slug, description, price, compare_price, stock, category_id, image, featured, prescription_required) VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->run($name, $slug, $description, $price, $comparePrice, $stock, $categoryId, $image, $featured, $prescription);
            redirect('/admin/products');
        } catch (Exception $e) {
            $categories = db()->prepare('SELECT * FROM categories')->all();
            renderAdmin('admin/product-form', ['product' => null, 'categories' => $categories, 'error' => $e->getMessage()]);
        }
    }

    public function productEdit($id) {
        requireAdmin();
        $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($id);
        $categories = db()->prepare('SELECT * FROM categories')->all();
        renderAdmin('admin/product-form', compact('product', 'categories') + ['error' => null]);
    }

    public function productEditPost($id) {
        requireAdmin();
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $comparePrice = floatval($_POST['compare_price'] ?? 0) ?: null;
        $stock = intval($_POST['stock'] ?? 0);
        $categoryId = intval($_POST['category_id'] ?? 0) ?: null;
        $featured = isset($_POST['featured']) ? 1 : 0;
        $prescription = isset($_POST['prescription_required']) ? 1 : 0;
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $name));
        $slug = trim($slug, '-');
        $image = $_POST['existing_image'] ?? null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . '/' . $filename);
            $image = '/uploads/' . $filename;
        }
        try {
            db()->prepare('UPDATE products SET name=?, slug=?, description=?, price=?, compare_price=?, stock=?, category_id=?, image=?, featured=?, prescription_required=? WHERE id=?')
                ->run($name, $slug, $description, $price, $comparePrice, $stock, $categoryId, $image, $featured, $prescription, $id);
            redirect('/admin/products');
        } catch (Exception $e) {
            $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($id);
            $categories = db()->prepare('SELECT * FROM categories')->all();
            renderAdmin('admin/product-form', compact('product', 'categories') + ['error' => $e->getMessage()]);
        }
    }

    public function productDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM products WHERE id = ?')->run($id);
        redirect('/admin/products');
    }

    public function productGenerateDescription($id) {
        requireAdmin();
        $product = db()->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?')->get($id);
        if (!$product) jsonResponse(['error' => 'Product not found']);
        $ai = new AIEngine();
        jsonResponse(['description' => $ai->generateDescription($product)]);
    }

    public function productForecast() {
        requireAdmin();
        $products = db()->prepare('SELECT * FROM products ORDER BY name')->all();
        $ai = new AIEngine();
        $forecasts = [];
        foreach ($products as $p) {
            $f = $ai->demandForecast($p['id'], 30);
            if ($f) $forecasts[] = $f;
        }
        renderAdmin('admin/demand-forecast', compact('forecasts'));
    }

    public function productForecastJson($id) {
        requireAdmin();
        $ai = new AIEngine();
        $forecast = $ai->demandForecast($id, 30);
        if (!$forecast) jsonResponse(['error' => 'Product not found']);
        jsonResponse($forecast);
    }

    public function inventoryAi() {
        requireAdmin();
        $ai = new AIEngine();
        $predictions = $ai->inventoryPredictions();
        $products = db()->prepare('SELECT * FROM products ORDER BY name')->all();
        renderAdmin('admin/inventory-ai', compact('predictions', 'products'));
    }

    public function orders() {
        requireAdmin();
        $status = $_GET['status'] ?? '';
        if ($status) {
            $orders = db()->prepare('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = ? ORDER BY o.created_at DESC')->all($status);
        } else {
            $orders = db()->prepare('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->all();
        }
        renderAdmin('admin/orders', compact('orders') + ['currentStatus' => $status]);
    }

    public function orderDetail($id) {
        requireAdmin();
        $order = db()->prepare('SELECT o.*, u.name as user_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?')->get($id);
        if (!$order) redirect('/admin/orders');
        $items = db()->prepare('SELECT * FROM order_items WHERE order_id = ?')->all($order['id']);
        $trackingEvents = db()->prepare('SELECT * FROM tracking_events WHERE order_id = ? ORDER BY event_date ASC')->all($id);
        renderAdmin('admin/order-detail', compact('order', 'items', 'trackingEvents'));
    }

    public function orderStatus($id) {
        requireAdmin();
        db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->run($_POST['status'], $id);
        redirect('/admin/orders/' . $id);
    }

    public function orderTracking($id) {
        requireAdmin();
        $carrier = $_POST['carrier'] ?? '';
        $trackingNumber = $_POST['tracking_number'] ?? '';
        $status = $_POST['status'] ?? 'pending';
        $location = $_POST['location'] ?? '';
        $description = $_POST['description'] ?? '';
        $eta = $_POST['eta'] ?? null;
        db()->prepare('INSERT INTO tracking_events (order_id, carrier, tracking_number, status, location, description, eta) VALUES (?,?,?,?,?,?,?)')
            ->run($id, $carrier, $trackingNumber, $status, $location, $description, $eta);
        if ($status === 'shipped' || $status === 'in_transit') {
            db()->prepare("UPDATE orders SET status = 'shipped' WHERE id = ? AND status NOT IN ('delivered','cancelled')")->run($id);
        }
        redirect('/admin/orders/' . $id);
    }

    public function inventory() {
        requireAdmin();
        $products = db()->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.stock ASC')->all();
        $logs = db()->prepare('SELECT il.*, u.name as user_name FROM inventory_log il LEFT JOIN users u ON il.user_id = u.id ORDER BY il.created_at DESC LIMIT 50')->all();
        $lowStock = array_filter($products, fn($p) => $p['reorder_point'] > 0 && $p['stock'] <= $p['reorder_point']);
        renderAdmin('admin/inventory', compact('products', 'logs', 'lowStock'));
    }

    public function inventoryAdjust($id) {
        requireAdmin();
        $quantity = intval($_POST['quantity'] ?? 0);
        $reason = $_POST['reason'] ?? '';
        $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($id);
        if (!$product) redirect('/admin/inventory?error=Product not found');
        $newStock = $product['stock'] + $quantity;
        if ($newStock < 0) redirect('/admin/inventory?error=Resulting stock cannot be negative');
        db()->prepare('UPDATE products SET stock = ? WHERE id = ?')->run($newStock, $id);
        db()->prepare('INSERT INTO inventory_log (product_id, user_id, type, quantity, stock_before, stock_after, notes) VALUES (?,?,?,?,?,?,?)')
            ->run($id, $_SESSION['user']['id'], $quantity > 0 ? 'inbound' : 'outbound', $quantity, $product['stock'], $newStock, $reason ?: 'Manual adjustment');
        redirect('/admin/inventory?success=Stock adjusted');
    }

    public function inventoryBulk() {
        requireAdmin();
        $updates = $_POST['updates'] ?? [];
        if (empty($updates) || !is_array($updates)) redirect('/admin/inventory?error=No updates provided');
        foreach ($updates as $u) {
            if (isset($u['bin_location'])) db()->prepare('UPDATE products SET bin_location = ? WHERE id = ?')->run($u['bin_location'], $u['id']);
            if (isset($u['reorder_point'])) db()->prepare('UPDATE products SET reorder_point = ? WHERE id = ?')->run(intval($u['reorder_point']), $u['id']);
        }
        redirect('/admin/inventory?success=Bulk update applied');
    }

    public function lots() {
        requireAdmin();
        $search = $_GET['search'] ?? '';
        $sql = 'SELECT li.*, p.name as product_name, p.slug as product_slug, oi.order_id, o.order_number
                FROM lot_items li
                JOIN products p ON li.product_id = p.id
                LEFT JOIN order_items oi ON li.order_item_id = oi.id
                LEFT JOIN orders o ON oi.order_id = o.id';
        if ($search) {
            $lots = db()->prepare("$sql WHERE li.lot_number LIKE ? OR li.serial_number LIKE ? OR p.name LIKE ? ORDER BY li.created_at DESC LIMIT 50")
                ->all("%$search%", "%$search%", "%$search%");
        } else {
            $lots = db()->prepare("$sql ORDER BY li.created_at DESC LIMIT 50")->all();
        }
        $products = db()->prepare('SELECT id, name FROM products WHERE prescription_required = 1')->all();
        $successMsg = $_GET['success'] ?? '';
        renderAdmin('admin/lots', compact('lots', 'products', 'search', 'successMsg'));
    }

    public function lotAdd() {
        requireAdmin();
        $productId = intval($_POST['product_id'] ?? 0);
        $lotNumber = $_POST['lot_number'] ?? '';
        $serialNumber = $_POST['serial_number'] ?? null;
        $expirationDate = $_POST['expiration_date'] ?? null;
        $quantity = intval($_POST['quantity'] ?? 1);
        if (!$productId || !$lotNumber) redirect('/admin/inventory/lots?error=Product and lot number required');
        db()->prepare('INSERT INTO lot_items (product_id, lot_number, serial_number, expiration_date, quantity) VALUES (?,?,?,?,?)')
            ->run($productId, $lotNumber, $serialNumber, $expirationDate, $quantity);
        redirect('/admin/inventory/lots?success=Lot added');
    }

    public function lotEdit($id) {
        requireAdmin();
        db()->prepare('UPDATE lot_items SET product_id=?, lot_number=?, serial_number=?, expiration_date=?, quantity=?, status=? WHERE id=?')
            ->run($_POST['product_id'], $_POST['lot_number'], $_POST['serial_number'] ?? null, $_POST['expiration_date'] ?? null, intval($_POST['quantity'] ?? 1), $_POST['status'] ?? 'available', $id);
        redirect('/admin/inventory/lots?success=Lot updated');
    }

    public function lotStatus($id) {
        requireAdmin();
        db()->prepare('UPDATE lot_items SET status=? WHERE id=?')->run($_POST['status'], $id);
        redirect('/admin/inventory/lots?success=Status updated');
    }

    public function lotDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM lot_items WHERE id=?')->run($id);
        redirect('/admin/inventory/lots?success=Lot deleted');
    }

    public function users() {
        requireAdmin();
        $users = db()->prepare('SELECT * FROM users ORDER BY created_at DESC')->all();
        renderAdmin('admin/users', compact('users'));
    }

    public function userDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM users WHERE id = ? AND role = ?')->run($id, 'customer');
        redirect('/admin/users');
    }

    public function reports() {
        requireAdmin();
        $period = $_GET['period'] ?? 'month';
        $dateFilter = $this->getDateFilter($period);

        $totalRevenue = db()->prepare("SELECT COALESCE(SUM(total),0) as val FROM orders WHERE created_at >= $dateFilter AND status != 'cancelled'")->get()['val'];
        $totalOrders = db()->prepare("SELECT COUNT(*) as val FROM orders WHERE created_at >= $dateFilter")->get()['val'];
        $newUsers = db()->prepare("SELECT COUNT(*) as val FROM users WHERE created_at >= $dateFilter AND role = 'customer'")->get()['val'];
        $avgOrder = db()->prepare("SELECT COALESCE(AVG(total),0) as val FROM orders WHERE created_at >= $dateFilter AND status != 'cancelled'")->get()['val'];

        $topProducts = db()->prepare("
            SELECT oi.product_name, SUM(oi.quantity) as total_qty, SUM(oi.total) as total_revenue
            FROM order_items oi JOIN orders o ON oi.order_id = o.id
            WHERE o.created_at >= $dateFilter
            GROUP BY oi.product_id ORDER BY total_qty DESC LIMIT 10
        ")->all();

        $dailySales = db()->prepare("
            SELECT DATE(created_at) as date, COUNT(*) as orders, COALESCE(SUM(total),0) as revenue
            FROM orders WHERE created_at >= $dateFilter AND status != 'cancelled'
            GROUP BY DATE(created_at) ORDER BY date
        ")->all();

        $categorySales = db()->prepare("
            SELECT c.name, COALESCE(SUM(oi.total),0) as revenue
            FROM order_items oi JOIN orders o ON oi.order_id = o.id
            JOIN products p ON oi.product_id = p.id
            JOIN categories c ON p.category_id = c.id
            WHERE o.created_at >= $dateFilter
            GROUP BY c.id ORDER BY revenue DESC
        ")->all();

        $ordersByStatus = db()->prepare("SELECT status, COUNT(*) as count FROM orders WHERE created_at >= $dateFilter GROUP BY status")->all();

        $monthlyGrowth = db()->prepare("
            SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as orders, COALESCE(SUM(total),0) as revenue
            FROM orders WHERE status != 'cancelled'
            GROUP BY month ORDER BY month DESC LIMIT 12
        ")->all();

        $repeatRate = db()->prepare("
            SELECT COUNT(*) as repeat_customers FROM (
                SELECT user_id FROM orders WHERE created_at >= $dateFilter
                GROUP BY user_id HAVING COUNT(*) > 1
            ) as r
        ")->get()['repeat_customers'];

        $totalCustomers = db()->prepare("SELECT COUNT(DISTINCT user_id) as c FROM orders WHERE created_at >= $dateFilter")->get()['c'];
        $lowStockItems = db()->prepare('SELECT name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5')->all();

        $ai = new AIEngine();
        $insights = $ai->getSalesInsights($period);
        $priceOpts = [];
        foreach (array_slice($topProducts, 0, 5) as $p) {
            $product = db()->prepare('SELECT * FROM products WHERE name = ?')->get($p['product_name']);
            if ($product) $priceOpts[] = $ai->priceOptimization($product['id']);
        }

        renderAdmin('admin/reports', compact('period', 'totalRevenue', 'totalOrders', 'newUsers', 'avgOrder', 'topProducts', 'dailySales', 'categorySales', 'ordersByStatus', 'monthlyGrowth', 'repeatRate', 'totalCustomers', 'lowStockItems', 'insights', 'priceOpts'));
    }

    public function customerSegmentation() {
        requireAdmin();
        $ai = new AIEngine();
        $segments = $ai->customerSegmentation();
        renderAdmin('admin/customer-segments', compact('segments'));
    }

    public function chatbot() {
        requireAdmin();
        view('admin/ai-chatbot', ['title' => 'AI Assistant']);
    }

    public function chatbotAsk() {
        requireAdmin();
        $query = $_POST['query'] ?? '';
        $period = $_POST['period'] ?? 'month';
        $ai = new AIEngine();
        $result = $ai->chatQuery($query, $period);
        jsonResponse($result);
    }

    public function reviews() {
        requireAdmin();
        $status = $_GET['status'] ?? 'all';
        $sql = 'SELECT r.*, u.name as user_name, p.name as product_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN products p ON r.product_id = p.id';
        if ($status === 'flagged') {
            $reviews = db()->prepare("$sql WHERE r.id IN (SELECT DISTINCT review_id FROM review_flags) ORDER BY r.created_at DESC")->all();
        } else {
            $reviews = db()->prepare("$sql ORDER BY r.created_at DESC")->all();
        }
        $ai = new AIEngine();
        $sentiment = [];
        foreach ($reviews as $r) {
            $flag = db()->prepare('SELECT id FROM review_flags WHERE review_id = ? AND flagged_by = ?')->get($r['id'], $_SESSION['user']['id']);
            $r['sentiment'] = $ai->analyzeSentiment($r['comment'] ?? '');
            $r['is_flagged'] = !!$flag;
            $sentiment[] = $r;
        }
        renderAdmin('admin/reviews', ['reviews' => $sentiment]);
    }

    public function reviewDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM reviews WHERE id = ?')->run($id);
        redirect('/admin/reviews');
    }

    public function reviewFlag($id) {
        requireAdmin();
        $existing = db()->prepare('SELECT id FROM review_flags WHERE review_id = ? AND flagged_by = ?')->get($id, $_SESSION['user']['id']);
        if ($existing) {
            db()->prepare('DELETE FROM review_flags WHERE id = ?')->run($existing['id']);
        } else {
            db()->prepare('INSERT INTO review_flags (review_id, flagged_by) VALUES (?,?)')->run($id, $_SESSION['user']['id']);
        }
        redirect('/admin/reviews');
    }

    public function coupons() {
        requireAdmin();
        $coupons = db()->prepare('SELECT * FROM coupons ORDER BY created_at DESC')->all();
        renderAdmin('admin/coupons', compact('coupons'));
    }

    public function couponAdd() {
        requireAdmin();
        view('admin/coupon-form', ['title' => 'Add Coupon', 'coupon' => null, 'error' => null]);
    }

    public function couponAddPost() {
        requireAdmin();
        $code = $_POST['code'] ?? '';
        $discountType = $_POST['discount_type'] ?? '';
        $discountValue = floatval($_POST['discount_value'] ?? 0);
        $minOrder = floatval($_POST['min_order'] ?? 0);
        $maxUses = intval($_POST['max_uses'] ?? 0);
        $expiresAt = $_POST['expires_at'] ?? null;
        if (!$code || !$discountType || !$discountValue) {
            view('admin/coupon-form', ['title' => 'Add Coupon', 'coupon' => null, 'error' => 'Code, type, and value are required']);
            return;
        }
        try {
            db()->prepare('INSERT INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at) VALUES (?,?,?,?,?,?)')
                ->run(strtoupper($code), $discountType, $discountValue, $minOrder, $maxUses, $expiresAt);
            redirect('/admin/coupons');
        } catch (Exception $e) {
            view('admin/coupon-form', ['title' => 'Add Coupon', 'coupon' => null, 'error' => $e->getMessage()]);
        }
    }

    public function couponEdit($id) {
        requireAdmin();
        $coupon = db()->prepare('SELECT * FROM coupons WHERE id = ?')->get($id);
        view('admin/coupon-form', ['title' => 'Edit Coupon', 'coupon' => $coupon, 'error' => null]);
    }

    public function couponEditPost($id) {
        requireAdmin();
        try {
            db()->prepare('UPDATE coupons SET code=?, discount_type=?, discount_value=?, min_order=?, max_uses=?, expires_at=?, is_active=? WHERE id=?')
                ->run(strtoupper($_POST['code'] ?? ''), $_POST['discount_type'], floatval($_POST['discount_value'] ?? 0), floatval($_POST['min_order'] ?? 0), intval($_POST['max_uses'] ?? 0), $_POST['expires_at'] ?? null, isset($_POST['is_active']) ? 1 : 0, $id);
            redirect('/admin/coupons');
        } catch (Exception $e) {
            $coupon = db()->prepare('SELECT * FROM coupons WHERE id = ?')->get($id);
            view('admin/coupon-form', ['title' => 'Edit Coupon', 'coupon' => $coupon, 'error' => $e->getMessage()]);
        }
    }

    public function couponDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM coupons WHERE id = ?')->run($id);
        redirect('/admin/coupons');
    }

    public function banners() {
        requireAdmin();
        $banners = db()->prepare('SELECT * FROM banners ORDER BY sort_order ASC')->all();
        renderAdmin('admin/banners', compact('banners'));
    }

    public function bannerAdd() {
        requireAdmin();
        view('admin/banner-form', ['title' => 'Add Banner', 'banner' => null, 'error' => null]);
    }

    public function bannerAddPost() {
        requireAdmin();
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $link = $_POST['link'] ?? '';
        $bgColor = $_POST['bg_color'] ?? 'from-blue-600 to-blue-800';
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $sortOrder = intval($_POST['sort_order'] ?? 0);
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . '/' . $filename);
            $image = '/uploads/' . $filename;
        }
        try {
            db()->prepare('INSERT INTO banners (title, subtitle, link, image, bg_color, is_active, sort_order) VALUES (?,?,?,?,?,?,?)')
                ->run($title, $subtitle, $link, $image, $bgColor, $isActive, $sortOrder);
            redirect('/admin/banners');
        } catch (Exception $e) {
            view('admin/banner-form', ['title' => 'Add Banner', 'banner' => null, 'error' => $e->getMessage()]);
        }
    }

    public function bannerEdit($id) {
        requireAdmin();
        $banner = db()->prepare('SELECT * FROM banners WHERE id=?')->get($id);
        if (!$banner) redirect('/admin/banners');
        view('admin/banner-form', ['title' => 'Edit Banner', 'banner' => $banner, 'error' => null]);
    }

    public function bannerEditPost($id) {
        requireAdmin();
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $link = $_POST['link'] ?? '';
        $bgColor = $_POST['bg_color'] ?? 'from-blue-600 to-blue-800';
        $sortOrder = intval($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . '/' . $filename);
            db()->prepare('UPDATE banners SET title=?, subtitle=?, link=?, image=?, bg_color=?, sort_order=?, is_active=? WHERE id=?')
                ->run($title, $subtitle, $link, '/uploads/' . $filename, $bgColor, $sortOrder, $isActive, $id);
        } else {
            db()->prepare('UPDATE banners SET title=?, subtitle=?, link=?, bg_color=?, sort_order=?, is_active=? WHERE id=?')
                ->run($title, $subtitle, $link, $bgColor, $sortOrder, $isActive, $id);
        }
        redirect('/admin/banners');
    }

    public function bannerDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM banners WHERE id = ?')->run($id);
        redirect('/admin/banners');
    }

    public function subscribers() {
        requireAdmin();
        $subscribers = db()->prepare('SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC')->all();
        renderAdmin('admin/subscribers', compact('subscribers'));
    }

    public function categories() {
        requireAdmin();
        $categories = db()->prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c ORDER BY c.name')->all();
        renderAdmin('admin/categories', compact('categories'));
    }

    public function categoryAdd() {
        requireAdmin();
        view('admin/category-form', ['title' => 'Add Category', 'category' => null, 'error' => null]);
    }

    public function categoryAddPost() {
        requireAdmin();
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        if (!$name || !$slug) {
            view('admin/category-form', ['title' => 'Add Category', 'category' => null, 'error' => 'Name and slug are required']);
            return;
        }
        try {
            db()->prepare('INSERT INTO categories (name, slug, description) VALUES (?,?,?)')->run($name, $slug, $description);
            redirect('/admin/categories');
        } catch (Exception $e) {
            view('admin/category-form', ['title' => 'Add Category', 'category' => null, 'error' => $e->getMessage()]);
        }
    }

    public function categoryEdit($id) {
        requireAdmin();
        $category = db()->prepare('SELECT * FROM categories WHERE id = ?')->get($id);
        if (!$category) redirect('/admin/categories');
        view('admin/category-form', ['title' => 'Edit Category', 'category' => $category, 'error' => null]);
    }

    public function categoryEditPost($id) {
        requireAdmin();
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        db()->prepare('UPDATE categories SET name=?, slug=?, description=? WHERE id=?')->run($name, $slug, $description, $id);
        redirect('/admin/categories');
    }

    public function categoryDelete($id) {
        requireAdmin();
        db()->prepare('DELETE FROM categories WHERE id=?')->run($id);
        redirect('/admin/categories');
    }

    public function settings() {
        requireAdmin();
        $rows = db()->prepare('SELECT * FROM settings')->all();
        $settings = [];
        foreach ($rows as $r) $settings[$r['key']] = $r['value'];
        $saved = $_GET['saved'] ?? null;
        view('admin/settings', ['title' => 'Store Settings', 'settings' => $settings, 'saved' => $saved]);
    }

    public function settingsPost() {
        requireAdmin();
        $knownKeys = ['shipping_threshold', 'shipping_cost', 'tax_rate', 'store_name', 'store_email', 'currency_code', 'currency_symbol', 'order_prefix', 'low_stock_threshold', 'min_order_amount', 'enable_registration'];
        foreach ($knownKeys as $key) {
            if (isset($_POST[$key])) {
                db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=?')->run($key, strval($_POST[$key]), strval($_POST[$key]));
            }
        }
        redirect('/admin/settings?saved=1');
    }

    public function pageAnalytics() {
        requireAdmin();
        $totalVisits = db()->prepare('SELECT COUNT(*) as c FROM page_visits')->get()['c'];
        $uniqueVisitors = db()->prepare('SELECT COUNT(DISTINCT ip) as c FROM page_visits')->get()['c'];
        $visitsByPage = db()->prepare('SELECT page, COUNT(*) as count FROM page_visits GROUP BY page ORDER BY count DESC LIMIT 20')->all();
        $dailyTrend = db()->prepare("SELECT DATE(visited_at) as date, COUNT(*) as count FROM page_visits WHERE visited_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY DATE(visited_at) ORDER BY date ASC")->all();
        $avgDaily = count($dailyTrend) > 0 ? number_format(array_sum(array_column($dailyTrend, 'count')) / count($dailyTrend), 1) : 0;
        $mostVisited = !empty($visitsByPage) ? $visitsByPage[0]['page'] : '-';
        renderAdmin('admin/page-analytics', compact('totalVisits', 'uniqueVisitors', 'visitsByPage', 'dailyTrend', 'avgDaily', 'mostVisited'));
    }

    public function wishlistInsights() {
        requireAdmin();
        $items = db()->prepare('
            SELECT p.id, p.name, p.slug, p.price, p.image, COUNT(w.id) as wishlist_count
            FROM wishlist w JOIN products p ON w.product_id = p.id
            GROUP BY p.id ORDER BY wishlist_count DESC LIMIT 20
        ')->all();
        renderAdmin('admin/wishlist-insights', compact('items'));
    }

    private function getDateFilter($period) {
        if ($period === 'week') return "NOW() - INTERVAL 7 DAY";
        elseif ($period === 'month') return "NOW() - INTERVAL 30 DAY";
        elseif ($period === 'year') return "NOW() - INTERVAL 365 DAY";
        return "NOW() - INTERVAL 30 DAY";
    }
}
