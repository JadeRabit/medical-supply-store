const express = require('express');
const router = express.Router();
const db = require('../database');
const bcrypt = require('bcryptjs');
const multer = require('multer');
const path = require('path');
const ai = require('../ai/engine');

const upload = multer({ dest: path.join(__dirname, '..', 'public', 'uploads') });

const asyncHandler = fn => (req, res, next) => Promise.resolve(fn(req, res, next)).catch(next);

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
  const lowStock = await db.prepare('SELECT * FROM products WHERE reorder_point > 0 AND stock <= reorder_point ORDER BY stock ASC LIMIT 5').all();
  if (lowStock.length === 0) {
    const stockLow = await db.prepare('SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5').all();
    if (stockLow.length > 0) lowStock.push(...stockLow);
  }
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
  const trackingEvents = await db.prepare('SELECT * FROM tracking_events WHERE order_id = ? ORDER BY event_date ASC').all(req.params.id);
  res.render('admin/order-detail', { title: 'Order #' + order.order_number, order, items, trackingEvents });
});

router.post('/orders/status/:id', requireAdmin, async (req, res) => {
  await db.prepare('UPDATE orders SET status = ? WHERE id = ?').run(req.body.status, req.params.id);
  res.redirect('/admin/orders/' + req.params.id);
});

router.post('/orders/:id/tracking', requireAdmin, async (req, res) => {
  const { carrier, tracking_number, status, location, description, eta } = req.body;
  await db.prepare('INSERT INTO tracking_events (order_id, carrier, tracking_number, status, location, description, eta) VALUES (?,?,?,?,?,?,?)')
    .run(req.params.id, carrier || '', tracking_number || '', status || 'pending', location || '', description || '', eta || null);
  if (status === 'shipped' || status === 'in_transit') {
    await db.prepare("UPDATE orders SET status = 'shipped' WHERE id = ? AND status NOT IN ('delivered','cancelled')").run(req.params.id);
  }
  const order = await db.prepare('SELECT order_number FROM orders WHERE id = ?').get(req.params.id);
  try { req.io.to('admin').emit('tracking-update', { orderId: req.params.id, orderNumber: order?.order_number, status }); } catch (e) {}
  res.redirect('/admin/orders/' + req.params.id);
});

router.get('/inventory', requireAdmin, async (req, res) => {
  const products = await db.prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.stock ASC').all();
  const logs = await db.prepare('SELECT il.*, u.name as user_name FROM inventory_log il LEFT JOIN users u ON il.user_id = u.id ORDER BY il.created_at DESC LIMIT 50').all();
  const lowStock = products.filter(p => p.reorder_point > 0 && p.stock <= p.reorder_point);
  res.render('admin/inventory', { title: 'Inventory Management', products, logs, lowStock });
});

router.post('/inventory/adjust/:id', requireAdmin, async (req, res) => {
  const { quantity, reason } = req.body;
  const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(req.params.id);
  if (!product) return res.redirect('/admin/inventory?error=Product not found');
  const qty = parseInt(quantity);
  if (isNaN(qty)) return res.redirect('/admin/inventory?error=Invalid quantity');
  const newStock = product.stock + qty;
  if (newStock < 0) return res.redirect('/admin/inventory?error=Resulting stock cannot be negative');
  await db.prepare('UPDATE products SET stock = ? WHERE id = ?').run(newStock, req.params.id);
  await db.prepare('INSERT INTO inventory_log (product_id, user_id, type, quantity, stock_before, stock_after, notes) VALUES (?,?,?,?,?,?,?)')
    .run(req.params.id, req.session.user.id, qty > 0 ? 'inbound' : 'outbound', qty, product.stock, newStock, reason || 'Manual adjustment');
  req.io?.to('admin')?.emit?.('inventory-update', { productId: req.params.id, productName: product.name, newStock });
  res.redirect('/admin/inventory?success=Stock adjusted');
});

router.post('/inventory/bulk', requireAdmin, async (req, res) => {
  const { updates } = req.body;
  if (!updates || !Array.isArray(updates)) return res.redirect('/admin/inventory?error=No updates provided');
  for (const u of updates) {
    if (u.bin_location !== undefined) {
      await db.prepare('UPDATE products SET bin_location = ? WHERE id = ?').run(u.bin_location, u.id);
    }
    if (u.reorder_point !== undefined) {
      await db.prepare('UPDATE products SET reorder_point = ? WHERE id = ?').run(parseInt(u.reorder_point) || 0, u.id);
    }
  }
  res.redirect('/admin/inventory?success=Bulk update applied');
});

router.get('/inventory/lots', requireAdmin, async (req, res) => {
  const search = req.query.search || '';
  let lots;
  if (search) {
    lots = await db.prepare(`
      SELECT li.*, p.name as product_name, p.slug as product_slug, oi.order_id, o.order_number
      FROM lot_items li
      JOIN products p ON li.product_id = p.id
      LEFT JOIN order_items oi ON li.order_item_id = oi.id
      LEFT JOIN orders o ON oi.order_id = o.id
      WHERE li.lot_number LIKE ? OR li.serial_number LIKE ? OR p.name LIKE ?
      ORDER BY li.created_at DESC LIMIT 50
    `).all(`%${search}%`, `%${search}%`, `%${search}%`);
  } else {
    lots = await db.prepare(`
      SELECT li.*, p.name as product_name, p.slug as product_slug, oi.order_id, o.order_number
      FROM lot_items li
      JOIN products p ON li.product_id = p.id
      LEFT JOIN order_items oi ON li.order_item_id = oi.id
      LEFT JOIN orders o ON oi.order_id = o.id
      ORDER BY li.created_at DESC LIMIT 50
    `).all();
  }
  const products = await db.prepare('SELECT id, name FROM products WHERE prescription_required = 1').all();
  res.render('admin/lots', { title: 'Lot / Serial Tracking', lots, products, search, successMsg: req.query.success || '' });
});

router.post('/lots', requireAdmin, async (req, res) => {
  const { product_id, lot_number, serial_number, expiration_date, quantity } = req.body;
  if (!product_id || !lot_number) return res.redirect('/admin/inventory/lots?error=Product and lot number required');
  await db.prepare('INSERT INTO lot_items (product_id, lot_number, serial_number, expiration_date, quantity) VALUES (?,?,?,?,?)')
    .run(product_id, lot_number, serial_number || null, expiration_date || null, parseInt(quantity) || 1);
  res.redirect('/admin/inventory/lots?success=Lot added');
});

router.post('/lots/edit/:id', requireAdmin, async (req, res) => {
  const { product_id, lot_number, serial_number, expiration_date, quantity, status } = req.body;
  await db.prepare('UPDATE lot_items SET product_id=?, lot_number=?, serial_number=?, expiration_date=?, quantity=?, status=? WHERE id=?')
    .run(product_id, lot_number, serial_number || null, expiration_date || null, parseInt(quantity) || 1, status || 'available', req.params.id);
  res.redirect('/admin/inventory/lots?success=Lot updated');
});

router.post('/lots/status/:id', requireAdmin, async (req, res) => {
  await db.prepare('UPDATE lot_items SET status=? WHERE id=?').run(req.body.status, req.params.id);
  res.redirect('/admin/inventory/lots?success=Status updated');
});

router.post('/lots/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM lot_items WHERE id=?').run(req.params.id);
  res.redirect('/admin/inventory/lots?success=Lot deleted');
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
  const sentiment = await Promise.all(reviews.map(async r => {
    const flag = await db.prepare('SELECT id FROM review_flags WHERE review_id = ? AND flagged_by = ?').get(r.id, req.session.user.id);
    return { ...r, sentiment: ai.analyzeSentiment(r.comment || ''), is_flagged: !!flag };
  }));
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

// Categories
router.get('/categories', requireAdmin, asyncHandler(async (req, res) => {
  const categories = await db.prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c ORDER BY c.name').all();
  res.render('admin/categories', { title: 'Manage Categories', categories });
}));

router.get('/categories/add', requireAdmin, async (req, res) => {
  res.render('admin/category-form', { title: 'Add Category', category: null, error: null });
});

router.post('/categories/add', requireAdmin, async (req, res) => {
  const { name, slug, description } = req.body;
  if (!name || !slug) return res.render('admin/category-form', { title: 'Add Category', category: null, error: 'Name and slug are required' });
  try {
    await db.prepare('INSERT INTO categories (name, slug, description) VALUES (?,?,?)').run(name, slug, description || '');
    res.redirect('/admin/categories');
  } catch (e) {
    res.render('admin/category-form', { title: 'Add Category', category: null, error: e.message });
  }
});

router.get('/categories/edit/:id', requireAdmin, async (req, res) => {
  const category = await db.prepare('SELECT * FROM categories WHERE id = ?').get(req.params.id);
  if (!category) return res.redirect('/admin/categories');
  res.render('admin/category-form', { title: 'Edit Category', category, error: null });
});

router.post('/categories/edit/:id', requireAdmin, async (req, res) => {
  const { name, slug, description } = req.body;
  if (!name || !slug) return res.redirect('/admin/categories/edit/' + req.params.id + '?error=Name and slug are required');
  await db.prepare('UPDATE categories SET name=?, slug=?, description=? WHERE id=?').run(name, slug, description || '', req.params.id);
  res.redirect('/admin/categories');
});

router.post('/categories/delete/:id', requireAdmin, async (req, res) => {
  await db.prepare('DELETE FROM categories WHERE id=?').run(req.params.id);
  res.redirect('/admin/categories');
});

// Banner edit
router.get('/banners/edit/:id', requireAdmin, async (req, res) => {
  const banner = await db.prepare('SELECT * FROM banners WHERE id=?').get(req.params.id);
  if (!banner) return res.redirect('/admin/banners');
  res.render('admin/banner-form', { title: 'Edit Banner', banner, error: null });
});

router.post('/banners/edit/:id', requireAdmin, upload.single('image'), async (req, res) => {
  const { title, subtitle, link, bg_color, sort_order, is_active } = req.body;
  if (req.file) {
    await db.prepare('UPDATE banners SET title=?, subtitle=?, link=?, image=?, bg_color=?, sort_order=?, is_active=? WHERE id=?')
      .run(title, subtitle || '', link || '', '/uploads/' + req.file.filename, bg_color || 'from-blue-600 to-blue-800', parseInt(sort_order) || 0, is_active ? 1 : 0, req.params.id);
  } else {
    await db.prepare('UPDATE banners SET title=?, subtitle=?, link=?, bg_color=?, sort_order=?, is_active=? WHERE id=?')
      .run(title, subtitle || '', link || '', bg_color || 'from-blue-600 to-blue-800', parseInt(sort_order) || 0, is_active ? 1 : 0, req.params.id);
  }
  res.redirect('/admin/banners');
});

// Settings
router.get('/settings', requireAdmin, asyncHandler(async (req, res) => {
  const rows = await db.prepare('SELECT * FROM settings').all();
  const settings = {};
  rows.forEach(r => settings[r.key] = r.value);
  res.render('admin/settings', { title: 'Store Settings', settings, saved: req.query.saved });
}));

router.post('/settings', requireAdmin, asyncHandler(async (req, res) => {
  const knownKeys = ['shipping_threshold', 'shipping_cost', 'tax_rate', 'store_name', 'store_email', 'currency_code', 'currency_symbol', 'order_prefix', 'low_stock_threshold', 'min_order_amount', 'enable_registration'];
  for (const key of knownKeys) {
    if (req.body[key] !== undefined) {
      await db.prepare('INSERT INTO settings (`key`, `value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=?').run(key, String(req.body[key]), String(req.body[key]));
    }
  }
  res.redirect('/admin/settings?saved=1');
}));

// Review flagging
router.post('/reviews/flag/:id', requireAdmin, async (req, res) => {
  const existing = await db.prepare('SELECT id FROM review_flags WHERE review_id = ? AND flagged_by = ?').get(req.params.id, req.session.user.id);
  if (existing) {
    await db.prepare('DELETE FROM review_flags WHERE id = ?').run(existing.id);
  } else {
    await db.prepare('INSERT INTO review_flags (review_id, flagged_by) VALUES (?,?)').run(req.params.id, req.session.user.id);
  }
  res.redirect('/admin/reviews');
});

// Page analytics
router.get('/page-analytics', requireAdmin, asyncHandler(async (req, res) => {
  const totalVisits = (await db.prepare('SELECT COUNT(*) as c FROM page_visits').get()).c;
  const uniqueVisitors = (await db.prepare('SELECT COUNT(DISTINCT ip) as c FROM page_visits').get()).c;
  const visitsByPage = await db.prepare('SELECT page, COUNT(*) as count FROM page_visits GROUP BY page ORDER BY count DESC LIMIT 20').all();
  const dailyTrend = await db.prepare("SELECT DATE(visited_at) as date, COUNT(*) as count FROM page_visits WHERE visited_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY DATE(visited_at) ORDER BY date ASC").all();
  const avgDaily = dailyTrend.length ? (dailyTrend.reduce((sum, d) => sum + d.count, 0) / dailyTrend.length).toFixed(1) : 0;
  const mostVisited = visitsByPage.length ? visitsByPage[0].page : '-';
  res.render('admin/page-analytics', { title: 'Page Analytics', totalVisits, uniqueVisitors, visitsByPage, dailyTrend, avgDaily, mostVisited });
}));

// Wishlist insights
router.get('/wishlist-insights', requireAdmin, asyncHandler(async (req, res) => {
  const items = await db.prepare(`
    SELECT p.id, p.name, p.slug, p.price, p.image, COUNT(w.id) as wishlist_count
    FROM wishlist w JOIN products p ON w.product_id = p.id
    GROUP BY p.id ORDER BY wishlist_count DESC LIMIT 20
  `).all();
  res.render('admin/wishlist-insights', { title: 'Wishlist Insights', items });
}));

module.exports = router;
