<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($title ?? 'Home') ?> - MediSupply Pro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/style.css">
  <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
</head>
<body class="bg-gray-50">
  <div id="toast-container" class="fixed top-4 right-4 z-[100] flex flex-col gap-2"></div>

  <nav class="bg-white shadow-lg border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <a href="/" class="flex items-center space-x-2">
          <i class="fas fa-heartbeat text-2xl text-blue-600"></i>
          <span class="text-xl font-bold text-gray-800">MediSupply Pro</span>
        </a>
        <div class="hidden md:flex items-center space-x-8">
          <a href="/" class="text-gray-600 hover:text-blue-600 transition">Home</a>
          <a href="/products" class="text-gray-600 hover:text-blue-600 transition">Products</a>
          <div class="relative">
            <div class="relative">
              <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
              <input type="text" id="live-search" class="w-48 lg:w-64 border-2 border-gray-200 rounded-lg py-2 pl-9 pr-3 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all" placeholder="Search products..." autocomplete="off">
            </div>
            <div id="search-results" class="absolute top-full left-0 right-0 mt-1 bg-white border rounded-xl shadow-lg hidden z-50 max-h-80 overflow-y-auto"></div>
          </div>
          <div class="relative group">
            <button class="text-gray-600 hover:text-blue-600 transition">Categories <i class="fas fa-chevron-down text-xs ml-1"></i></button>
            <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border">
              <a href="/products" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">All Products</a>
              <?php if (isset($categories) && $categories): ?>
                <?php foreach ($categories as $c): ?>
                  <a href="/products?category=<?= h($c['slug']) ?>" class="block px-4 py-2 text-gray-700 hover:bg-blue-50"><?= h($c['name']) ?></a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="flex items-center space-x-4">
          <?php if (isset($user) && $user): ?>
            <a href="/account?tab=wishlist" class="text-gray-600 hover:text-red-500 transition" title="Wishlist">
              <i class="far fa-heart text-lg"></i>
            </a>
          <?php endif; ?>
          <a href="/cart" class="relative text-gray-600 hover:text-blue-600 transition">
            <i class="fas fa-shopping-cart text-lg"></i>
            <span id="cart-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center <?= ($cartCount ?? 0) > 0 ? '' : 'hidden' ?>"><?= $cartCount ?? 0 ?></span>
          </a>
          <?php if (isset($user) && $user): ?>
            <div class="relative group">
              <button class="flex items-center space-x-1 text-gray-600 hover:text-blue-600 transition">
                <i class="fas fa-user-circle text-lg"></i>
                <span class="hidden md:inline"><?= h($user['name']) ?></span>
              </button>
              <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border">
                <a href="/account" class="block px-4 py-2 text-gray-700 hover:bg-blue-50"><i class="fas fa-user mr-2"></i>My Account</a>
                <a href="/account" class="block px-4 py-2 text-gray-700 hover:bg-blue-50"><i class="fas fa-box mr-2"></i>My Orders</a>
                <?php if ($user['role'] === 'admin'): ?>
                  <a href="/admin" class="block px-4 py-2 text-gray-700 hover:bg-blue-50"><i class="fas fa-shield-alt mr-2"></i>Admin Panel</a>
                <?php endif; ?>
                <hr class="my-1">
                <a href="/auth/logout" class="block px-4 py-2 text-gray-700 hover:bg-blue-50"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
              </div>
            </div>
          <?php else: ?>
            <a href="/auth/login" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">Sign In</a>
          <?php endif; ?>
          <button id="mobile-menu-btn" class="md:hidden text-gray-600">
            <i class="fas fa-bars text-xl"></i>
          </button>
        </div>
      </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t pb-4">
      <a href="/" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">Home</a>
      <a href="/products" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">Products</a>
      <?php if (isset($categories) && $categories): ?>
        <?php foreach ($categories as $c): ?>
          <a href="/products?category=<?= h($c['slug']) ?>" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 ml-4"><?= h($c['name']) ?></a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </nav>
  <main class="min-h-screen">

<script>
var socket = null;
try { socket = io(); } catch(e) {}

function toast(msg, type) {
  var c = document.getElementById('toast-container');
  var t = document.createElement('div');
  t.className = 'flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium shadow-lg animate-slide-in ' + (type === 'error' ? 'bg-red-500 text-white' : type === 'success' ? 'bg-green-500 text-white' : 'bg-blue-600 text-white');
  t.innerHTML = (type === 'error' ? '<i class="fas fa-exclamation-circle"></i>' : '<i class="fas fa-check-circle"></i>') + msg;
  c.appendChild(t);
  setTimeout(function() { t.style.opacity = '0'; t.style.transition = 'opacity 0.3s'; setTimeout(function() { t.remove(); }, 300); }, 3000);
}

function updateCartBadge(count) {
  var b = document.getElementById('cart-badge');
  if (b) { b.textContent = count; b.classList.toggle('hidden', count === 0); }
}

var isLoggedIn = <?= (isset($user) && $user) ? 'true' : 'false' ?>;

function addToCart(id, qty) {
  if (!isLoggedIn) {
    var curr = window.location.pathname + window.location.search;
    window.location = '/auth/login?redirect=' + encodeURIComponent(curr);
    return;
  }
  if (!qty) qty = 1;
  fetch('/cart/add', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' }, body: 'id=' + encodeURIComponent(id) + '&qty=' + qty })
    .then(function(r) { return r.json(); })
    .then(function(d) { if (d.success) { updateCartBadge(d.count); toast('Added to cart!', 'success'); } else { toast(d.error || 'Cannot add to cart', 'error'); } })
    .catch(function() { window.location = '/cart/add?' + new URLSearchParams({id:id, qty:qty}); });
}

var searchTimer;
document.addEventListener('DOMContentLoaded', function() {
  var input = document.getElementById('live-search');
  if (!input) return;
  input.addEventListener('input', function() {
    clearTimeout(searchTimer);
    var q = this.value.trim();
    if (q.length < 2) { document.getElementById('search-results').classList.add('hidden'); return; }
    searchTimer = setTimeout(function() {
      fetch('/api/search?q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(data) {
          var el = document.getElementById('search-results');
          if (!data.length) { el.classList.add('hidden'); return; }
          el.innerHTML = data.map(function(p) {
            return '<a href="/products/' + p.slug + '" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 border-b last:border-0 transition">' +
              '<div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-500"><i class="fas fa-box"></i></div>' +
              '<div class="flex-1 min-w-0"><div class="text-sm font-medium text-gray-800 truncate">' + p.name + '</div>' +
              '<div class="text-xs text-blue-600 font-semibold">$' + parseFloat(p.price).toFixed(2) + '</div></div></a>';
          }).join('');
          el.classList.remove('hidden');
        });
    }, 300);
  });
  input.addEventListener('blur', function() { setTimeout(function() { document.getElementById('search-results').classList.add('hidden'); }, 200); });
  input.addEventListener('focus', function() { if (this.value.trim().length >= 2) document.getElementById('search-results').classList.remove('hidden'); });
});

document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
  document.getElementById('mobile-menu').classList.toggle('hidden');
});
</script>
<style>
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
.animate-slide-in { animation: slideIn 0.3s ease-out; }
#search-results::-webkit-scrollbar { width: 6px; }
#search-results::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
</style>
