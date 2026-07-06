const express = require('express');
const router = express.Router();
const db = require('../database');
const bcrypt = require('bcryptjs');
const passport = require('passport');
const config = require('../config');

const otpStore = {};

router.get('/login', (req, res) => {
  if (req.session.user) return res.redirect('/');
  res.render('login', { title: 'Login', error: null, success: null, redirect: req.query.redirect || '', whatsapp_phone: null, is_new: false });
});

router.post('/login', async (req, res) => {
  const { email, password, redirect } = req.body;
  const user = await db.prepare('SELECT * FROM users WHERE email = ?').get(email);
  if (user && bcrypt.compareSync(password, user.password)) {
    req.session.user = { id: user.id, name: user.name, email: user.email, role: user.role };
    if (user.role === 'admin') return res.redirect('/admin');
    return res.redirect(redirect || '/');
  }
  res.render('login', { title: 'Login', error: 'Invalid email or password', success: null, redirect: redirect || '', whatsapp_phone: null, is_new: false });
});

router.get('/register', (req, res) => {
  if (req.session.user) return res.redirect('/');
  res.render('register', { title: 'Register', error: null });
});

router.post('/register', async (req, res) => {
  const { name, email, password, phone } = req.body;
  if (!name || !email || !password) {
    return res.render('register', { title: 'Register', error: 'All fields are required' });
  }
  const existing = await db.prepare('SELECT id FROM users WHERE email = ?').get(email);
  if (existing) {
    return res.render('register', { title: 'Register', error: 'Email already registered' });
  }
  const hashed = bcrypt.hashSync(password, 10);
  await db.prepare('INSERT INTO users (name, email, password, phone) VALUES (?,?,?,?)').run(name, email, hashed, phone || null);
  const user = await db.prepare('SELECT * FROM users WHERE email = ?').get(email);
  req.session.user = { id: user.id, name: user.name, email: user.email, role: user.role };
  res.redirect('/');
});

router.get('/logout', (req, res) => {
  req.session.destroy();
  res.redirect('/');
});

async function socialLogin(email, name, provider, session, res, redirect) {
  let user = await db.prepare('SELECT * FROM users WHERE email = ?').get(email);
  if (!user) {
    const pass = bcrypt.hashSync(Math.random().toString(36), 10);
    await db.prepare('INSERT INTO users (name, email, password) VALUES (?,?,?)').run(name || provider + ' User', email, pass);
    user = await db.prepare('SELECT * FROM users WHERE email = ?').get(email);
  }
  session.user = { id: user.id, name: user.name, email: user.email, role: user.role };
  res.redirect(redirect || '/');
}

const demoUsers = {
  google: { email: 'demo.google@medisupply.com', name: 'Demo Google User' },
  facebook: { email: 'demo.facebook@medisupply.com', name: 'Demo Facebook User' }
};

router.get('/google', async (req, res) => {
  const redirect = req.query.redirect || '';
  if (config.social.google.clientID) {
    passport.authenticate('google', { scope: ['profile', 'email'], state: redirect })(req, res);
  } else {
    await socialLogin(demoUsers.google.email, demoUsers.google.name, 'Google', req.session, res, redirect);
  }
});

router.get('/google/callback', (req, res) => {
  const redirect = req.query.state || '';
  if (!config.social.google.clientID) return res.redirect('/auth/login');
  passport.authenticate('google', { session: false }, async (err, profile) => {
    if (err || !profile) return res.redirect('/auth/login');
    await socialLogin(profile.emails?.[0]?.value || '', profile.displayName, 'Google', req.session, res, redirect);
  })(req, res);
});

router.get('/facebook', async (req, res) => {
  const redirect = req.query.redirect || '';
  if (config.social.facebook.clientID) {
    passport.authenticate('facebook', { scope: ['email'], state: redirect })(req, res);
  } else {
    await socialLogin(demoUsers.facebook.email, demoUsers.facebook.name, 'Facebook', req.session, res, redirect);
  }
});

router.get('/facebook/callback', (req, res) => {
  const redirect = req.query.state || '';
  if (!config.social.facebook.clientID) return res.redirect('/auth/login');
  passport.authenticate('facebook', { session: false }, async (err, profile) => {
    if (err || !profile) return res.redirect('/auth/login');
    await socialLogin(profile.emails?.[0]?.value || '', profile.displayName, 'Facebook', req.session, res, redirect);
  })(req, res);
});

router.post('/whatsapp/send-code', async (req, res) => {
  const { phone } = req.body;
  if (!phone || !/^\+?[\d\s\-()]{7,20}$/.test(phone)) {
    return res.render('login', { title: 'Login', error: 'Please enter a valid phone number', success: null, redirect: req.body.redirect || '', whatsapp_phone: null, is_new: false });
  }
  if (otpStore[phone]) delete otpStore[phone];
  const code = Math.floor(100000 + Math.random() * 900000);
  otpStore[phone] = { code, expires: Date.now() + 300000 };
  console.log(`[WhatsApp OTP] ${phone}: ${code}`);  // In production, send via WhatsApp API
  const existing = await db.prepare('SELECT * FROM users WHERE phone = ?').get(phone);
  res.render('login', {
    title: 'Login', error: null,
    success: `Verification code sent${existing ? '' : '. New account will be created after verification.'}`,
    redirect: req.body.redirect || '', whatsapp_phone: phone,
    is_new: existing ? false : true
  });
});

router.post('/whatsapp/verify', async (req, res) => {
  const { phone, code, redirect, name } = req.body;
  if (!phone || !code) {
    return res.render('login', { title: 'Login', error: 'Phone number and code are required', success: null, redirect: redirect || '', whatsapp_phone: null, is_new: false });
  }
  const stored = otpStore[phone];
  if (!stored || stored.code !== parseInt(code) || Date.now() > stored.expires) {
    return res.render('login', { title: 'Login', error: 'Invalid or expired code. Please try again.', success: null, redirect: redirect || '', whatsapp_phone: null, is_new: false });
  }
  delete otpStore[phone];

  let user = await db.prepare('SELECT * FROM users WHERE phone = ?').get(phone);
  if (!user) {
    const displayName = name || 'WhatsApp User';
    const tempEmail = `wa_${phone.replace(/\D/g, '')}@medisupply.com`;
    const tempPass = bcrypt.hashSync(Math.random().toString(36), 10);
    await db.prepare('INSERT INTO users (name, email, password, phone) VALUES (?,?,?,?)').run(displayName, tempEmail, tempPass, phone);
    user = await db.prepare('SELECT * FROM users WHERE phone = ?').get(phone);
  }
  req.session.user = { id: user.id, name: user.name, email: user.email, role: user.role };
  res.redirect(redirect || '/');
});

module.exports = router;
