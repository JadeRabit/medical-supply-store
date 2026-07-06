const express = require('express');
const router = express.Router();
const db = require('../database');

router.get('/', async (req, res) => {
  const { category, search, sort, page = 1 } = req.query;
  const limit = 12;
  const offset = (parseInt(page) - 1) * limit;

  let where = 'WHERE 1=1';
  let params = [];

  if (category) {
    where += ' AND c.slug = ?';
    params.push(category);
  }
  if (search) {
    where += ' AND (p.name LIKE ? OR p.description LIKE ?)';
    params.push(`%${search}%`, `%${search}%`);
  }

  let orderBy = 'ORDER BY p.created_at DESC';
  if (sort === 'price_asc') orderBy = 'ORDER BY p.price ASC';
  if (sort === 'price_desc') orderBy = 'ORDER BY p.price DESC';
  if (sort === 'name') orderBy = 'ORDER BY p.name ASC';

  const totalRow = await db.prepare(`SELECT COUNT(*) as c FROM products p LEFT JOIN categories c ON p.category_id = c.id ${where}`).get(...params);
  const total = totalRow ? totalRow.c : 0;
  const products = await db.prepare(`SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ${where} ${orderBy} LIMIT ? OFFSET ?`).all(...params, limit, offset);
  const categories = await db.prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c').all();
  const curCategory = category ? await db.prepare('SELECT * FROM categories WHERE slug = ?').get(category) : null;

  res.render('products', {
    title: search ? `Search: ${search}` : (curCategory ? curCategory.name : 'All Products'),
    products, categories, curCategory, search, category: category || '',
    sort, page: parseInt(page), total, limit,
    totalPages: Math.ceil(total / limit)
  });
});

router.get('/:slug', async (req, res) => {
  const product = await db.prepare('SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?').get(req.params.slug);
  if (!product) return res.status(404).render('404', { title: 'Not Found' });

  const related = await db.prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT 4').all(product.category_id, product.id);
  const reviews = await db.prepare('SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC').all(product.id);
  const avgRating = await db.prepare('SELECT COALESCE(AVG(rating),0) as avg, COUNT(*) as count FROM reviews WHERE product_id = ?').get(product.id);

  res.render('product', { title: product.name, product, related, reviews, avgRating });
});

module.exports = router;
