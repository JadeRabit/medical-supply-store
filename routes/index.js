const express = require('express');
const router = express.Router();
const db = require('../database');

router.get('/', async (req, res) => {
  const featured = await db.prepare('SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 8').all();
  const categories = await db.prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c').all();
  const latest = await db.prepare('SELECT * FROM products ORDER BY created_at DESC LIMIT 4').all();
  const banners = await db.prepare('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC').all();
  const landingReviews = await db.prepare(`
    SELECT r.rating, r.comment, r.created_at, u.name as user_name, p.name as product_name, p.slug as product_slug
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    ORDER BY RAND() LIMIT 4
  `).all();

  res.render('index', { title: 'Home', featured, categories, latest, banners, landingReviews });
});

router.get('/account', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const userId = req.session.user.id;

  const orders = await db.prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC').all(userId);
  const orderCount = orders.length;

  const wishlistItems = await db.prepare('SELECT p.*, w.id as wishlist_id FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?').all(userId);
  const wishlistCount = wishlistItems.length;

  const reviewCount = (await db.prepare('SELECT COUNT(*) as c FROM reviews WHERE user_id = ?').get(userId)).c;

  const addresses = await db.prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC').all(userId);
  const addressCount = addresses.length;

  const activity = (await db.prepare(`
    (SELECT 'order' as type, CONCAT('Placed order #', order_number) as text, created_at as date FROM orders WHERE user_id = ?)
    UNION ALL
    (SELECT 'review' as type, CONCAT('Reviewed a product') as text, created_at as date FROM reviews WHERE user_id = ?)
    UNION ALL
    (SELECT 'wishlist' as type, CONCAT('Added item to wishlist') as text, created_at as date FROM wishlist WHERE user_id = ?)
    ORDER BY date DESC LIMIT 5
  `).all(userId, userId, userId)).map(a => ({ ...a, icon: a.type === 'order' ? 'fa-shopping-bag' : a.type === 'review' ? 'fa-star' : 'fa-heart' }));

  const tab = req.query.tab || 'profile';
  const successMsg = req.query.order ? 'Order #' + req.query.order + ' placed successfully!' : (req.query.success || null);
  const errorMsg = req.query.error || null;

  res.render('account', {
    title: 'My Account', orders, orderCount, wishlistItems, wishlistCount,
    reviewCount, addresses, addressCount, activity, tab, successMsg, errorMsg
  });
});

router.post('/account/profile', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const { name, email, phone, address } = req.body;
  if (!name || !email) return res.redirect('/account?error=Name and email are required');
  await db.prepare('UPDATE users SET name=?, email=?, phone=?, address=? WHERE id=?')
    .run(name, email, phone || '', address || '', req.session.user.id);
  req.session.user.name = name;
  req.session.user.email = email;
  res.redirect('/account?success=Profile updated successfully');
});

router.post('/account/password', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const { current_password, new_password, confirm_password } = req.body;
  if (!current_password || !new_password || !confirm_password) {
    return res.redirect('/account?error=All password fields are required');
  }
  if (new_password !== confirm_password) {
    return res.redirect('/account?error=New passwords do not match');
  }
  if (new_password.length < 6) {
    return res.redirect('/account?error=Password must be at least 6 characters');
  }
  const user = await db.prepare('SELECT * FROM users WHERE id = ?').get(req.session.user.id);
  if (!user || !require('bcryptjs').compareSync(current_password, user.password)) {
    return res.redirect('/account?error=Current password is incorrect');
  }
  const hashed = require('bcryptjs').hashSync(new_password, 10);
  await db.prepare('UPDATE users SET password=? WHERE id=?').run(hashed, req.session.user.id);
  res.redirect('/account?success=Password changed successfully');
});

router.post('/account/addresses', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const { label, street, city, state, zip, country, is_default } = req.body;
  if (!street || !city || !state || !zip) return res.redirect('/account?error=Street, city, state, and zip are required');
  const hasAddresses = await db.prepare('SELECT COUNT(*) as c FROM addresses WHERE user_id = ?').get(req.session.user.id);
  const makeDefault = is_default || hasAddresses.c === 0 ? 1 : 0;
  if (makeDefault) {
    await db.prepare('UPDATE addresses SET is_default=0 WHERE user_id=?').run(req.session.user.id);
  }
  await db.prepare('INSERT INTO addresses (user_id, label, street, city, state, zip, country, is_default) VALUES (?,?,?,?,?,?,?,?)')
    .run(req.session.user.id, label || 'Home', street, city, state, zip, country || 'US', makeDefault);
  res.redirect('/account?success=Address added');
});

router.post('/account/addresses/:id', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const { label, street, city, state, zip, country } = req.body;
  const addr = await db.prepare('SELECT * FROM addresses WHERE id=? AND user_id=?').get(req.params.id, req.session.user.id);
  if (!addr) return res.redirect('/account?error=Address not found');
  await db.prepare('UPDATE addresses SET label=?, street=?, city=?, state=?, zip=?, country=? WHERE id=?')
    .run(label || addr.label, street, city, state, zip, country || 'US', req.params.id);
  res.redirect('/account?success=Address updated');
});

router.post('/account/addresses/:id/delete', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const addr = await db.prepare('SELECT * FROM addresses WHERE id=? AND user_id=?').get(req.params.id, req.session.user.id);
  if (!addr) return res.redirect('/account?error=Address not found');
  await db.prepare('DELETE FROM addresses WHERE id=?').run(req.params.id);
  if (addr.is_default) {
    const next = await db.prepare('SELECT id FROM addresses WHERE user_id=? ORDER BY created_at DESC LIMIT 1').get(req.session.user.id);
    if (next) await db.prepare('UPDATE addresses SET is_default=1 WHERE id=?').run(next.id);
  }
  res.redirect('/account?success=Address deleted');
});

router.post('/account/addresses/:id/default', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const addr = await db.prepare('SELECT * FROM addresses WHERE id=? AND user_id=?').get(req.params.id, req.session.user.id);
  if (!addr) return res.redirect('/account?error=Address not found');
  await db.prepare('UPDATE addresses SET is_default=0 WHERE user_id=?').run(req.session.user.id);
  await db.prepare('UPDATE addresses SET is_default=1 WHERE id=?').run(req.params.id);
  res.redirect('/account?success=Default address updated');
});

router.get('/account/orders/:id', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const order = await db.prepare('SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?')
    .get(req.params.id, req.session.user.id);
  if (!order) return res.status(404).render('404', { title: 'Not Found' });
  const items = await db.prepare('SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?').all(order.id);
  const trackingEvents = await db.prepare('SELECT * FROM tracking_events WHERE order_id = ? ORDER BY event_date ASC').all(req.params.id);
  const lots = await db.prepare(`
    SELECT li.*, p.name as product_name FROM lot_items li
    JOIN order_items oi ON li.order_item_id = oi.id
    JOIN products p ON li.product_id = p.id
    WHERE oi.order_id = ?
  `).all(req.params.id);
  res.render('order-detail', { title: 'Order #' + order.order_number, order, items, trackingEvents, lots });
});

module.exports = router;
