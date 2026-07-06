const db = require('../database');

const diagnosticTerms = {
  'blood pressure': ['monitor', 'cuff', 'sphygmomanometer', 'bp apparatus'],
  'stethoscope': ['acoustic', 'cardiology', 'chest piece', 'binaural'],
  'thermometer': ['infrared', 'digital', 'clinical', 'temporal', 'ear'],
  'pulse oximeter': ['spo2', 'oxygen saturation', 'fingertip', 'plethysmograph']
};

const ppeTerms = {
  'mask': ['respirator', 'n95', 'surgical', 'face covering', 'filter'],
  'gloves': ['nitrile', 'latex', 'examination', 'surgical gloves', 'hand protection'],
  'gown': ['isolation', 'protective', 'medical gown', 'coverall']
};

const descriptionTemplates = [
  (p) => `The ${p.name} is a premium medical-grade ${p.category_name?.toLowerCase() || 'product'} designed for healthcare professionals and home care use. Engineered with precision and reliability in mind, it delivers consistent performance you can trust.`,
  (p) => `Discover the ${p.name} - your reliable solution for quality healthcare. Built with advanced materials and rigorous quality control, this ${p.category_name?.toLowerCase() || 'medical product'} meets the highest industry standards.`,
  (p) => `Enhance your medical practice with the ${p.name}. Featuring durable construction and user-friendly design, it's the preferred choice for clinics, hospitals, and home care settings.`,
  (p) => `Professional-grade ${p.name} offering exceptional value and performance. Each unit undergoes strict quality assurance to ensure you receive only the best medical supplies.`
];

const positiveWords = ['excellent', 'great', 'good', 'amazing', 'fantastic', 'perfect', 'love', 'best', 'reliable', 'durable', 'comfortable', 'effective'];
const negativeWords = ['poor', 'bad', 'terrible', 'awful', 'worst', 'defective', 'broken', 'cheap', 'unreliable', 'uncomfortable', 'disappointed', 'useless'];

function generateDescription(product) {
  const idx = Math.floor(Math.random() * descriptionTemplates.length);
  let desc = descriptionTemplates[idx](product);

  const features = [];
  if (product.stock > 100) features.push('High availability with bulk ordering options');
  if (product.price > 50) features.push('Premium quality construction for long-lasting use');
  if (product.price < 30) features.push('Cost-effective solution for budget-conscious buyers');
  if (product.compare_price && product.compare_price > product.price) {
    features.push(`Exceptional value - save $${(product.compare_price - product.price).toFixed(2)} compared to similar products`);
  }
  if (product.prescription_required) {
    features.push('Prescription-grade product requiring professional authorization');
  }

  if (features.length > 0) {
    desc += ' ' + features.join('. ') + '.';
  }

  desc += ' Order your ' + product.name.toLowerCase() + ' today for fast, reliable delivery.';

  return desc;
}

async function demandForecast(productId, daysAhead = 30) {
  const history = await db.prepare(`
    SELECT DATE(o.created_at) as date, SUM(oi.quantity) as qty
    FROM order_items oi JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = ? AND o.status != 'cancelled'
    GROUP BY DATE(o.created_at) ORDER BY date
  `).all(productId);

  const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(productId);
  if (!product) return null;

  const dailySales = {};
  history.forEach(h => { dailySales[h.date] = h.qty; });

  const dates = Object.keys(dailySales).sort();
  if (dates.length === 0) {
    return {
      productId, productName: product.name,
      forecast: Array(daysAhead).fill(0),
      confidence: 'low',
      avgDailySales: 0,
      recommendation: 'No sales history available. Start with minimum stock levels.',
      suggestedStock: Math.max(product.stock, 10)
    };
  }

  const qtyArr = dates.map(d => Number(dailySales[d]));
  const avg = qtyArr.reduce((a, b) => a + b, 0) / qtyArr.length;
  const trend = qtyArr.length > 7 ? (qtyArr.slice(-7).reduce((a, b) => a + b, 0) / 7) : avg;

  const forecast = [];
  for (let i = 0; i < daysAhead; i++) {
    const base = trend || avg || 1;
    const noise = (Math.random() - 0.5) * base * 0.4;
    const dayOfWeek = new Date(Date.now() + i * 86400000).getDay();
    const weekendBoost = (dayOfWeek === 0 || dayOfWeek === 6) ? 1.2 : 1.0;
    forecast.push(Math.max(0, Math.round((base + noise) * weekendBoost)));
  }

  const totalForecast = forecast.reduce((a, b) => a + b, 0);
  const confidence = qtyArr.length > 20 ? 'high' : qtyArr.length > 5 ? 'medium' : 'low';

  let recommendation;
  const suggestedStock = Math.max(Math.ceil(totalForecast * 1.3), 10);
  if (product.stock < totalForecast) {
    recommendation = `Predicted demand of ${totalForecast} units in next ${daysAhead} days exceeds current stock (${product.stock}). Reorder immediately. Suggested stock level: ${suggestedStock}.`;
  } else if (product.stock > totalForecast * 2) {
    recommendation = `Current stock (${product.stock}) is well above predicted demand (${totalForecast}). Consider promotions to reduce inventory.`;
  } else {
    recommendation = `Stock levels are adequate for predicted demand of ${totalForecast} units. Suggested reorder point: ${suggestedStock}.`;
  }

  return { productId, productName: product.name, forecast, confidence, avgDailySales: avg, recommendation, suggestedStock, totalForecast };
}

async function getRecommendations(userId, productId, limit = 4) {
  if (!userId) {
    const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(productId);
    if (!product) return [];
    return db.prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT ?')
      .all(product.category_id, productId, limit);
  }

  const userOrders = (await db.prepare('SELECT DISTINCT product_id FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ?')
    .all(userId)).map(r => r.product_id);

  if (userOrders.length > 0) {
    const placeholders = userOrders.map(() => '?').join(',');
    const coPurchased = await db.prepare(`
      SELECT oi2.product_id, p.*, COUNT(*) as score
      FROM order_items oi1
      JOIN order_items oi2 ON oi1.order_id = oi2.order_id AND oi2.product_id != oi1.product_id
      JOIN products p ON oi2.product_id = p.id
      WHERE oi1.product_id IN (${placeholders}) AND oi2.product_id != ?
      GROUP BY oi2.product_id ORDER BY score DESC LIMIT ?
    `).all(...userOrders, productId, limit);
    if (coPurchased.length >= limit) return coPurchased;
  }

  const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(productId);
  if (!product) return db.prepare('SELECT * FROM products ORDER BY RAND() LIMIT ?').all(limit);
  return db.prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT ?')
    .all(product.category_id, productId, limit);
}

function analyzeSentiment(text) {
  if (!text) return { score: 0, label: 'neutral', positiveWords: [], negativeWords: [] };
  const words = text.toLowerCase().split(/\s+/);
  const foundPos = words.filter(w => positiveWords.includes(w));
  const foundNeg = words.filter(w => negativeWords.includes(w));
  const score = foundPos.length - foundNeg.length;
  let label = 'neutral';
  if (score > 0) label = 'positive';
  if (score < 0) label = 'negative';
  return { score, label, positiveWords: foundPos, negativeWords: foundNeg };
}

async function priceOptimization(productId) {
  const product = await db.prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?').get(productId);
  if (!product) return null;

  const sales = await db.prepare(`
    SELECT oi.price, SUM(oi.quantity) as qty
    FROM order_items oi JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = ? AND o.status != 'cancelled'
    GROUP BY oi.price ORDER BY qty DESC
  `).all(productId);

  const currentPrice = product.price;
  const competitorRows = await db.prepare('SELECT price FROM products WHERE category_id = ? AND id != ? AND price > 0')
    .all(product.category_id, productId);
  const competitors = competitorRows.map(r => r.price);

  const avgCompetitorPrice = competitors.length > 0
    ? competitors.reduce((a, b) => a + b, 0) / competitors.length
    : currentPrice;

  let suggestion, confidence;
  const priceDiff = ((currentPrice - avgCompetitorPrice) / avgCompetitorPrice) * 100;

  if (sales.length === 0) {
    if (priceDiff > 20) {
      suggestion = `Price is ${priceDiff.toFixed(0)}% above category average ($${avgCompetitorPrice.toFixed(2)}). Consider lowering to $${avgCompetitorPrice.toFixed(2)} to improve sales.`;
      confidence = 'medium';
    } else if (priceDiff < -20) {
      suggestion = `Price is ${Math.abs(priceDiff).toFixed(0)}% below category average. Consider raising to $${avgCompetitorPrice.toFixed(2)} for better margins.`;
      confidence = 'medium';
    } else {
      suggestion = `Price is competitive with category average of $${avgCompetitorPrice.toFixed(2)}. Current pricing is optimal.`;
      confidence = 'high';
    }
  } else {
    const totalSold = sales.reduce((a, b) => a + b.qty, 0);
    if (totalSold > 50 && priceDiff < 10) {
      suggestion = `Strong sales volume with competitive pricing. A small increase of $${(currentPrice * 0.05).toFixed(2)} could boost revenue without significant impact on demand.`;
      confidence = 'medium';
    } else if (totalSold < 10 && priceDiff > 0) {
      suggestion = `Low sales volume at current price. A promotional discount of 15-20% could help gain market traction.`;
      confidence = 'low';
    } else {
      suggestion = `Current pricing appears optimal based on sales performance and market position.`;
      confidence = 'high';
    }
  }

  return { productId, productName: product.name, currentPrice, avgCompetitorPrice, suggestion, confidence };
}

async function customerSegmentation() {
  const customers = await db.prepare(`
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
  `).all();

  const now = new Date();
  const segments = { vip: [], regular: [], at_risk: [], new: [], inactive: [] };

  customers.forEach(c => {
    const totalSpent = Number(c.total_spent);
    const orderCount = Number(c.order_count);
    const lastOrder = c.last_order ? new Date(c.last_order) : null;
    const daysSinceLastOrder = lastOrder ? Math.floor((now - lastOrder) / 86400000) : 999;
    const daysSinceJoined = Math.floor((now - new Date(c.joined)) / 86400000);

    if (totalSpent > 500 || orderCount >= 5) {
      segments.vip.push({ ...c, totalSpent, orderCount, avgOrder: Number(c.avg_order), segment: 'VIP', daysSinceLastOrder });
    } else if (orderCount >= 2 && daysSinceLastOrder < 90) {
      segments.regular.push({ ...c, totalSpent, orderCount, avgOrder: Number(c.avg_order), segment: 'Regular', daysSinceLastOrder });
    } else if (orderCount >= 1 && daysSinceLastOrder >= 90) {
      segments.at_risk.push({ ...c, totalSpent, orderCount, avgOrder: Number(c.avg_order), segment: 'At Risk', daysSinceLastOrder });
    } else if (daysSinceJoined < 30) {
      segments.new.push({ ...c, totalSpent, orderCount, avgOrder: Number(c.avg_order), segment: 'New', daysSinceLastOrder });
    } else {
      segments.inactive.push({ ...c, totalSpent, orderCount, avgOrder: Number(c.avg_order), segment: 'Inactive', daysSinceLastOrder });
    }
  });

  return segments;
}

async function inventoryPredictions() {
  const products = await db.prepare('SELECT * FROM products ORDER BY stock ASC').all();
  const insights = [];

  for (const p of products) {
    const forecast = await demandForecast(p.id, 30);
    const stock = p.stock;

    if (stock === 0) {
      insights.push({ product: p, severity: 'critical', message: `"${p.name}" is out of stock. Immediate restocking required.` });
    } else if (forecast && stock < forecast.totalForecast) {
      insights.push({ product: p, severity: 'warning', message: `"${p.name}" has ${stock} units but next 30-day demand predicted at ${forecast.totalForecast}. Reorder soon.` });
    } else if (stock <= 5) {
      insights.push({ product: p, severity: 'low', message: `"${p.name}" is running low (${stock} left). Consider restocking.` });
    }

    if (forecast && forecast.avgDailySales > 0) {
      const daysRemaining = stock / forecast.avgDailySales;
      if (daysRemaining < 15 && daysRemaining > 0) {
        insights.push({ product: p, severity: 'info', message: `"${p.name}" will run out in approximately ${Math.round(daysRemaining)} days at current sales rate.` });
      }
    }
  }

  return insights.sort((a, b) => {
    const severityOrder = { critical: 0, warning: 1, low: 2, info: 3 };
    return severityOrder[a.severity] - severityOrder[b.severity];
  });
}

async function getSalesInsights(period = 'month') {
  let dateFilter;
  if (period === 'week') dateFilter = "NOW() - INTERVAL 7 DAY";
  else if (period === 'month') dateFilter = "NOW() - INTERVAL 30 DAY";
  else if (period === 'year') dateFilter = "NOW() - INTERVAL 365 DAY";
  else dateFilter = "NOW() - INTERVAL 30 DAY";

  let prevDateFilter;
  if (period === 'week') prevDateFilter = "NOW() - INTERVAL 14 DAY";
  else if (period === 'month') prevDateFilter = "NOW() - INTERVAL 60 DAY";
  else if (period === 'year') prevDateFilter = "NOW() - INTERVAL 730 DAY";
  else prevDateFilter = "NOW() - INTERVAL 60 DAY";

  const revenue = (await db.prepare(`SELECT COALESCE(SUM(total),0) as val FROM orders WHERE created_at >= ${dateFilter} AND status != 'cancelled'`).get()).val;
  const prevRevenue = (await db.prepare(`SELECT COALESCE(SUM(total),0) as val FROM orders WHERE created_at >= ${prevDateFilter} AND created_at < ${dateFilter} AND status != 'cancelled'`).get()).val;

  const growth = prevRevenue > 0 ? ((Number(revenue) - Number(prevRevenue)) / Number(prevRevenue)) * 100 : 0;

  const topCategory = await db.prepare(`
    SELECT c.name, COALESCE(SUM(oi.total),0) as revenue
    FROM order_items oi JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE o.created_at >= ${dateFilter}
    GROUP BY c.id ORDER BY revenue DESC LIMIT 1
  `).get();

  const totalOrders = (await db.prepare(`SELECT COUNT(*) as val FROM orders WHERE created_at >= ${dateFilter}`).get()).val;
  const shippedOrders = (await db.prepare(`SELECT COUNT(*) as val FROM orders WHERE created_at >= ${dateFilter} AND status = 'shipped'`).get()).val;
  const deliveredOrders = (await db.prepare(`SELECT COUNT(*) as val FROM orders WHERE created_at >= ${dateFilter} AND status = 'delivered'`).get()).val;
  const pendingOrders = (await db.prepare(`SELECT COUNT(*) as val FROM orders WHERE created_at >= ${dateFilter} AND status = 'pending'`).get()).val;

  const repeatRateRow = await db.prepare(`
    SELECT COUNT(*) as repeat_customers FROM (
      SELECT user_id FROM orders WHERE created_at >= ${dateFilter}
      GROUP BY user_id HAVING COUNT(*) > 1
    ) as r
  `).get();
  const repeatRate = repeatRateRow ? repeatRateRow.repeat_customers : 0;
  const totalCustomers = (await db.prepare(`SELECT COUNT(DISTINCT user_id) as c FROM orders WHERE created_at >= ${dateFilter}`).get()).c;

  return {
    revenue: Number(revenue), prevRevenue: Number(prevRevenue), growth,
    topCategory: topCategory?.name || null, topCategoryRevenue: topCategory ? Number(topCategory.revenue) : 0,
    totalOrders: Number(totalOrders), shippedOrders: Number(shippedOrders),
    deliveredOrders: Number(deliveredOrders), pendingOrders: Number(pendingOrders),
    repeatRate: totalCustomers > 0 ? ((repeatRate / totalCustomers) * 100).toFixed(1) : 0,
    repeatCustomers: Number(repeatRate), totalCustomers: Number(totalCustomers)
  };
}

const chatbotResponses = {
  sales: [
    'Based on recent data, your {period} revenue is ${revenue} with {growth}% growth compared to the previous period.',
    'Your top-selling category is {topCategory}, generating ${topCategoryRevenue} in revenue.',
    'You have processed {totalOrders} orders in this period with {deliveredOrders} delivered successfully.'
  ],
  inventory: [
    'There are {lowStock} products running low on stock. {criticalStock} items are critically low and need immediate attention.',
    'The product with the lowest stock is "{lowestStockName}" with only {lowestStockQty} units remaining.',
    'I recommend setting up automatic reorder points for products with less than 10 units of stock.'
  ],
  customers: [
    'You have {totalCustomers} active customers with a {repeatRate}% repeat purchase rate.',
    'Your VIP segment has {vipCount} high-value customers who have spent over $500 each.',
    'There are {atRiskCount} customers at risk of churn who haven\'t ordered in 90+ days.'
  ],
  products: [
    'You have {totalProducts} products across {categoryCount} categories.',
    'Your most popular product by sales volume is "{topProduct}" with {topProductSales} units sold.',
    'Consider adding more products in your top-performing categories to maximize revenue.'
  ],
  default: [
    'I can help you with sales analytics, inventory management, customer insights, and product information. Try asking about "sales", "inventory", "customers", or "products".',
    'I analyze your store data in real-time. Ask me about revenue trends, stock alerts, or customer behavior.',
    'Here are some things you can ask me: "How are my sales?", "Any inventory alerts?", "Tell me about my customers", or "Product performance".'
  ]
};

async function chatQuery(query, period = 'month') {
  const q = query.toLowerCase();
  const [insights, predictions, segments] = await Promise.all([
    getSalesInsights(period),
    inventoryPredictions(),
    customerSegmentation()
  ]);

  const lowStock = predictions.filter(p => p.severity === 'critical' || p.severity === 'warning');
  const criticalStock = predictions.filter(p => p.severity === 'critical');

  const topProduct = await db.prepare(`
    SELECT oi.product_name, SUM(oi.quantity) as total_qty
    FROM order_items oi JOIN orders o ON oi.order_id = o.id
    WHERE o.created_at >= NOW() - INTERVAL 30 DAY AND o.status != 'cancelled'
    GROUP BY oi.product_id ORDER BY total_qty DESC LIMIT 1
  `).get();

  const totalProducts = (await db.prepare('SELECT COUNT(*) as c FROM products').get()).c;
  const categoryCount = (await db.prepare('SELECT COUNT(*) as c FROM categories').get()).c;

  const context = {
    period,
    revenue: insights.revenue.toFixed(2),
    growth: insights.growth >= 0 ? '+' + insights.growth.toFixed(1) : insights.growth.toFixed(1),
    topCategory: insights.topCategory || 'N/A',
    topCategoryRevenue: insights.topCategoryRevenue.toFixed(2),
    totalOrders: insights.totalOrders,
    shippedOrders: insights.shippedOrders,
    deliveredOrders: insights.deliveredOrders,
    pendingOrders: insights.pendingOrders,
    repeatRate: insights.repeatRate,
    totalCustomers: insights.totalCustomers,
    lowStock: lowStock.length,
    criticalStock: criticalStock.length,
    lowestStockName: predictions[0]?.product?.name || 'N/A',
    lowestStockQty: predictions[0]?.product?.stock || 0,
    vipCount: segments.vip.length,
    atRiskCount: segments.at_risk.length,
    totalProducts,
    categoryCount,
    topProduct: topProduct?.product_name || 'N/A',
    topProductSales: topProduct?.total_qty || 0
  };

  let responses;
  if (q.includes('sale') || q.includes('revenue') || q.includes('earning') || q.includes('money') || q.includes('income')) {
    responses = chatbotResponses.sales;
  } else if (q.includes('inventory') || q.includes('stock') || q.includes('supply') || q.includes('warehouse') || q.includes('reorder')) {
    responses = chatbotResponses.inventory;
  } else if (q.includes('customer') || q.includes('user') || q.includes('client') || q.includes('buyer') || q.includes('segment')) {
    responses = chatbotResponses.customers;
  } else if (q.includes('product') || q.includes('item') || q.includes('goods') || q.includes('catalog')) {
    responses = chatbotResponses.products;
  } else {
    responses = chatbotResponses.default;
  }

  const response = responses[Math.floor(Math.random() * responses.length)];
  const filled = response.replace(/\{(\w+)\}/g, (match, key) => context[key] !== undefined ? context[key] : match);

  return { response: filled, context };
}

module.exports = {
  generateDescription,
  demandForecast,
  getRecommendations,
  analyzeSentiment,
  priceOptimization,
  customerSegmentation,
  inventoryPredictions,
  getSalesInsights,
  chatQuery
};
