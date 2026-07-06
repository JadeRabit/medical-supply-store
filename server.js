const express = require('express');
const session = require('express-session');
const path = require('path');
const passport = require('passport');
const GoogleStrategy = require('passport-google-oauth20').Strategy;
const FacebookStrategy = require('passport-facebook').Strategy;
const { initDb } = require('./database');
const config = require('./config');

const app = express();
const PORT = config.port;

passport.serializeUser((user, done) => done(null, user));
passport.deserializeUser((user, done) => done(null, user));

if (config.social.google.clientID) {
  passport.use(new GoogleStrategy(config.social.google, async (accessToken, refreshToken, profile, done) => {
    done(null, { id: profile.id, name: profile.displayName, email: profile.emails?.[0]?.value || '', provider: 'google' });
  }));
}

if (config.social.facebook.clientID) {
  passport.use(new FacebookStrategy(config.social.facebook, async (accessToken, refreshToken, profile, done) => {
    done(null, { id: profile.id, name: profile.displayName, email: profile.emails?.[0]?.value || '', provider: 'facebook' });
  }));
}

app.use(passport.initialize());

app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname, 'public')));

app.use(session({
  secret: config.session.secret,
  resave: false,
  saveUninitialized: false,
  cookie: { maxAge: config.session.maxAge }
}));

app.use((req, res, next) => {
  res.locals.user = req.session.user || null;
  res.locals.cartCount = req.session.cart ? req.session.cart.reduce((a, b) => a + b.qty, 0) : 0;
  res.locals.hasGoogleOAuth = !!config.social.google.clientID;
  res.locals.hasFacebookOAuth = !!config.social.facebook.clientID;
  next();
});

app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

app.use('/', require('./routes/index'));
app.use('/products', require('./routes/products'));
app.use('/cart', require('./routes/cart'));
app.use('/auth', require('./routes/auth'));
app.use('/admin', require('./routes/admin'));
app.use('/api', require('./routes/api'));

app.use((req, res) => {
  res.status(404).render('404', { title: 'Page Not Found' });
});

const server = require('http').createServer(app);
const { Server } = require('socket.io');
const io = new Server(server);

io.on('connection', (socket) => {
  socket.on('join-admin', () => socket.join('admin'));
});

app.use((req, res, next) => {
  req.io = io;
  next();
});

initDb().then(() => {
  server.listen(PORT, () => {
    console.log(`Medical Supply Store running at http://localhost:${PORT}`);
  });
}).catch(e => {
  console.error('Failed to initialize database:', e);
  process.exit(1);
});
