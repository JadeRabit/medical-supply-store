const express = require('express');
const router = express.Router();
const db = require('../database');
const ai = require('../ai/engine');

router.get('/search', async (req, res) => {
  const q = req.query.q || '';
  if (q.length < 2) return res.json([]);
  const products = await db.prepare("SELECT id, name, slug, price FROM products WHERE name LIKE ? OR description LIKE ? LIMIT 8").all(`%${q}%`, `%${q}%`);
  res.json(products);
});

router.get('/recommendations/:productId', async (req, res) => {
  const userId = req.session.user?.id;
  const recommendations = await ai.getRecommendations(userId, req.params.productId, 4);
  res.json({ recommendations });
});

router.post('/reviews', async (req, res) => {
  if (!req.session.user) return res.status(401).json({ error: 'Please login to leave a review' });
  const { product_id, rating, comment } = req.body;
  if (!product_id || !rating) return res.status(400).json({ error: 'Product ID and rating required' });

  const existing = await db.prepare('SELECT id FROM reviews WHERE product_id = ? AND user_id = ?').get(product_id, req.session.user.id);
  if (existing) {
    await db.prepare('UPDATE reviews SET rating = ?, comment = ? WHERE id = ?').run(parseInt(rating), comment || '', existing.id);
  } else {
    await db.prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?,?,?,?)')
      .run(product_id, req.session.user.id, parseInt(rating), comment || '');
  }
  res.json({ success: true });
});

router.get('/wishlist', async (req, res) => {
  if (!req.session.user) return res.status(401).json({ error: 'Not authenticated' });
  const items = await db.prepare('SELECT p.*, w.id as wishlist_id FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?').all(req.session.user.id);
  res.json({ items });
});

router.post('/wishlist/add', async (req, res) => {
  if (!req.session.user) return res.status(401).json({ error: 'Not authenticated' });
  const { product_id } = req.body;
  try {
    await db.prepare('INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?,?)').run(req.session.user.id, product_id);
    res.json({ success: true });
  } catch (e) {
    res.status(400).json({ error: e.message });
  }
});

router.post('/wishlist/remove', async (req, res) => {
  if (!req.session.user) return res.status(401).json({ error: 'Not authenticated' });
  await db.prepare('DELETE FROM wishlist WHERE user_id = ? AND product_id = ?').run(req.session.user.id, req.body.product_id);
  res.json({ success: true });
});

router.post('/newsletter', async (req, res) => {
  const { email } = req.body;
  if (!email) return res.status(400).json({ error: 'Email required' });
  try {
    await db.prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)').run(email);
    res.json({ success: true, message: 'Thank you for subscribing!' });
  } catch (e) {
    res.status(400).json({ error: e.message });
  }
});

router.post('/coupon/validate', async (req, res) => {
  const { code, subtotal } = req.body;
  if (!code) return res.json({ valid: false, error: 'No coupon code provided' });

  const coupon = await db.prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1').get(code.toUpperCase());
  if (!coupon) return res.json({ valid: false, error: 'Invalid coupon code' });

  if (coupon.max_uses > 0 && coupon.used_count >= coupon.max_uses) {
    return res.json({ valid: false, error: 'Coupon has reached maximum usage limit' });
  }

  if (coupon.expires_at && new Date(coupon.expires_at) < new Date()) {
    return res.json({ valid: false, error: 'Coupon has expired' });
  }

  if (subtotal < coupon.min_order) {
    return res.json({ valid: false, error: `Minimum order amount of $${coupon.min_order.toFixed(2)} required` });
  }

  let discount = 0;
  if (coupon.discount_type === 'percentage') {
    discount = (subtotal * coupon.discount_value) / 100;
  } else {
    discount = coupon.discount_value;
  }

  res.json({ valid: true, discount, code: coupon.code, discount_type: coupon.discount_type, discount_value: coupon.discount_value });
});

router.get('/reorder/:orderId', async (req, res) => {
  if (!req.session.user) return res.status(401).json({ error: 'Not authenticated' });
  const items = await db.prepare('SELECT oi.product_id, oi.quantity FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.id = ? AND o.user_id = ?')
    .all(req.params.orderId, req.session.user.id);
  if (items.length === 0) return res.json({ success: false, error: 'Order not found' });

  if (!req.session.cart) req.session.cart = [];
  const skipped = [];
  for (const item of items) {
    const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(item.product_id);
    if (!product || product.stock === 0) {
      skipped.push(product ? product.name : 'Unknown product');
      continue;
    }
    const existing = req.session.cart.find(c => c.id === item.product_id);
    const newQty = existing ? existing.qty + item.quantity : item.quantity;
    const qty = Math.min(newQty, product.stock);
    if (existing) {
      existing.qty = qty;
    } else {
      req.session.cart.push({ id: item.product_id, qty });
    }
  }
  const count = req.session.cart.reduce((a, b) => a + b.qty, 0);
  res.json({ success: true, count, skipped });
});

router.get('/tracking/:orderId', async (req, res) => {
  if (!req.session.user) return res.status(401).json({ error: 'Not authenticated' });
  const order = await db.prepare('SELECT id, user_id FROM orders WHERE id = ?').get(req.params.orderId);
  if (!order || order.user_id !== req.session.user.id) return res.status(404).json({ error: 'Order not found' });
  const events = await db.prepare('SELECT * FROM tracking_events WHERE order_id = ? ORDER BY event_date ASC').all(req.params.orderId);
  res.json({ events });
});

module.exports = router;
