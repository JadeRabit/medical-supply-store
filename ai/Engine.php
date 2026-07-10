<?php
class AIEngine {
    private $descriptionTemplates;
    private $positiveWords = ['excellent', 'great', 'good', 'amazing', 'fantastic', 'perfect', 'love', 'best', 'reliable', 'durable', 'comfortable', 'effective'];
    private $negativeWords = ['poor', 'bad', 'terrible', 'awful', 'worst', 'defective', 'broken', 'cheap', 'unreliable', 'uncomfortable', 'disappointed', 'useless'];
    private $chatbotResponses;

    public function __construct() {
        $this->descriptionTemplates = [
            function($p) { return "The {$p['name']} is a premium medical-grade " . strtolower($p['category_name'] ?? 'product') . " designed for healthcare professionals and home care use. Engineered with precision and reliability in mind, it delivers consistent performance you can trust."; },
            function($p) { return "Discover the {$p['name']} - your reliable solution for quality healthcare. Built with advanced materials and rigorous quality control, this " . (strtolower($p['category_name'] ?? 'medical product')) . " meets the highest industry standards."; },
            function($p) { return "Enhance your medical practice with the {$p['name']}. Featuring durable construction and user-friendly design, it's the preferred choice for clinics, hospitals, and home care settings."; },
            function($p) { return "Professional-grade {$p['name']} offering exceptional value and performance. Each unit undergoes strict quality assurance to ensure you receive only the best medical supplies."; }
        ];

        $this->chatbotResponses = [
            'sales' => [
                'Based on recent data, your {period} revenue is ${revenue} with {growth}% growth compared to the previous period.',
                'Your top-selling category is {topCategory}, generating ${topCategoryRevenue} in revenue.',
                'You have processed {totalOrders} orders in this period with {deliveredOrders} delivered successfully.'
            ],
            'inventory' => [
                'There are {lowStock} products running low on stock. {criticalStock} items are critically low and need immediate attention.',
                'The product with the lowest stock is "{lowestStockName}" with only {lowestStockQty} units remaining.',
                'I recommend setting up automatic reorder points for products with less than 10 units of stock.'
            ],
            'customers' => [
                'You have {totalCustomers} active customers with a {repeatRate}% repeat purchase rate.',
                'Your VIP segment has {vipCount} high-value customers who have spent over $500 each.',
                'There are {atRiskCount} customers at risk of churn who haven\'t ordered in 90+ days.'
            ],
            'products' => [
                'You have {totalProducts} products across {categoryCount} categories.',
                'Your most popular product by sales volume is "{topProduct}" with {topProductSales} units sold.',
                'Consider adding more products in your top-performing categories to maximize revenue.'
            ],
            'default' => [
                'I can help you with sales analytics, inventory management, customer insights, and product information. Try asking about "sales", "inventory", "customers", or "products".',
                'I analyze your store data in real-time. Ask me about revenue trends, stock alerts, or customer behavior.',
                'Here are some things you can ask me: "How are my sales?", "Any inventory alerts?", "Tell me about my customers", or "Product performance".'
            ]
        ];
    }

    public function generateDescription($product) {
        $idx = array_rand($this->descriptionTemplates);
        $desc = $this->descriptionTemplates[$idx]($product);

        $features = [];
        if ($product['stock'] > 100) $features[] = 'High availability with bulk ordering options';
        if ($product['price'] > 50) $features[] = 'Premium quality construction for long-lasting use';
        if ($product['price'] < 30) $features[] = 'Cost-effective solution for budget-conscious buyers';
        if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']) {
            $features[] = 'Exceptional value - save $' . number_format($product['compare_price'] - $product['price'], 2) . ' compared to similar products';
        }
        if (!empty($product['prescription_required'])) {
            $features[] = 'Prescription-grade product requiring professional authorization';
        }

        if (!empty($features)) $desc .= ' ' . implode('. ', $features) . '.';
        $desc .= ' Order your ' . strtolower($product['name']) . ' today for fast, reliable delivery.';
        return $desc;
    }

    public function demandForecast($productId, $daysAhead = 30) {
        $history = db()->prepare("
            SELECT DATE(o.created_at) as date, SUM(oi.quantity) as qty
            FROM order_items oi JOIN orders o ON oi.order_id = o.id
            WHERE oi.product_id = ? AND o.status != 'cancelled'
            GROUP BY DATE(o.created_at) ORDER BY date
        ")->all($productId);

        $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($productId);
        if (!$product) return null;

        $dailySales = [];
        foreach ($history as $h) $dailySales[$h['date']] = $h['qty'];

        $dates = array_keys($dailySales);
        sort($dates);

        if (empty($dates)) {
            return [
                'productId' => $productId,
                'productName' => $product['name'],
                'forecast' => array_fill(0, $daysAhead, 0),
                'confidence' => 'low',
                'avgDailySales' => 0,
                'recommendation' => 'No sales history available. Start with minimum stock levels.',
                'suggestedStock' => max($product['stock'], 10)
            ];
        }

        $qtyArr = array_map('floatval', array_map(function($d) use ($dailySales) { return $dailySales[$d]; }, $dates));
        $avg = array_sum($qtyArr) / count($qtyArr);
        $trend = count($qtyArr) > 7 ? (array_sum(array_slice($qtyArr, -7)) / 7) : $avg;

        $forecast = [];
        for ($i = 0; $i < $daysAhead; $i++) {
            $base = $trend ?: $avg ?: 1;
            $noise = (mt_rand(-1000, 1000) / 1000) * $base * 0.4;
            $dayOfWeek = date('w', time() + $i * 86400);
            $weekendBoost = ($dayOfWeek == 0 || $dayOfWeek == 6) ? 1.2 : 1.0;
            $forecast[] = max(0, round(($base + $noise) * $weekendBoost));
        }

        $totalForecast = array_sum($forecast);
        $confidence = count($qtyArr) > 20 ? 'high' : (count($qtyArr) > 5 ? 'medium' : 'low');

        $suggestedStock = max((int)ceil($totalForecast * 1.3), 10);
        if ($product['stock'] < $totalForecast) {
            $recommendation = "Predicted demand of $totalForecast units in next $daysAhead days exceeds current stock ({$product['stock']}). Reorder immediately. Suggested stock level: $suggestedStock.";
        } elseif ($product['stock'] > $totalForecast * 2) {
            $recommendation = "Current stock ({$product['stock']}) is well above predicted demand ($totalForecast). Consider promotions to reduce inventory.";
        } else {
            $recommendation = "Stock levels are adequate for predicted demand of $totalForecast units. Suggested reorder point: $suggestedStock.";
        }

        return compact('productId', 'totalForecast', 'forecast', 'confidence', 'avg', 'recommendation', 'suggestedStock');
    }

    public function getRecommendations($userId, $productId, $limit = 4) {
        if (!$userId) {
            $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($productId);
            if (!$product) return [];
            return db()->prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT ?')
                ->all($product['category_id'], $productId, $limit);
        }

        $userOrders = array_map(function($r) { return $r['product_id']; },
            db()->prepare('SELECT DISTINCT product_id FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ?')->all($userId));

        if (!empty($userOrders)) {
            $placeholders = implode(',', array_fill(0, count($userOrders), '?'));
            $params = array_merge($userOrders, [$productId, $limit]);
            $coPurchased = db()->prepare("
                SELECT oi2.product_id, p.*, COUNT(*) as score
                FROM order_items oi1
                JOIN order_items oi2 ON oi1.order_id = oi2.order_id AND oi2.product_id != oi1.product_id
                JOIN products p ON oi2.product_id = p.id
                WHERE oi1.product_id IN ($placeholders) AND oi2.product_id != ?
                GROUP BY oi2.product_id ORDER BY score DESC LIMIT ?
            ")->all(...$params);
            if (count($coPurchased) >= $limit) return $coPurchased;
        }

        $product = db()->prepare('SELECT * FROM products WHERE id = ?')->get($productId);
        if (!$product) return db()->prepare('SELECT * FROM products ORDER BY RAND() LIMIT ?')->all($limit);
        return db()->prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT ?')
            ->all($product['category_id'], $productId, $limit);
    }

    public function analyzeSentiment($text) {
        if (!$text) return ['score' => 0, 'label' => 'neutral', 'positiveWords' => [], 'negativeWords' => []];
        $words = preg_split('/\s+/', strtolower($text));
        $foundPos = array_intersect($words, $this->positiveWords);
        $foundNeg = array_intersect($words, $this->negativeWords);
        $score = count($foundPos) - count($foundNeg);
        $label = $score > 0 ? 'positive' : ($score < 0 ? 'negative' : 'neutral');
        return ['score' => $score, 'label' => $label, 'positiveWords' => array_values($foundPos), 'negativeWords' => array_values($foundNeg)];
    }

    public function priceOptimization($productId) {
        $product = db()->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?')->get($productId);
        if (!$product) return null;

        $sales = db()->prepare("
            SELECT oi.price, SUM(oi.quantity) as qty
            FROM order_items oi JOIN orders o ON oi.order_id = o.id
            WHERE oi.product_id = ? AND o.status != 'cancelled'
            GROUP BY oi.price ORDER BY qty DESC
        ")->all($productId);

        $currentPrice = $product['price'];
        $competitorRows = db()->prepare('SELECT price FROM products WHERE category_id = ? AND id != ? AND price > 0')
            ->all($product['category_id'], $productId);
        $competitors = array_map(function($r) { return $r['price']; }, $competitorRows);

        $avgCompetitorPrice = !empty($competitors) ? array_sum($competitors) / count($competitors) : $currentPrice;
        $priceDiff = (($currentPrice - $avgCompetitorPrice) / $avgCompetitorPrice) * 100;

        if (empty($sales)) {
            if ($priceDiff > 20) {
                $suggestion = "Price is " . round($priceDiff) . "% above category average (\$" . number_format($avgCompetitorPrice, 2) . "). Consider lowering to \$" . number_format($avgCompetitorPrice, 2) . " to improve sales.";
                $confidence = 'medium';
            } elseif ($priceDiff < -20) {
                $suggestion = "Price is " . round(abs($priceDiff)) . "% below category average. Consider raising to \$" . number_format($avgCompetitorPrice, 2) . " for better margins.";
                $confidence = 'medium';
            } else {
                $suggestion = "Price is competitive with category average of \$" . number_format($avgCompetitorPrice, 2) . ". Current pricing is optimal.";
                $confidence = 'high';
            }
        } else {
            $totalSold = array_sum(array_map(function($s) { return $s['qty']; }, $sales));
            if ($totalSold > 50 && $priceDiff < 10) {
                $suggestion = "Strong sales volume with competitive pricing. A small increase of \$" . number_format($currentPrice * 0.05, 2) . " could boost revenue without significant impact on demand.";
                $confidence = 'medium';
            } elseif ($totalSold < 10 && $priceDiff > 0) {
                $suggestion = "Low sales volume at current price. A promotional discount of 15-20% could help gain market traction.";
                $confidence = 'low';
            } else {
                $suggestion = "Current pricing appears optimal based on sales performance and market position.";
                $confidence = 'high';
            }
        }

        return compact('productId', 'currentPrice', 'avgCompetitorPrice', 'suggestion', 'confidence');
    }

    public function customerSegmentation() {
        $customers = db()->prepare("
            SELECT u.id, u.name, u.email,
                COUNT(DISTINCT o.id) as order_count,
                COALESCE(SUM(o.total), 0) as total_spent,
                COALESCE(AVG(o.total), 0) as avg_order,
                MAX(o.created_at) as last_order,
                u.created_at as joined
            FROM users u
            LEFT JOIN orders o ON u.id = o.user_id AND o.status != 'cancelled'
            WHERE u.role = 'customer'
            GROUP BY u.id
        ")->all();

        $now = time();
        $segments = ['vip' => [], 'regular' => [], 'at_risk' => [], 'new' => [], 'inactive' => []];

        foreach ($customers as $c) {
            $totalSpent = floatval($c['total_spent']);
            $orderCount = intval($c['order_count']);
            $lastOrder = $c['last_order'] ? strtotime($c['last_order']) : null;
            $daysSinceLastOrder = $lastOrder ? floor(($now - $lastOrder) / 86400) : 999;
            $daysSinceJoined = floor(($now - strtotime($c['joined'])) / 86400);

            if ($totalSpent > 500 || $orderCount >= 5) {
                $segments['vip'][] = array_merge($c, ['segment' => 'VIP', 'daysSinceLastOrder' => $daysSinceLastOrder]);
            } elseif ($orderCount >= 2 && $daysSinceLastOrder < 90) {
                $segments['regular'][] = array_merge($c, ['segment' => 'Regular', 'daysSinceLastOrder' => $daysSinceLastOrder]);
            } elseif ($orderCount >= 1 && $daysSinceLastOrder >= 90) {
                $segments['at_risk'][] = array_merge($c, ['segment' => 'At Risk', 'daysSinceLastOrder' => $daysSinceLastOrder]);
            } elseif ($daysSinceJoined < 30) {
                $segments['new'][] = array_merge($c, ['segment' => 'New', 'daysSinceLastOrder' => $daysSinceLastOrder]);
            } else {
                $segments['inactive'][] = array_merge($c, ['segment' => 'Inactive', 'daysSinceLastOrder' => $daysSinceLastOrder]);
            }
        }

        return $segments;
    }

    public function inventoryPredictions() {
        $products = db()->prepare('SELECT * FROM products ORDER BY stock ASC')->all();
        $insights = [];

        foreach ($products as $p) {
            $forecast = $this->demandForecast($p['id'], 30);
            $stock = $p['stock'];

            if ($stock == 0) {
                $insights[] = ['product' => $p, 'severity' => 'critical', 'message' => "\"{$p['name']}\" is out of stock. Immediate restocking required."];
            } elseif ($forecast && $stock < $forecast['totalForecast']) {
                $insights[] = ['product' => $p, 'severity' => 'warning', 'message' => "\"{$p['name']}\" has $stock units but next 30-day demand predicted at {$forecast['totalForecast']}. Reorder soon."];
            } elseif ($stock <= 5) {
                $insights[] = ['product' => $p, 'severity' => 'low', 'message' => "\"{$p['name']}\" is running low ($stock left). Consider restocking."];
            }

            if ($forecast && $forecast['avg'] > 0) {
                $daysRemaining = $stock / $forecast['avg'];
                if ($daysRemaining < 15 && $daysRemaining > 0) {
                    $insights[] = ['product' => $p, 'severity' => 'info', 'message' => "\"{$p['name']}\" will run out in approximately " . round($daysRemaining) . " days at current sales rate."];
                }
            }
        }

        $severityOrder = ['critical' => 0, 'warning' => 1, 'low' => 2, 'info' => 3];
        usort($insights, function($a, $b) use ($severityOrder) {
            return $severityOrder[$a['severity']] - $severityOrder[$b['severity']];
        });

        return $insights;
    }

    public function getSalesInsights($period = 'month') {
        $dateFilter = $this->getDateFilter($period);
        $prevDateFilter = $this->getPrevDateFilter($period);

        $revenue = db()->prepare("SELECT COALESCE(SUM(total),0) as val FROM orders WHERE created_at >= $dateFilter AND status != 'cancelled'")->get()['val'];
        $prevRevenue = db()->prepare("SELECT COALESCE(SUM(total),0) as val FROM orders WHERE created_at >= $prevDateFilter AND created_at < $dateFilter AND status != 'cancelled'")->get()['val'];

        $growth = $prevRevenue > 0 ? ((floatval($revenue) - floatval($prevRevenue)) / floatval($prevRevenue)) * 100 : 0;

        $topCategory = db()->prepare("
            SELECT c.name, COALESCE(SUM(oi.total),0) as revenue
            FROM order_items oi JOIN orders o ON oi.order_id = o.id
            JOIN products p ON oi.product_id = p.id
            JOIN categories c ON p.category_id = c.id
            WHERE o.created_at >= $dateFilter
            GROUP BY c.id ORDER BY revenue DESC LIMIT 1
        ")->get();

        $totalOrders = db()->prepare("SELECT COUNT(*) as val FROM orders WHERE created_at >= $dateFilter")->get()['val'];
        $shippedOrders = db()->prepare("SELECT COUNT(*) as val FROM orders WHERE created_at >= $dateFilter AND status = 'shipped'")->get()['val'];
        $deliveredOrders = db()->prepare("SELECT COUNT(*) as val FROM orders WHERE created_at >= $dateFilter AND status = 'delivered'")->get()['val'];
        $pendingOrders = db()->prepare("SELECT COUNT(*) as val FROM orders WHERE created_at >= $dateFilter AND status = 'pending'")->get()['val'];

        $repeatRateRow = db()->prepare("
            SELECT COUNT(*) as repeat_customers FROM (
                SELECT user_id FROM orders WHERE created_at >= $dateFilter
                GROUP BY user_id HAVING COUNT(*) > 1
            ) as r
        ")->get();
        $repeatRate = $repeatRateRow ? intval($repeatRateRow['repeat_customers']) : 0;
        $totalCustomers = db()->prepare("SELECT COUNT(DISTINCT user_id) as c FROM orders WHERE created_at >= $dateFilter")->get()['c'];

        return [
            'revenue' => floatval($revenue),
            'prevRevenue' => floatval($prevRevenue),
            'growth' => $growth,
            'topCategory' => $topCategory ? $topCategory['name'] : null,
            'topCategoryRevenue' => $topCategory ? floatval($topCategory['revenue']) : 0,
            'totalOrders' => intval($totalOrders),
            'shippedOrders' => intval($shippedOrders),
            'deliveredOrders' => intval($deliveredOrders),
            'pendingOrders' => intval($pendingOrders),
            'repeatRate' => $totalCustomers > 0 ? number_format(($repeatRate / $totalCustomers) * 100, 1) : 0,
            'repeatCustomers' => $repeatRate,
            'totalCustomers' => intval($totalCustomers)
        ];
    }

    public function chatQuery($query, $period = 'month') {
        $q = strtolower($query);
        $insights = $this->getSalesInsights($period);
        $predictions = $this->inventoryPredictions();
        $segments = $this->customerSegmentation();

        $lowStock = array_filter($predictions, fn($p) => $p['severity'] === 'critical' || $p['severity'] === 'warning');
        $criticalStock = array_filter($predictions, fn($p) => $p['severity'] === 'critical');

        $topProduct = db()->prepare("
            SELECT oi.product_name, SUM(oi.quantity) as total_qty
            FROM order_items oi JOIN orders o ON oi.order_id = o.id
            WHERE o.created_at >= NOW() - INTERVAL 30 DAY AND o.status != 'cancelled'
            GROUP BY oi.product_id ORDER BY total_qty DESC LIMIT 1
        ")->get();

        $totalProducts = db()->prepare('SELECT COUNT(*) as c FROM products')->get()['c'];
        $categoryCount = db()->prepare('SELECT COUNT(*) as c FROM categories')->get()['c'];

        $context = [
            'period' => $period,
            'revenue' => number_format($insights['revenue'], 2),
            'growth' => $insights['growth'] >= 0 ? '+' . number_format($insights['growth'], 1) : number_format($insights['growth'], 1),
            'topCategory' => $insights['topCategory'] ?: 'N/A',
            'topCategoryRevenue' => number_format($insights['topCategoryRevenue'], 2),
            'totalOrders' => $insights['totalOrders'],
            'shippedOrders' => $insights['shippedOrders'],
            'deliveredOrders' => $insights['deliveredOrders'],
            'pendingOrders' => $insights['pendingOrders'],
            'repeatRate' => $insights['repeatRate'],
            'totalCustomers' => $insights['totalCustomers'],
            'lowStock' => count($lowStock),
            'criticalStock' => count($criticalStock),
            'lowestStockName' => !empty($predictions) ? $predictions[0]['product']['name'] : 'N/A',
            'lowestStockQty' => !empty($predictions) ? $predictions[0]['product']['stock'] : 0,
            'vipCount' => count($segments['vip']),
            'atRiskCount' => count($segments['at_risk']),
            'totalProducts' => $totalProducts,
            'categoryCount' => $categoryCount,
            'topProduct' => $topProduct ? $topProduct['product_name'] : 'N/A',
            'topProductSales' => $topProduct ? $topProduct['total_qty'] : 0
        ];

        if (preg_match('/sale|revenue|earning|money|income/', $q)) {
            $responses = $this->chatbotResponses['sales'];
        } elseif (preg_match('/inventory|stock|supply|warehouse|reorder/', $q)) {
            $responses = $this->chatbotResponses['inventory'];
        } elseif (preg_match('/customer|user|client|buyer|segment/', $q)) {
            $responses = $this->chatbotResponses['customers'];
        } elseif (preg_match('/product|item|goods|catalog/', $q)) {
            $responses = $this->chatbotResponses['products'];
        } else {
            $responses = $this->chatbotResponses['default'];
        }

        $response = $responses[array_rand($responses)];
        $filled = preg_replace_callback('/\{(\w+)\}/', function($m) use ($context) {
            return $context[$m[1]] ?? $m[0];
        }, $response);

        return ['response' => $filled, 'context' => $context];
    }

    private function getDateFilter($period) {
        if ($period === 'week') return "NOW() - INTERVAL 7 DAY";
        elseif ($period === 'month') return "NOW() - INTERVAL 30 DAY";
        elseif ($period === 'year') return "NOW() - INTERVAL 365 DAY";
        return "NOW() - INTERVAL 30 DAY";
    }

    private function getPrevDateFilter($period) {
        if ($period === 'week') return "NOW() - INTERVAL 14 DAY";
        elseif ($period === 'month') return "NOW() - INTERVAL 60 DAY";
        elseif ($period === 'year') return "NOW() - INTERVAL 730 DAY";
        return "NOW() - INTERVAL 60 DAY";
    }
}
