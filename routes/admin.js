const express = require('express');
const router = express.Router();
const db = require('../database');
const bcrypt = require('bcryptjs');
const multer = require('multer');
const path = require('path');
const ai = require('../ai/engine');

const upload = multer({ dest: path.join(__dirname, '..', 'public', 'uploads') });

function requireAdmin(req, res, next) {
  if (!req.session.user || req.session.user.role !== 'admin') {
    return res.redirect('/admin/login');
  }
  next();
}

router.get('/login', (req, res) => {
  if (req.session.user && req.session.user.role === 'admin') return res.redirect('/admin');
  res.render('admin/login', { title: 'Admin Login', error: null });
});

router.post('/login', async (req, res) => {
  const { email, password } = req.body;
  const user = await db.prepare('SELECT * FROM users WHERE email = ? AND role = ?').get(email, 'admin');
  if (user && bcrypt.compareSync(password, user.password)) {
    req.session.user = { id: user.id, name: user.name, email: user.email, role: user.role };
    return res.redirect('/admin');
  }
  res.render('admin/login', { title: 'Admin Login', error: 'Invalid credentials' });
});

router.get('/logout', (req, res) => {
  req.session.destroy();
  res.redirect('/admin/login');
});

router.get('/', requireAdmin, async (req, res) => {
  const totalProducts = (await db.prepare('SELECT COUNT(*) as c FROM products').get()).c;
  const totalOrders = (await db.prepare('SELECT COUNT(*) as c FROM orders').get()).c;
  const totalUsers = (await db.prepare('SELECT COUNT(*) as c FROM users WHERE role = ?').get('customer')).c;
  const revenue = (await db.prepare('SELECT COALESCE(SUM(total),0) as c FROM orders WHERE status != ?').get('cancelled')).c;
  const recentOrders = await db.prepare('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5').all();
  const lowStock = await db.prepare('SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5').all();
  const pendingReviews = (await db.prepare('SELECT COUNT(*) as c FROM reviews').get()).c;

  const insights = await ai.getSalesInsights('month');
  const predictions = await ai.inventoryPredictions();
  const segments = await ai.customerSegmentation();

  res.render('admin/dashboard', {
    title: 'Admin Dashboard', totalProducts, totalOrders, totalUsers, revenue,
    recentOrders, lowStock, pendingReviews, insights, predictions, segments
  });
});

router.get('/products', requireAdmin, async (req, res) => {
  const products = await db.prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC').all();
  res.render('admin/products', { title: 'Manage Products', products });
});

router.get('/products/add', requireAdmin, async (req, res) => {
  const categories = await db.prepare('SELECT * FROM categories').all();
  res.render('admin/product-form', { title: 'Add Product', product: null, categories, error: null });
});

router.post('/products/add', requireAdmin, upload.single('image'), async (req, res) => {
  const { name, description, price, compare_price, stock, category_id, featured, prescription_required } = req.body;
  const slug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
  const image = req.file ? '/uploads/' + req.file.filename : null;
  try {
    await db.prepare('INSERT INTO products (name, slug, description, price, compare_price, stock, category_id, image, featured, prescription_required) VALUES (?,?,?,?,?,?,?,?,?,?)')
      .run(name, slug, description || '', parseFloat(price), parseFloat(compare_price || 0) || null, parseInt(stock), parseInt(category_id) || null, image, featured ? 1 : 0, prescription_required ? 1 : 0);
    res.redirect('/admin/products');
  } catch (e) {
    const categories = await db.prepare('SELECT * FROM categories').all();
    res.render('admin/product-form', { title: 'Add Product', product: null, categories, error: e.message });
  }
});

router.get('/products/edit/:id', requireAdmin, async (req, res) => {
  const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(req.params.id);
  const categories = await db.prepare('SELECT * FROM categories').all();
  res.render('admin/product-form', { title: 'Edit Product', product, categories, error: null });
});

router.post('/products/edit/:id', requireAdmin, upload.single('image'), async (req, res) => {
  const { name, description, price, compare_price, stock, category_id, featured, prescription_required } = req.body;
  const slug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
  let image = req.body.existing_image;
  if (req.file) image = '/uploads/' + req.file.filename;
  try {
    await db.prepare('UPDATE products SET name=?, slug=?, description=?, price=?, compare_price=?, stock=?, category_id=?, image=?, featured=?, prescription_required=? WHERE id=?')
      .run(name, slug, description || '', parseFloat(price), parseFloat(compare_price || 0) || null, parseInt(stock), parseInt(category_id) || null, image, featured ? 1 : 0, prescription_required ? 1 : 0, req.params.id);
    res.redirect('/admin/products');
  } catch (e) {
    const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(req.params.id);
    const categories = await db.prepare('SELECT * FROM categories').all();
    res.render('admin/product-form', { title: 'Edit Product', product, categories, error: e.message });
  }
});

router.post('/products/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM products WHERE id = ?').run(req.params.id);
  res.redirect('/admin/products');
});

router.post('/products/generate-description/:id', requireAdmin, async (req, res) => {
  const product = await db.prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?').get(req.params.id);
  if (!product) return res.json({ error: 'Product not found' });
  const description = ai.generateDescription(product);
  res.json({ description });
});

router.get('/products/forecast', requireAdmin, async (req, res) => {
  const products = await db.prepare('SELECT * FROM products ORDER BY name').all();
  const forecastResults = await Promise.all(products.map(p => ai.demandForecast(p.id, 30)));
  const forecasts = forecastResults.filter(Boolean);
  res.render('admin/demand-forecast', { title: 'AI Demand Forecast', forecasts });
});

router.get('/products/forecast/:id', requireAdmin, async (req, res) => {
  const forecast = await ai.demandForecast(req.params.id, 30);
  if (!forecast) return res.json({ error: 'Product not found' });
  res.json(forecast);
});

router.get('/inventory-ai', requireAdmin, async (req, res) => {
  const predictions = await ai.inventoryPredictions();
  const products = await db.prepare('SELECT * FROM products ORDER BY name').all();
  res.render('admin/inventory-ai', { title: 'AI Inventory Intelligence', predictions, products });
});

router.get('/orders', requireAdmin, async (req, res) => {
  const status = req.query.status || '';
  let orders;
  if (status) {
    orders = await db.prepare('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = ? ORDER BY o.created_at DESC').all(status);
  } else {
    orders = await db.prepare('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC').all();
  }
  res.render('admin/orders', { title: 'Manage Orders', orders, currentStatus: status });
});

router.get('/orders/:id', requireAdmin, async (req, res) => {
  const order = await db.prepare('SELECT o.*, u.name as user_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?').get(req.params.id);
  if (!order) return res.redirect('/admin/orders');
  const items = await db.prepare('SELECT * FROM order_items WHERE order_id = ?').all(order.id);
  res.render('admin/order-detail', { title: 'Order #' + order.order_number, order, items });
});

router.post('/orders/status/:id', requireAdmin, async (req, res) => {
  await db.prepare('UPDATE orders SET status = ? WHERE id = ?').run(req.body.status, req.params.id);
  res.redirect('/admin/orders/' + req.params.id);
});

router.get('/users', requireAdmin, async (req, res) => {
  const users = await db.prepare('SELECT * FROM users ORDER BY created_at DESC').all();
  res.render('admin/users', { title: 'Manage Users', users });
});

router.post('/users/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM users WHERE id = ? AND role = ?').run(req.params.id, 'customer');
  res.redirect('/admin/users');
});

router.get('/reports', requireAdmin, async (req, res) => {
  const period = req.query.period || 'month';

  let dateFilter;
  if (period === 'week') dateFilter = "NOW() - INTERVAL 7 DAY";
  else if (period === 'month') dateFilter = "NOW() - INTERVAL 30 DAY";
  else if (period === 'year') dateFilter = "NOW() - INTERVAL 365 DAY";
  else dateFilter = "NOW() - INTERVAL 30 DAY";

  const totalRevenue = (await db.prepare(`SELECT COALESCE(SUM(total),0) as val FROM orders WHERE created_at >= ${dateFilter} AND status != 'cancelled'`).get()).val;
  const totalOrders = (await db.prepare(`SELECT COUNT(*) as val FROM orders WHERE created_at >= ${dateFilter}`).get()).val;
  const newUsers = (await db.prepare(`SELECT COUNT(*) as val FROM users WHERE created_at >= ${dateFilter} AND role = 'customer'`).get()).val;
  const avgOrder = (await db.prepare(`SELECT COALESCE(AVG(total),0) as val FROM orders WHERE created_at >= ${dateFilter} AND status != 'cancelled'`).get()).val;

  const topProducts = await db.prepare(`
    SELECT oi.product_name, SUM(oi.quantity) as total_qty, SUM(oi.total) as total_revenue
    FROM order_items oi JOIN orders o ON oi.order_id = o.id
    WHERE o.created_at >= ${dateFilter}
    GROUP BY oi.product_id ORDER BY total_qty DESC LIMIT 10
  `).all();

  const dailySales = await db.prepare(`
    SELECT DATE(created_at) as date, COUNT(*) as orders, COALESCE(SUM(total),0) as revenue
    FROM orders WHERE created_at >= ${dateFilter} AND status != 'cancelled'
    GROUP BY DATE(created_at) ORDER BY date
  `).all();

  const categorySales = await db.prepare(`
    SELECT c.name, COALESCE(SUM(oi.total),0) as revenue
    FROM order_items oi JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE o.created_at >= ${dateFilter}
    GROUP BY c.id ORDER BY revenue DESC
  `).all();

  const ordersByStatus = await db.prepare(`
    SELECT status, COUNT(*) as count FROM orders WHERE created_at >= ${dateFilter}
    GROUP BY status
  `).all();

  const monthlyGrowth = await db.prepare(`
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as orders, COALESCE(SUM(total),0) as revenue
    FROM orders WHERE status != 'cancelled'
    GROUP BY month ORDER BY month DESC LIMIT 12
  `).all();

  const repeatRate = (await db.prepare(`
    SELECT COUNT(*) as repeat_customers FROM (
      SELECT user_id FROM orders WHERE created_at >= ${dateFilter}
      GROUP BY user_id HAVING COUNT(*) > 1
    ) as r
  `).get()).repeat_customers;

  const totalCustomers = (await db.prepare(`SELECT COUNT(DISTINCT user_id) as c FROM orders WHERE created_at >= ${dateFilter}`).get()).c;

  const lowStockItems = await db.prepare('SELECT name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5').all();

  const insights = await ai.getSalesInsights(period);
  const priceOpts = [];
  for (const p of topProducts.slice(0, 5)) {
    const product = await db.prepare('SELECT * FROM products WHERE name = ?').get(p.product_name);
    if (product) priceOpts.push(await ai.priceOptimization(product.id));
  }

  res.render('admin/reports', {
    title: 'AI Reports',
    period, totalRevenue, totalOrders, newUsers, avgOrder,
    topProducts, dailySales, categorySales, ordersByStatus,
    monthlyGrowth, repeatRate, totalCustomers, lowStockItems,
    insights, priceOpts
  });
});

router.get('/customers/segmentation', requireAdmin, async (req, res) => {
  const segments = await ai.customerSegmentation();
  res.render('admin/customer-segments', { title: 'AI Customer Segmentation', segments });
});

router.get('/chatbot', requireAdmin, (req, res) => {
  res.render('admin/ai-chatbot', { title: 'AI Assistant' });
});

router.post('/chatbot/ask', requireAdmin, async (req, res) => {
  const { query, period } = req.body;
  const result = await ai.chatQuery(query, period || 'month');
  res.json(result);
});

router.get('/reviews', requireAdmin, async (req, res) => {
  const status = req.query.status || 'all';
  let reviews;
  if (status === 'flagged') {
    reviews = await db.prepare('SELECT r.*, u.name as user_name, p.name as product_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN products p ON r.product_id = p.id WHERE r.id IN (SELECT DISTINCT review_id FROM review_flags) ORDER BY r.created_at DESC').all();
  } else {
    reviews = await db.prepare('SELECT r.*, u.name as user_name, p.name as product_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN products p ON r.product_id = p.id ORDER BY r.created_at DESC').all();
  }
  const sentiment = reviews.map(r => ({ ...r, sentiment: ai.analyzeSentiment(r.comment || '') }));
  res.render('admin/reviews', { title: 'Manage Reviews', reviews: sentiment });
});

router.post('/reviews/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM reviews WHERE id = ?').run(req.params.id);
  res.redirect('/admin/reviews');
});

router.get('/coupons', requireAdmin, async (req, res) => {
  const coupons = await db.prepare('SELECT * FROM coupons ORDER BY created_at DESC').all();
  res.render('admin/coupons', { title: 'Manage Coupons', coupons });
});

router.get('/coupons/add', requireAdmin, (req, res) => {
  res.render('admin/coupon-form', { title: 'Add Coupon', coupon: null, error: null });
});

router.post('/coupons/add', requireAdmin, async (req, res) => {
  const { code, discount_type, discount_value, min_order, max_uses, expires_at } = req.body;
  if (!code || !discount_type || !discount_value) {
    return res.render('admin/coupon-form', { title: 'Add Coupon', coupon: null, error: 'Code, type, and value are required' });
  }
  try {
    await db.prepare('INSERT INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at) VALUES (?,?,?,?,?,?)')
      .run(code.toUpperCase(), discount_type, parseFloat(discount_value), parseFloat(min_order || 0), parseInt(max_uses || 0), expires_at || null);
    res.redirect('/admin/coupons');
  } catch (e) {
    res.render('admin/coupon-form', { title: 'Add Coupon', coupon: null, error: e.message });
  }
});

router.get('/coupons/edit/:id', requireAdmin, async (req, res) => {
  const coupon = await db.prepare('SELECT * FROM coupons WHERE id = ?').get(req.params.id);
  res.render('admin/coupon-form', { title: 'Edit Coupon', coupon, error: null });
});

router.post('/coupons/edit/:id', requireAdmin, async (req, res) => {
  const { code, discount_type, discount_value, min_order, max_uses, expires_at, is_active } = req.body;
  try {
    await db.prepare('UPDATE coupons SET code=?, discount_type=?, discount_value=?, min_order=?, max_uses=?, expires_at=?, is_active=? WHERE id=?')
      .run(code.toUpperCase(), discount_type, parseFloat(discount_value), parseFloat(min_order || 0), parseInt(max_uses || 0), expires_at || null, is_active ? 1 : 0, req.params.id);
    res.redirect('/admin/coupons');
  } catch (e) {
    const coupon = await db.prepare('SELECT * FROM coupons WHERE id = ?').get(req.params.id);
    res.render('admin/coupon-form', { title: 'Edit Coupon', coupon, error: e.message });
  }
});

router.post('/coupons/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM coupons WHERE id = ?').run(req.params.id);
  res.redirect('/admin/coupons');
});

router.get('/banners', requireAdmin, async (req, res) => {
  const banners = await db.prepare('SELECT * FROM banners ORDER BY sort_order ASC').all();
  res.render('admin/banners', { title: 'Manage Banners', banners });
});

router.get('/banners/add', requireAdmin, (req, res) => {
  res.render('admin/banner-form', { title: 'Add Banner', banner: null, error: null });
});

router.post('/banners/add', requireAdmin, upload.single('image'), async (req, res) => {
  const { title, subtitle, link, bg_color, is_active, sort_order } = req.body;
  const image = req.file ? '/uploads/' + req.file.filename : null;
  try {
    await db.prepare('INSERT INTO banners (title, subtitle, link, image, bg_color, is_active, sort_order) VALUES (?,?,?,?,?,?,?)')
      .run(title, subtitle || '', link || '', image, bg_color || 'from-blue-600 to-blue-800', is_active ? 1 : 0, parseInt(sort_order || 0));
    res.redirect('/admin/banners');
  } catch (e) {
    res.render('admin/banner-form', { title: 'Add Banner', banner: null, error: e.message });
  }
});

router.post('/banners/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM banners WHERE id = ?').run(req.params.id);
  res.redirect('/admin/banners');
});

router.get('/subscribers', requireAdmin, async (req, res) => {
  const subscribers = await db.prepare('SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC').all();
  res.render('admin/subscribers', { title: 'Newsletter Subscribers', subscribers });
});

module.exports = router;
