const express = require('express');
const router = express.Router();
const db = require('../database');

router.get('/', async (req, res) => {
  const cart = req.session.cart || [];
  const items = [];
  const errors = [];
  for (const item of cart) {
    const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(item.id);
    if (!product) {
      req.session.cart = req.session.cart.filter(c => c.id !== item.id);
      continue;
    }
    if (product.stock === 0) {
      errors.push({ name: product.name, msg: 'This item is out of stock and has been removed.' });
      req.session.cart = req.session.cart.filter(c => c.id !== item.id);
      continue;
    }
    if (item.qty > product.stock) {
      item.qty = product.stock;
      errors.push({ name: product.name, msg: `Only ${product.stock} available. Quantity adjusted.` });
    }
    items.push({ ...product, qty: item.qty });
  }
  const subtotal = items.reduce((a, b) => a + b.price * b.qty, 0);
  const shipping = subtotal > 100 ? 0 : 9.99;
  res.render('cart', { title: 'Shopping Cart', items, subtotal, shipping, total: subtotal + shipping, stockErrors: errors, error: req.query.error || null });
});

router.post('/add', async (req, res) => {
  const { id, qty = 1 } = req.body;
  const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(parseInt(id));
  if (!product || product.stock === 0) {
    const curCount = (req.session.cart || []).reduce((a, b) => a + b.qty, 0);
    if (req.xhr || req.headers.accept?.includes('json')) {
      return res.json({ success: false, error: product ? 'Out of stock' : 'Product not found', count: curCount });
    }
    return res.redirect('/cart?error=' + encodeURIComponent(product ? 'This item is out of stock' : 'Product not found'));
  }
  if (!req.session.cart) req.session.cart = [];
  const existing = req.session.cart.find(item => item.id === parseInt(id));
  const newQty = existing ? existing.qty + parseInt(qty) : parseInt(qty);
  if (newQty > product.stock) {
    if (req.xhr || req.headers.accept?.includes('json')) {
      return res.json({ success: false, error: `Only ${product.stock} available`, count: req.session.cart ? req.session.cart.reduce((a, b) => a + b.qty, 0) : 0 });
    }
    return res.redirect('/cart?error=' + encodeURIComponent(`Only ${product.stock} of "${product.name}" available`));
  }
  if (existing) {
    existing.qty = newQty;
  } else {
    req.session.cart.push({ id: parseInt(id), qty: parseInt(qty) });
  }
  const count = req.session.cart.reduce((a, b) => a + b.qty, 0);
  if (req.xhr || req.headers.accept?.includes('json')) {
    return res.json({ success: true, count });
  }
  res.redirect('/cart');
});

router.post('/update', async (req, res) => {
  const { id, qty } = req.body;
  if (!req.session.cart) return res.redirect('/cart');
  const parsedQty = parseInt(qty);
  if (parsedQty <= 0) {
    req.session.cart = req.session.cart.filter(item => item.id !== parseInt(id));
    return res.redirect('/cart');
  }
  const product = await db.prepare('SELECT stock FROM products WHERE id = ?').get(parseInt(id));
  const item = req.session.cart.find(item => item.id === parseInt(id));
  if (item) {
    if (product && parsedQty > product.stock) {
      item.qty = product.stock;
    } else {
      item.qty = parsedQty;
    }
  }
  res.redirect('/cart');
});

router.post('/remove/:id', (req, res) => {
  if (req.session.cart) {
    req.session.cart = req.session.cart.filter(item => item.id !== parseInt(req.params.id));
  }
  res.redirect('/cart');
});

router.get('/checkout', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login?redirect=/cart/checkout');
  const cart = req.session.cart || [];
  const items = [];
  for (const item of cart) {
    const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(item.id);
    if (product) items.push({ ...product, qty: item.qty });
  }
  if (items.length === 0) return res.redirect('/cart');
  const subtotal = items.reduce((a, b) => a + b.price * b.qty, 0);
  const shipThresh = parseFloat((await db.prepare("SELECT `value` FROM settings WHERE `key` = 'shipping_threshold'").get())?.value) || 100;
  const shipCost = parseFloat((await db.prepare("SELECT `value` FROM settings WHERE `key` = 'shipping_cost'").get())?.value) || 9.99;
  const shipping = subtotal > shipThresh ? 0 : shipCost;
  const taxRate = parseFloat((await db.prepare("SELECT `value` FROM settings WHERE `key` = 'tax_rate'").get())?.value) || 0;
  const tax = subtotal * taxRate / 100;
  res.render('checkout', { title: 'Checkout', items, subtotal, shipping, tax, total: subtotal + shipping + tax, error: null });
});

function detectCardType(num) {
  const n = num.replace(/\s/g, '');
  if (/^4/.test(n)) return 'Visa';
  if (/^5[1-5]/.test(n)) return 'Mastercard';
  if (/^3[47]/.test(n)) return 'American Express';
  if (/^6(?:011|5)/.test(n)) return 'Discover';
  return 'Unknown';
}

function luhnCheck(num) {
  let sum = 0, alt = false;
  for (let i = num.length - 1; i >= 0; i--) {
    let d = parseInt(num[i], 10);
    if (alt) { d *= 2; if (d > 9) d -= 9; }
    sum += d; alt = !alt;
  }
  return sum % 10 === 0;
}

router.post('/checkout', async (req, res) => {
  if (!req.session.user) return res.redirect('/auth/login');
  const cart = req.session.cart || [];
  const items = [];
  for (const item of cart) {
    const product = await db.prepare('SELECT * FROM products WHERE id = ?').get(item.id);
    if (product) items.push({ ...product, qty: item.qty });
  }
  if (items.length === 0) return res.redirect('/cart');

  const subtotal = items.reduce((a, b) => a + b.price * b.qty, 0);
  const shipThresh = parseFloat((await db.prepare("SELECT `value` FROM settings WHERE `key` = 'shipping_threshold'").get())?.value) || 100;
  const shipCost = parseFloat((await db.prepare("SELECT `value` FROM settings WHERE `key` = 'shipping_cost'").get())?.value) || 9.99;
  const shipping = subtotal > shipThresh ? 0 : shipCost;

  let discount = 0;
  const couponCode = req.body.coupon_code;
  if (couponCode) {
    const coupon = await db.prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1').get(couponCode.toUpperCase());
    if (coupon && (!coupon.expires_at || new Date(coupon.expires_at) >= new Date()) && (coupon.max_uses === 0 || coupon.used_count < coupon.max_uses) && subtotal >= coupon.min_order) {
      discount = coupon.discount_type === 'percentage' ? (subtotal * coupon.discount_value / 100) : coupon.discount_value;
      await db.prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?').run(coupon.id);
    }
  }

  const taxRate = parseFloat((await db.prepare("SELECT `value` FROM settings WHERE `key` = 'tax_rate'").get())?.value) || 0;
  const tax = subtotal * taxRate / 100;
  const total = Math.max(0, subtotal + shipping + tax - discount);
  const { shipping_address, payment_method, notes } = req.body;

  if (!shipping_address) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, tax, total: subtotal + shipping + tax, error: 'Shipping address is required' });
  }

  for (const item of items) {
    const fresh = await db.prepare('SELECT stock FROM products WHERE id = ?').get(item.id);
    if (!fresh || fresh.stock < item.qty) {
      const maxAvail = fresh ? fresh.stock : 0;
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, tax, total: subtotal + shipping + tax, error: `"${item.name}" has insufficient stock. ${maxAvail > 0 ? 'Only ' + maxAvail + ' available.' : 'This item is out of stock.'} Please adjust your cart.` });
    }
  }

  let paymentStatus = 'pending';
  let finalNotes = notes || '';

  if (payment_method === 'card') {
    const cardNumber = (req.body.card_number || '').replace(/\s/g, '');
    const cardName = (req.body.card_name || '').trim();
    const cardExpiry = (req.body.card_expiry || '').trim();
    const cardCvv = (req.body.card_cvv || '').trim();

    if (!cardNumber || !cardName || !cardExpiry || !cardCvv) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, total: subtotal + shipping, error: 'All card fields are required' });
    }

    if (cardNumber.length !== 16 || !/^\d+$/.test(cardNumber)) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, total: subtotal + shipping, error: 'Invalid card number. Must be 16 digits.' });
    }

    if (!luhnCheck(cardNumber)) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, total: subtotal + shipping, error: 'Invalid card number. Please check and try again.' });
    }

    if (!/^\d{2}\/\d{2}$/.test(cardExpiry)) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, total: subtotal + shipping, error: 'Invalid expiry date. Use MM/YY format.' });
    }

    if (cardCvv.length < 3) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, total: subtotal + shipping, error: 'Invalid CVV.' });
    }

    const cardType = detectCardType(cardNumber);
    const lastFour = cardNumber.slice(-4);
    finalNotes = `Card payment: ${cardType} ending in ${lastFour} | ${cardName} | Exp: ${cardExpiry}${notes ? ' | ' + notes : ''}`;
    paymentStatus = 'paid';
  }

  if (payment_method === 'paypal') {
    const paypalEmail = (req.body.paypal_email || '').trim();
    if (!paypalEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(paypalEmail)) {
      return res.render('checkout', { title: 'Checkout', items, subtotal, shipping, total: subtotal + shipping, error: 'A valid PayPal email address is required' });
    }
    finalNotes = `PayPal payment: ${paypalEmail}${notes ? ' | ' + notes : ''}`;
    paymentStatus = 'paid';
  }

  const orderNumber = 'MED-' + Date.now() + '-' + Math.random().toString(36).substr(2, 5).toUpperCase();
  const orderStatus = (payment_method === 'card' || payment_method === 'paypal') ? 'processing' : 'pending';

  const result = await db.prepare('INSERT INTO orders (user_id, order_number, total, subtotal, shipping, tax, payment_method, payment_status, shipping_address, notes, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)').run(
    req.session.user.id, orderNumber, total, subtotal, shipping, tax, payment_method || 'cod', paymentStatus, shipping_address, finalNotes, orderStatus
  );
  const orderId = result.lastInsertRowid;

  for (const item of items) {
    const result = await db.prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) VALUES (?,?,?,?,?,?)').run(orderId, item.id, item.name, item.price, item.qty, item.price * item.qty);
    const orderItemId = result.lastInsertRowid;
    const oldStock = item.stock;
    const newStock = oldStock - item.qty;
    await db.prepare('UPDATE products SET stock = ? WHERE id = ? AND stock >= ?').run(newStock, item.id, item.qty);

    await db.prepare('INSERT INTO inventory_log (product_id, user_id, type, quantity, stock_before, stock_after, reference_type, reference_id) VALUES (?,?,?,?,?,?,?,?)')
      .run(item.id, req.session.user.id, 'outbound', -item.qty, oldStock, newStock, 'order', orderId);

    if (item.prescription_required) {
      const availableLots = await db.prepare('SELECT * FROM lot_items WHERE product_id = ? AND status = ? ORDER BY expiration_date ASC LIMIT ?').all(item.id, 'available', item.qty);
      let allocated = 0;
      for (const lot of availableLots) {
        const take = Math.min(lot.quantity, item.qty - allocated);
        await db.prepare('UPDATE lot_items SET status = ?, order_item_id = ? WHERE id = ?').run('allocated', orderItemId, lot.id);
        allocated += take;
        if (allocated >= item.qty) break;
      }
    }
  }

  try {
    req.io.to('admin').emit('new-order', { orderNumber, total: total.toFixed(2), customer: req.session.user.name, payment_method });
  } catch(e) {}

  req.session.cart = [];
  res.redirect('/account?order=' + orderNumber);
});

module.exports = router;
