const express = require('express');
const router = express.Router();
const db = require('../database');

router.get('/', async (req, res) => {
  const featured = await db.prepare('SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 8').all();
  const categories = await db.prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c').all();
  const latest = await db.prepare('SELECT * FROM products ORDER BY created_at DESC LIMIT 4').all();
  const banners = await db.prepare('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC').all();

  try {
    await db.prepare('INSERT INTO page_visits (page, ip) VALUES (?, ?)').run('/', req.ip);
  } catch (e) {}

  res.render('index', { title: 'Home', featured, categories, latest, banners });
});

router.get('/account', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const orders = await db.prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC').all(req.session.user.id);
  const tab = req.query.tab || 'profile';
  const successMsg = req.query.order ? 'Order #' + req.query.order + ' placed successfully!' : null;
  res.render('account', { title: 'My Account', orders, tab, successMsg });
});

module.exports = router;
