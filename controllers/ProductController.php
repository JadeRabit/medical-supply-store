<?php
class ProductController {
    public function index() {
        $category = $_GET['category'] ?? '';
        $search = $_GET['search'] ?? '';
        $sort = $_GET['sort'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $where = 'WHERE 1=1';
        $params = [];

        if ($category) {
            $where .= ' AND c.slug = ?';
            $params[] = $category;
        }
        if ($search) {
            $where .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $orderBy = 'ORDER BY p.created_at DESC';
        if ($sort === 'price_asc') $orderBy = 'ORDER BY p.price ASC';
        elseif ($sort === 'price_desc') $orderBy = 'ORDER BY p.price DESC';
        elseif ($sort === 'name') $orderBy = 'ORDER BY p.name ASC';

        $totalRow = db()->prepare("SELECT COUNT(*) as c FROM products p LEFT JOIN categories c ON p.category_id = c.id $where")->get(...$params);
        $total = $totalRow ? $totalRow['c'] : 0;
        $allParams = array_merge($params, [$limit, $offset]);
        $products = db()->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $where $orderBy LIMIT ? OFFSET ?")->all(...$allParams);
        $categories = db()->prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c')->all();
        $curCategory = $category ? db()->prepare('SELECT * FROM categories WHERE slug = ?')->get($category) : null;

        $title = $search ? "Search: $search" : ($curCategory ? $curCategory['name'] : 'All Products');
        $totalPages = ceil($total / $limit);

        render('products', compact('title', 'products', 'categories', 'curCategory', 'search', 'category', 'sort', 'page', 'total', 'limit', 'totalPages'));
    }

    public function detail($slug) {
        $product = db()->prepare('SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?')->get($slug);
        if (!$product) { http_response_code(404); view('404', ['title' => 'Not Found']); return; }

        $related = db()->prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT 4')->all($product['category_id'], $product['id']);
        $reviews = db()->prepare('SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC')->all($product['id']);
        $avgRating = db()->prepare('SELECT COALESCE(AVG(rating),0) as avg, COUNT(*) as count FROM reviews WHERE product_id = ?')->get($product['id']);

        render('product', compact('product', 'related', 'reviews', 'avgRating'));
    }
}
