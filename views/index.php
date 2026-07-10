<?php if ($banners && count($banners) > 0): ?>
  <div id="hero-carousel" class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.15\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="max-w-7xl mx-auto px-4 relative">
      <?php foreach ($banners as $idx => $b): ?>
      <div class="carousel-slide flex flex-col lg:flex-row items-center py-16 lg:py-24 transition-opacity duration-500 <?= h($idx === 0 ? '' : 'hidden') ?>" data-slide="<?= h($idx) ?>">
        <div class="flex-1 text-center lg:text-left">
          <span class="inline-block px-4 py-1.5 rounded-full text-sm font-medium bg-blue-500/20 text-blue-300 mb-6 border border-blue-500/30">Trusted Healthcare Provider</span>
          <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6"><?= h($b['title']) ?></h1>
          <p class="text-lg md:text-xl text-blue-200/80 max-w-xl mx-auto lg:mx-0 mb-8"><?= h($b['subtitle']) ?></p>
          <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
            <a href="<?= h($b['link'] ?: '/products') ?>" class="group inline-flex items-center px-8 py-3.5 bg-white text-blue-900 rounded-xl font-semibold hover:bg-blue-50 transition-all shadow-xl shadow-blue-500/20 hover:shadow-blue-500/40 hover:-translate-y-0.5">
              Shop Now
              <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="/products?category=diagnostic" class="inline-flex items-center px-8 py-3.5 border-2 border-white/30 text-white rounded-xl font-semibold hover:bg-white/10 transition-all">
              <i class="fas fa-play-circle mr-2"></i>
              View Equipment
            </a>
          </div>
        </div>
        <div class="flex-1 hidden lg:flex justify-center items-center mt-8 lg:mt-0">
          <div class="relative">
            <div class="w-80 h-80 rounded-full bg-gradient-to-br from-blue-400/20 to-cyan-400/20 blur-3xl absolute -top-10 -right-10"></div>
            <div class="grid grid-cols-3 gap-4 relative">
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-stethoscope text-3xl text-blue-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Diagnostic</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1 mt-6">
                <i class="fas fa-head-side-mask text-3xl text-green-400 mb-3"></i><p class="text-white/80 text-sm font-medium">PPE & Safety</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-wheelchair text-3xl text-purple-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Mobility</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-syringe text-3xl text-red-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Surgical</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1 mt-6">
                <i class="fas fa-kit-medical text-3xl text-orange-400 mb-3"></i><p class="text-white/80 text-sm font-medium">First Aid</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-pills text-3xl text-teal-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Patient Care</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (count($banners) > 1): ?>
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-2 z-10">
      <?php foreach ($banners as $idx => $b): ?>
      <button onclick="goToSlide(parseInt(this.dataset.dot))" class="w-2.5 h-2.5 rounded-full transition-all duration-300 <?= h($idx === 0 ? 'bg-white w-6' : 'bg-white/40 hover:bg-white/60') ?>" data-dot="<?= h($idx) ?>"></button>
      <?php endforeach; ?>
    </div>
    <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition text-3xl z-10 hidden md:block"><i class="fas fa-chevron-left"></i></button>
    <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition text-3xl z-10 hidden md:block"><i class="fas fa-chevron-right"></i></button>
    <?php endif; ?>
  </div>
  <script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('[data-dot]');
    let interval;

    function showSlide(idx) {
      slides.forEach((s, i) => {
        s.classList.toggle('hidden', i !== idx);
        s.classList.toggle('opacity-0', i !== idx);
        s.classList.toggle('opacity-100', i === idx);
      });
      dots.forEach((d, i) => {
        d.className = i === idx ? 'w-6 h-2.5 rounded-full bg-white transition-all duration-300' : 'w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/60 transition-all duration-300';
      });
      currentSlide = idx;
    }

    function goToSlide(idx) { showSlide(idx); resetInterval(); }

    function nextSlide() { showSlide((currentSlide + 1) % slides.length); resetInterval(); }

    function prevSlide() { showSlide((currentSlide - 1 + slides.length) % slides.length); resetInterval(); }

    function resetInterval() { clearInterval(interval); if (slides.length > 1) { interval = setInterval(function() { nextSlide(); }, 5000); } }

    if (slides.length > 1) { interval = setInterval(function() { nextSlide(); }, 5000); }
  </script>
<?php else: ?>
  <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.15\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex flex-col lg:flex-row items-center py-16 lg:py-24">
        <div class="flex-1 text-center lg:text-left">
          <span class="inline-block px-4 py-1.5 rounded-full text-sm font-medium bg-blue-500/20 text-blue-300 mb-6 border border-blue-500/30">Trusted Healthcare Provider</span>
          <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">Your Trusted Medical Supply Partner</h1>
          <p class="text-lg md:text-xl text-blue-200/80 max-w-xl mx-auto lg:mx-0 mb-8">Premium quality medical equipment, supplies, and PPE for healthcare professionals and home care.</p>
          <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
            <a href="/products" class="group inline-flex items-center px-8 py-3.5 bg-white text-blue-900 rounded-xl font-semibold hover:bg-blue-50 transition-all shadow-xl shadow-blue-500/20 hover:shadow-blue-500/40 hover:-translate-y-0.5">
              Shop Now
              <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="/products?category=diagnostic" class="inline-flex items-center px-8 py-3.5 border-2 border-white/30 text-white rounded-xl font-semibold hover:bg-white/10 transition-all">
              <i class="fas fa-play-circle mr-2"></i>
              View Equipment
            </a>
          </div>
        </div>
        <div class="flex-1 hidden lg:flex justify-center items-center mt-8 lg:mt-0">
          <div class="relative">
            <div class="w-80 h-80 rounded-full bg-gradient-to-br from-blue-400/20 to-cyan-400/20 blur-3xl absolute -top-10 -right-10"></div>
            <div class="grid grid-cols-3 gap-4 relative">
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-stethoscope text-3xl text-blue-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Diagnostic</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1 mt-6">
                <i class="fas fa-head-side-mask text-3xl text-green-400 mb-3"></i><p class="text-white/80 text-sm font-medium">PPE & Safety</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-wheelchair text-3xl text-purple-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Mobility</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-syringe text-3xl text-red-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Surgical</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1 mt-6">
                <i class="fas fa-kit-medical text-3xl text-orange-400 mb-3"></i><p class="text-white/80 text-sm font-medium">First Aid</p>
              </div>
              <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 text-center hover:bg-white/10 transition-all hover:-translate-y-1">
                <i class="fas fa-pills text-3xl text-teal-400 mb-3"></i><p class="text-white/80 text-sm font-medium">Patient Care</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

  <div class="max-w-7xl mx-auto px-4 -mt-8 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl shadow-lg shadow-blue-500/5 p-6 flex items-center space-x-4 border border-gray-100 hover:shadow-xl hover:-translate-y-0.5 transition-all">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3.5 rounded-xl shadow-lg shadow-blue-500/20"><i class="fas fa-truck text-xl text-white"></i></div>
        <div><h3 class="font-semibold text-gray-800">Free Shipping</h3><p class="text-sm text-gray-400">On orders over $100</p></div>
      </div>
      <div class="bg-white rounded-2xl shadow-lg shadow-blue-500/5 p-6 flex items-center space-x-4 border border-gray-100 hover:shadow-xl hover:-translate-y-0.5 transition-all">
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-3.5 rounded-xl shadow-lg shadow-emerald-500/20"><i class="fas fa-shield-alt text-xl text-white"></i></div>
        <div><h3 class="font-semibold text-gray-800">FDA Approved</h3><p class="text-sm text-gray-400">All products certified</p></div>
      </div>
      <div class="bg-white rounded-2xl shadow-lg shadow-blue-500/5 p-6 flex items-center space-x-4 border border-gray-100 hover:shadow-xl hover:-translate-y-0.5 transition-all">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3.5 rounded-xl shadow-lg shadow-purple-500/20"><i class="fas fa-undo text-xl text-white"></i></div>
        <div><h3 class="font-semibold text-gray-800">30-Day Returns</h3><p class="text-sm text-gray-400">No questions asked</p></div>
      </div>
    </div>
  </div>

  <section class="max-w-7xl mx-auto px-4 py-20">
    <div class="text-center mb-12">
      <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Categories</span>
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Shop by Category</h2>
      <p class="text-gray-400 mt-3 max-w-xl mx-auto">Browse our extensive collection of medical supplies organized by category.</p>
    </div>
    <?php if ($categories && count($categories) > 0): ?>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <?php foreach ($categories as $c): ?>
          <a href="/products?category=<?= h($c['slug']) ?>" class="group relative bg-white rounded-2xl border border-gray-100 p-6 text-center hover:shadow-xl hover:border-blue-100 transition-all hover:-translate-y-1 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-blue-50/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
              <div class="w-14 h-14 mx-auto rounded-xl flex items-center justify-center text-2xl mb-4
                <?php if (strpos(strtolower($c['name']), 'diagnostic') !== false): ?>bg-blue-100 text-blue-600 group-hover:bg-blue-600 group-hover:text-white
                <?php elseif (strpos(strtolower($c['name']), 'ppe') !== false || strpos(strtolower($c['name']), 'safety') !== false): ?>bg-green-100 text-green-600 group-hover:bg-green-600 group-hover:text-white
                <?php elseif (strpos(strtolower($c['name']), 'mobility') !== false): ?>bg-purple-100 text-purple-600 group-hover:bg-purple-600 group-hover:text-white
                <?php elseif (strpos(strtolower($c['name']), 'surgical') !== false): ?>bg-red-100 text-red-600 group-hover:bg-red-600 group-hover:text-white
                <?php elseif (strpos(strtolower($c['name']), 'first') !== false): ?>bg-orange-100 text-orange-600 group-hover:bg-orange-600 group-hover:text-white
                <?php else: ?>bg-teal-100 text-teal-600 group-hover:bg-teal-600 group-hover:text-white<?php endif; ?> transition-all">
                <?php if (strpos(strtolower($c['name']), 'diagnostic') !== false): ?><i class="fas fa-stethoscope"></i>
                <?php elseif (strpos(strtolower($c['name']), 'ppe') !== false || strpos(strtolower($c['name']), 'safety') !== false): ?><i class="fas fa-head-side-mask"></i>
                <?php elseif (strpos(strtolower($c['name']), 'mobility') !== false): ?><i class="fas fa-wheelchair"></i>
                <?php elseif (strpos(strtolower($c['name']), 'surgical') !== false): ?><i class="fas fa-syringe"></i>
                <?php elseif (strpos(strtolower($c['name']), 'first') !== false): ?><i class="fas fa-kit-medical"></i>
                <?php else: ?><i class="fas fa-pills"></i><?php endif; ?>
              </div>
              <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors"><?= h($c['name']) ?></h3>
              <p class="text-sm text-gray-400 mt-1"><?= h($c['product_count']) ?> items</p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if ($featured && count($featured) > 0): ?>
    <section class="bg-gray-50/80 py-20">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10">
          <div>
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Featured</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Best Selling Products</h2>
          </div>
          <a href="/products" class="group inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 mt-4 md:mt-0">
            View All
            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <?php foreach ($featured as $p): ?>
            <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all">
              <a href="/products/<?= h($p['slug']) ?>">
                <div class="h-52 bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center relative overflow-hidden">
                  <?php if ($p['image']): ?>
                    <img src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                  <?php else: ?>
                    <div class="w-20 h-20 rounded-2xl bg-white shadow-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                      <i class="fas fa-box text-4xl text-gray-300"></i>
                    </div>
                  <?php endif; ?>
                  <?php if ($p['compare_price'] && $p['compare_price'] > $p['price']): ?>
                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                      -<?= h(round((1 - $p['price'] / $p['compare_price']) * 100)) ?>%
                    </span>
                  <?php endif; ?>
                  <button type="button" onclick="<?= $user ? 'toggleWishlist(' . $p['id'] . ')' : "window.location='/auth/login?redirect='+encodeURIComponent(window.location.pathname)" ?>" data-id="<?= h($p['id']) ?>" class="absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white shadow-lg hover:shadow-red-500/20 transition-all opacity-0 group-hover:opacity-100">
                    <i class="far fa-heart text-gray-400 hover:text-red-500 text-sm" id="wishlist-icon-<?= h($p['id']) ?>"></i>
                  </button>
                </div>
              </a>
              <div class="p-5">
                <a href="/products/<?= h($p['slug']) ?>">
                  <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors line-clamp-2"><?= h($p['name']) ?></h3>
                </a>
                <div class="flex items-baseline space-x-2 mt-2">
                  <span class="text-2xl font-bold text-blue-600">$<?= h(number_format($p['price'], 2)) ?></span>
                  <?php if ($p['compare_price'] && $p['compare_price'] > $p['price']): ?>
                    <span class="text-sm text-gray-400 line-through">$<?= h(number_format($p['compare_price'], 2)) ?></span>
                  <?php endif; ?>
                </div>
                <button onclick="addToCart(this.dataset.id, 1)" data-id="<?= h($p['id']) ?>" class="mt-4 w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-2.5 rounded-xl font-medium hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40 text-sm">
                  <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="max-w-7xl mx-auto px-4 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Why Choose Us</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-6">Trusted by Healthcare Professionals Nationwide</h2>
        <p class="text-gray-500 mb-8">We supply hospitals, clinics, and home care providers with the highest quality medical products. Our commitment to excellence ensures you receive only the best.</p>
        <div class="space-y-5">
          <div class="flex items-start space-x-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-500/20 flex-shrink-0"><i class="fas fa-check text-white"></i></div>
            <div><h3 class="font-semibold text-gray-800">Premium Quality Assurance</h3><p class="text-sm text-gray-400 mt-1">Every product undergoes rigorous quality testing to meet healthcare standards.</p></div>
          </div>
          <div class="flex items-start space-x-4">
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-2.5 rounded-xl shadow-lg shadow-emerald-500/20 flex-shrink-0"><i class="fas fa-check text-white"></i></div>
            <div><h3 class="font-semibold text-gray-800">Fast & Reliable Delivery</h3><p class="text-sm text-gray-400 mt-1">Free shipping on orders over $100 with tracking on every order.</p></div>
          </div>
          <div class="flex items-start space-x-4">
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-2.5 rounded-xl shadow-lg shadow-purple-500/20 flex-shrink-0"><i class="fas fa-check text-white"></i></div>
            <div><h3 class="font-semibold text-gray-800">Expert Customer Support</h3><p class="text-sm text-gray-400 mt-1">Dedicated team of medical supply specialists ready to assist you.</p></div>
          </div>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-5">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-center text-white shadow-xl">
          <div class="text-4xl font-bold">10K+</div>
          <p class="text-blue-200 text-sm mt-1">Products</p>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-8 text-center text-white shadow-xl mt-8">
          <div class="text-4xl font-bold">50K+</div>
          <p class="text-emerald-200 text-sm mt-1">Happy Customers</p>
        </div>
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 text-center text-white shadow-xl">
          <div class="text-4xl font-bold">500+</div>
          <p class="text-purple-200 text-sm mt-1">Hospital Partners</p>
        </div>
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-8 text-center text-white shadow-xl mt-8">
          <div class="text-4xl font-bold">99.9%</div>
          <p class="text-orange-200 text-sm mt-1">Satisfaction Rate</p>
        </div>
      </div>
    </div>
  </section>

  <?php if ($latest && count($latest) > 0): ?>
    <section class="bg-gray-50/80 py-20">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-10">
          <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">New</span>
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">New Arrivals</h2>
          <p class="text-gray-400 mt-3 max-w-xl mx-auto">Check out our latest medical supplies and equipment.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <?php foreach ($latest as $p): ?>
            <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all">
              <a href="/products/<?= h($p['slug']) ?>">
                <div class="h-48 bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center relative overflow-hidden">
                  <?php if ($p['image']): ?>
                    <img src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                  <?php else: ?>
                    <div class="w-16 h-16 rounded-2xl bg-white shadow flex items-center justify-center group-hover:scale-110 transition-transform">
                      <i class="fas fa-box text-3xl text-gray-300"></i>
                    </div>
                  <?php endif; ?>
                  <button type="button" onclick="<?= $user ? 'toggleWishlist(' . $p['id'] . ')' : "window.location='/auth/login?redirect='+encodeURIComponent(window.location.pathname)" ?>" data-id="<?= h($p['id']) ?>" class="absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white shadow-lg hover:shadow-red-500/20 transition-all opacity-0 group-hover:opacity-100">
                    <i class="far fa-heart text-gray-400 hover:text-red-500 text-sm" id="wishlist-icon-<?= h($p['id']) ?>"></i>
                  </button>
                </div>
              </a>
              <div class="p-5">
                <a href="/products/<?= h($p['slug']) ?>">
                  <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors"><?= h($p['name']) ?></h3>
                </a>
                <p class="text-xl font-bold text-blue-600 mt-2">$<?= h(number_format($p['price'], 2)) ?></p>
                <button onclick="addToCart(this.dataset.id, 1)" data-id="<?= h($p['id']) ?>" class="mt-4 w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-2.5 rounded-xl font-medium hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40 text-sm">
                  <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($landingReviews && count($landingReviews) > 0): ?>
    <section class="max-w-7xl mx-auto px-4 py-20">
      <div class="text-center mb-12">
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Testimonials</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">What Our Customers Say</h2>
        <p class="text-gray-400 mt-3 max-w-xl mx-auto">Hear from healthcare professionals and patients who trust us.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php foreach ($landingReviews as $r): ?>
          <div class="bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-lg transition-all">
            <div class="flex text-yellow-400 mb-3">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="fas fa-star <?= $i <= $r['rating'] ? '' : 'text-gray-200' ?>"></i>
              <?php endfor; ?>
            </div>
            <p class="text-gray-600 italic">"<?= h($r['comment'] ?: 'Great product!') ?>"</p>
            <div class="flex items-center mt-4 pt-4 border-t border-gray-100">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-sm font-bold">
                <?= h(strtoupper(substr($r['user_name'], 0, 1))) ?>
              </div>
              <div class="ml-3">
                <p class="font-semibold text-gray-800 text-sm"><?= h($r['user_name']) ?></p>
                <a href="/products/<?= h($r['product_slug']) ?>" class="text-xs text-blue-600 hover:underline">Reviewed: <?= h($r['product_name']) ?></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="max-w-7xl mx-auto px-4 py-20">
    <div class="bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 rounded-3xl p-12 md:p-16 relative overflow-hidden">
      <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\'%3E%3Cpath d=\'M20 0v40M0 20h40\'/%3E%3C/g%3E%3C/svg%3E');"></div>
      <div class="relative flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="text-center md:text-left">
          <h2 class="text-3xl md:text-4xl font-bold text-white mb-3">Stay Updated</h2>
          <p class="text-blue-200/80 max-w-md">Subscribe for exclusive deals, new product alerts, and healthcare tips.</p>
        </div>
        <form id="newsletter-form" class="flex w-full md:w-auto max-w-md">
          <div class="relative flex-1">
            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="email" id="newsletter-email" placeholder="Enter your email" required class="w-full pl-11 pr-4 py-3.5 rounded-l-xl focus:outline-none">
          </div>
          <button type="submit" class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-8 py-3.5 rounded-r-xl font-semibold hover:from-emerald-600 hover:to-emerald-700 transition-all">Subscribe</button>
        </form>
      </div>
      <div id="newsletter-msg" class="mt-4 text-white text-sm hidden text-center md:text-left"></div>
    </div>
  </section>

<script>
  document.getElementById('newsletter-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const email = document.getElementById('newsletter-email').value;
    const msg = document.getElementById('newsletter-msg');
    try {
      const res = await fetch('/api/newsletter', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email })
      });
      const data = await res.json();
      msg.classList.remove('hidden');
      if (data.success) {
        msg.innerHTML = '<i class="fas fa-check-circle mr-1"></i>' + data.message;
        msg.className = 'mt-4 text-emerald-300 text-sm';
        this.querySelector('input').value = '';
      } else {
        msg.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i>' + (data.error || 'Something went wrong');
        msg.className = 'mt-4 text-yellow-300 text-sm';
      }
    } catch (e) {
      msg.classList.remove('hidden');
      msg.innerHTML = 'Error subscribing. Please try again.';
      msg.className = 'mt-4 text-red-300 text-sm';
    }
  });
</script>
