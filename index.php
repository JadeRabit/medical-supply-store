<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database/Database.php';
require_once __DIR__ . '/helpers/functions.php';

// Load AI engine
require_once __DIR__ . '/ai/Engine.php';

// Global view data
$GLOBALS['global_view_data'] = [
    'user' => $_SESSION['user'] ?? null,
    'cartCount' => getCartCount(),
    'hasGoogleOAuth' => false,
    'hasFacebookOAuth' => false
];

// Simple router
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Page visit tracking
if (!preg_match('#^/(admin|api)#', $uri)) {
    try {
        db()->prepare('INSERT INTO page_visits (page, ip, user_agent, referrer) VALUES (?,?,?,?)')
            ->run($uri, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '', $_SERVER['HTTP_REFERER'] ?? '');
    } catch (Exception $e) {}
}

require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/ApiController.php';

$home = new HomeController();
$products = new ProductController();
$cart = new CartController();
$auth = new AuthController();
$admin = new AdminController();
$api = new ApiController();

try {
    // Auth routes
    if (preg_match('#^/auth/login$#', $uri)) {
        if ($method === 'GET') $auth->login();
        else $auth->loginPost();
    } elseif (preg_match('#^/auth/register$#', $uri)) {
        if ($method === 'GET') $auth->register();
        else $auth->registerPost();
    } elseif (preg_match('#^/auth/logout$#', $uri)) {
        $auth->logout();
    } elseif (preg_match('#^/auth/google$#', $uri)) {
        $auth->google();
    } elseif (preg_match('#^/auth/google/callback$#', $uri)) {
        $auth->googleCallback();
    } elseif (preg_match('#^/auth/facebook$#', $uri)) {
        $auth->facebook();
    } elseif (preg_match('#^/auth/facebook/callback$#', $uri)) {
        $auth->facebookCallback();
    } elseif (preg_match('#^/auth/whatsapp/send-code$#', $uri)) {
        $auth->whatsappSendCode();
    } elseif (preg_match('#^/auth/whatsapp/verify$#', $uri)) {
        $auth->whatsappVerify();

    // API routes
    } elseif (preg_match('#^/api/search$#', $uri)) {
        $api->search();
    } elseif (preg_match('#^/api/recommendations/(\d+)$#', $uri, $m)) {
        $api->recommendations($m[1]);
    } elseif (preg_match('#^/api/reviews$#', $uri)) {
        $api->reviews();
    } elseif (preg_match('#^/api/wishlist$#', $uri)) {
        if ($method === 'GET') $api->wishlist();
        elseif ($_POST['_method'] ?? '' === 'add') $api->wishlistAdd();
        else $api->wishlistRemove();
    } elseif (preg_match('#^/api/newsletter$#', $uri)) {
        $api->newsletter();
    } elseif (preg_match('#^/api/coupon/validate$#', $uri)) {
        $api->couponValidate();
    } elseif (preg_match('#^/api/reorder/(\d+)$#', $uri, $m)) {
        $api->reorder($m[1]);
    } elseif (preg_match('#^/api/tracking/(\d+)$#', $uri, $m)) {
        $api->tracking($m[1]);

    // Product routes
    } elseif (preg_match('#^/products/([^/]+)$#', $uri, $m)) {
        $products->detail($m[1]);
    } elseif (preg_match('#^/products$#', $uri)) {
        $products->index();

    // Cart routes
    } elseif (preg_match('#^/cart/checkout$#', $uri)) {
        if ($method === 'GET') $cart->checkout();
        else $cart->checkoutPost();
    } elseif (preg_match('#^/cart/add$#', $uri)) {
        $cart->add();
    } elseif (preg_match('#^/cart/update$#', $uri)) {
        $cart->update();
    } elseif (preg_match('#^/cart/remove/(\d+)$#', $uri, $m)) {
        $cart->remove($m[1]);
    } elseif (preg_match('#^/cart$#', $uri)) {
        $cart->index();

    // Account routes
    } elseif (preg_match('#^/account/orders/(\d+)$#', $uri, $m)) {
        $home->orderDetail($m[1]);
    } elseif (preg_match('#^/account$#', $uri)) {
        if ($method === 'GET') $home->account();
        else $home->accountPost();

    // Admin routes
    } elseif (preg_match('#^/admin/login$#', $uri)) {
        if ($method === 'GET') $admin->login();
        else $admin->loginPost();
    } elseif (preg_match('#^/admin/logout$#', $uri)) {
        $admin->logout();
    } elseif (preg_match('#^/admin/products/add$#', $uri)) {
        if ($method === 'GET') $admin->productAdd();
        else $admin->productAddPost();
    } elseif (preg_match('#^/admin/products/edit/(\d+)$#', $uri, $m)) {
        if ($method === 'GET') $admin->productEdit($m[1]);
        else $admin->productEditPost($m[1]);
    } elseif (preg_match('#^/admin/products/delete/(\d+)$#', $uri, $m)) {
        $admin->productDelete($m[1]);
    } elseif (preg_match('#^/admin/products/generate-description/(\d+)$#', $uri, $m)) {
        $admin->productGenerateDescription($m[1]);
    } elseif (preg_match('#^/admin/products/forecast/(\d+)$#', $uri, $m)) {
        $admin->productForecastJson($m[1]);
    } elseif (preg_match('#^/admin/products/forecast$#', $uri)) {
        $admin->productForecast();
    } elseif (preg_match('#^/admin/products$#', $uri)) {
        $admin->products();
    } elseif (preg_match('#^/admin/inventory-ai$#', $uri)) {
        $admin->inventoryAi();
    } elseif (preg_match('#^/admin/inventory/lots$#', $uri)) {
        $admin->lots();
    } elseif (preg_match('#^/admin/lots/edit/(\d+)$#', $uri, $m)) {
        $admin->lotEdit($m[1]);
    } elseif (preg_match('#^/admin/lots/status/(\d+)$#', $uri, $m)) {
        $admin->lotStatus($m[1]);
    } elseif (preg_match('#^/admin/lots/delete/(\d+)$#', $uri, $m)) {
        $admin->lotDelete($m[1]);
    } elseif (preg_match('#^/admin/lots$#', $uri)) {
        $admin->lotAdd();
    } elseif (preg_match('#^/admin/inventory/bulk$#', $uri)) {
        $admin->inventoryBulk();
    } elseif (preg_match('#^/admin/inventory/adjust/(\d+)$#', $uri, $m)) {
        $admin->inventoryAdjust($m[1]);
    } elseif (preg_match('#^/admin/inventory$#', $uri)) {
        $admin->inventory();
    } elseif (preg_match('#^/admin/orders/(\d+)/tracking$#', $uri, $m)) {
        $admin->orderTracking($m[1]);
    } elseif (preg_match('#^/admin/orders/status/(\d+)$#', $uri, $m)) {
        $admin->orderStatus($m[1]);
    } elseif (preg_match('#^/admin/orders/(\d+)$#', $uri, $m)) {
        $admin->orderDetail($m[1]);
    } elseif (preg_match('#^/admin/orders$#', $uri)) {
        $admin->orders();
    } elseif (preg_match('#^/admin/users/delete/(\d+)$#', $uri, $m)) {
        $admin->userDelete($m[1]);
    } elseif (preg_match('#^/admin/users$#', $uri)) {
        $admin->users();
    } elseif (preg_match('#^/admin/reports$#', $uri)) {
        $admin->reports();
    } elseif (preg_match('#^/admin/customers/segmentation$#', $uri)) {
        $admin->customerSegmentation();
    } elseif (preg_match('#^/admin/chatbot/ask$#', $uri)) {
        $admin->chatbotAsk();
    } elseif (preg_match('#^/admin/chatbot$#', $uri)) {
        $admin->chatbot();
    } elseif (preg_match('#^/admin/reviews/flag/(\d+)$#', $uri, $m)) {
        $admin->reviewFlag($m[1]);
    } elseif (preg_match('#^/admin/reviews/delete/(\d+)$#', $uri, $m)) {
        $admin->reviewDelete($m[1]);
    } elseif (preg_match('#^/admin/reviews$#', $uri)) {
        $admin->reviews();
    } elseif (preg_match('#^/admin/coupons/add$#', $uri)) {
        if ($method === 'GET') $admin->couponAdd();
        else $admin->couponAddPost();
    } elseif (preg_match('#^/admin/coupons/edit/(\d+)$#', $uri, $m)) {
        if ($method === 'GET') $admin->couponEdit($m[1]);
        else $admin->couponEditPost($m[1]);
    } elseif (preg_match('#^/admin/coupons/delete/(\d+)$#', $uri, $m)) {
        $admin->couponDelete($m[1]);
    } elseif (preg_match('#^/admin/coupons$#', $uri)) {
        $admin->coupons();
    } elseif (preg_match('#^/admin/banners/add$#', $uri)) {
        if ($method === 'GET') $admin->bannerAdd();
        else $admin->bannerAddPost();
    } elseif (preg_match('#^/admin/banners/edit/(\d+)$#', $uri, $m)) {
        if ($method === 'GET') $admin->bannerEdit($m[1]);
        else $admin->bannerEditPost($m[1]);
    } elseif (preg_match('#^/admin/banners/delete/(\d+)$#', $uri, $m)) {
        $admin->bannerDelete($m[1]);
    } elseif (preg_match('#^/admin/banners$#', $uri)) {
        $admin->banners();
    } elseif (preg_match('#^/admin/subscribers$#', $uri)) {
        $admin->subscribers();
    } elseif (preg_match('#^/admin/categories/add$#', $uri)) {
        if ($method === 'GET') $admin->categoryAdd();
        else $admin->categoryAddPost();
    } elseif (preg_match('#^/admin/categories/edit/(\d+)$#', $uri, $m)) {
        if ($method === 'GET') $admin->categoryEdit($m[1]);
        else $admin->categoryEditPost($m[1]);
    } elseif (preg_match('#^/admin/categories/delete/(\d+)$#', $uri, $m)) {
        $admin->categoryDelete($m[1]);
    } elseif (preg_match('#^/admin/categories$#', $uri)) {
        $admin->categories();
    } elseif (preg_match('#^/admin/settings$#', $uri)) {
        if ($method === 'GET') $admin->settings();
        else $admin->settingsPost();
    } elseif (preg_match('#^/admin/page-analytics$#', $uri)) {
        $admin->pageAnalytics();
    } elseif (preg_match('#^/admin/wishlist-insights$#', $uri)) {
        $admin->wishlistInsights();
    } elseif (preg_match('#^/admin$#', $uri) || preg_match('#^/admin/?$#', $uri)) {
        $admin->dashboard();

    // Home
    } elseif ($uri === '/' || $uri === '') {
        $home->index();

    // API wishlist sub-routes via POST
    } elseif (preg_match('#^/api/wishlist/add$#', $uri)) {
        $api->wishlistAdd();
    } elseif (preg_match('#^/api/wishlist/remove$#', $uri)) {
        $api->wishlistRemove();

    // 404
    } else {
        http_response_code(404);
        view('404', ['title' => 'Page Not Found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "Error: " . $e->getMessage();
}
