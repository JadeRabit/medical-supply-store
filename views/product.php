<div class="max-w-7xl mx-auto px-4 py-8">
  <nav class="text-sm text-gray-500 mb-6">
    <a href="/" class="hover:text-blue-600">Home</a> / 
    <a href="/products" class="hover:text-blue-600">Products</a> / 
    <?php if ($product['category_name']): ?><a href="/products?category=<?= h($product['category_slug']) ?>" class="hover:text-blue-600"><?= h($product['category_name']) ?></a> / <?php endif; ?>
    <span class="text-gray-800"><?= h($product['name']) ?></span>
  </nav>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
    <div class="bg-white rounded-xl border p-8 flex items-center justify-center h-96">
      <?php if ($product['image']): ?>
        <img src="<?= h($product['image']) ?>" alt="<?= h($product['name']) ?>" class="max-w-full max-h-full object-contain">
      <?php else: ?>
        <i class="fas fa-box text-8xl text-gray-300"></i>
      <?php endif; ?>
    </div>
    <div>
      <h1 class="text-3xl font-bold text-gray-800"><?= h($product['name']) ?></h1>
      <?php if ($product['category_name']): ?>
        <a href="/products?category=<?= h($product['category_slug']) ?>" class="text-sm text-blue-600 font-medium mt-2 inline-block"><?= h($product['category_name']) ?></a>
      <?php endif; ?>

      <div class="flex items-center mt-4">
        <div class="flex text-yellow-400">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="fas fa-star <?= $i <= round($avgRating['avg']) ? '' : 'text-gray-300' ?>"></i>
          <?php endfor; ?>
        </div>
        <span class="text-sm text-gray-500 ml-2">(<?= h($avgRating['count']) ?> reviews)</span>
      </div>

      <div class="mt-6">
        <span class="text-3xl font-bold text-blue-600">$<?= h(number_format($product['price'], 2)) ?></span>
        <?php if ($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
          <span class="text-lg text-gray-400 line-through ml-3">$<?= h(number_format($product['compare_price'], 2)) ?></span>
          <span class="bg-red-100 text-red-600 text-sm font-semibold px-2 py-1 rounded ml-3">Save $<?= h(number_format($product['compare_price'] - $product['price'], 2)) ?></span>
        <?php endif; ?>
      </div>

      <div class="mt-6">
        <div class="flex items-center justify-between mb-1">
          <div>
            <?php if ($product['stock'] > 10): ?>
              <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i> In Stock</span>
            <?php elseif ($product['stock'] > 0): ?>
              <span class="text-orange-600"><i class="fas fa-exclamation-circle mr-1"></i> Only <?= h($product['stock']) ?> left in stock</span>
            <?php else: ?>
              <span class="text-red-600"><i class="fas fa-times-circle mr-1"></i> Out of Stock</span>
            <?php endif; ?>
            <?php if ($product['prescription_required']): ?>
              <span class="ml-4 text-orange-600"><i class="fas fa-prescription"></i> Prescription Required</span>
            <?php endif; ?>
          </div>
          <span class="text-xs text-gray-500"><?= h($product['stock']) ?> units</span>
        </div>
        <?php $pct = min($product['stock'] / 100 * 100, 100); ?>
        <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
          <div class="h-full rounded-full transition-all duration-500 <?= $product['stock'] > 20 ? 'bg-green-500' : ($product['stock'] > 5 ? 'bg-orange-500' : 'bg-red-500') ?>" style="width:<?= h($pct) ?>%"></div>
        </div>
      </div>

      <p class="text-gray-600 mt-6 leading-relaxed"><?= h($product['description'] ?: 'No description available.') ?></p>

      <div class="mt-8 flex items-center space-x-4">
        <input type="hidden" id="product-id" value="<?= h($product['id']) ?>">
        <div class="flex items-center border rounded-lg">
          <button type="button" onclick="var i=this.parentNode.querySelector('input');if(parseInt(i.value)>1){i.value=parseInt(i.value)-1}" class="px-3 py-2 hover:bg-gray-100">-</button>
          <input type="number" id="product-qty" value="1" min="1" max="<?= h($product['stock']) ?>" class="w-16 text-center border-x py-2 focus:outline-none">
          <button type="button" onclick="var i=this.parentNode.querySelector('input');if(parseInt(i.value)<parseInt(i.max)){i.value=parseInt(i.value)+1}" class="px-3 py-2 hover:bg-gray-100">+</button>
        </div>
        <button type="button" onclick="addToCart(document.getElementById('product-id').value, document.getElementById('product-qty').value)" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition" <?= $product['stock'] === 0 ? 'disabled' : '' ?>><i class="fas fa-shopping-cart mr-2"></i>Add to Cart</button>
            <?php if ($user): ?>
              <button type="button" onclick="toggleWishlist(this.dataset.id)" data-id="<?= h($product['id']) ?>" class="p-3 border rounded-lg hover:bg-red-50 transition" id="wishlist-btn">
                <i class="far fa-heart text-gray-400 hover:text-red-500 text-lg" id="wishlist-icon-<?= h($product['id']) ?>"></i>
              </button>
            <?php endif; ?>
          </div>
      </div>

      <div class="mt-8 p-4 bg-gray-50 rounded-lg">
        <div class="flex items-center space-x-4 text-sm text-gray-600">
          <span><i class="fas fa-truck mr-1"></i> Free shipping over $100</span>
          <span><i class="fas fa-undo mr-1"></i> 30-day returns</span>
          <span><i class="fas fa-shield-alt mr-1"></i> FDA approved</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-16">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Write a Review</h2>
    <?php if ($user): ?>
      <form id="review-form" class="bg-white border rounded-xl p-6 max-w-2xl">
        <input type="hidden" name="product_id" value="<?= h($product['id']) ?>">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Your Rating</label>
          <div class="flex space-x-1 text-2xl" id="star-rating">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="far fa-star text-gray-300 cursor-pointer hover:text-yellow-400 transition star" data-value="<?= h($i) ?>"></i>
            <?php endfor; ?>
          </div>
          <input type="hidden" name="rating" id="rating-value" value="5">
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
          <textarea name="comment" rows="3" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Share your experience with this product..."></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-paper-plane mr-1"></i>Submit Review</button>
        <div id="review-success" class="hidden mt-3 text-green-600 text-sm"><i class="fas fa-check-circle mr-1"></i>Review submitted! Thank you.</div>
      </form>
    <?php else: ?>
      <div class="bg-gray-50 border rounded-xl p-6 text-center max-w-2xl">
        <p class="text-gray-500"><a href="/auth/login?redirect=/products/<?= h($product['slug']) ?>" class="text-blue-600 font-medium">Sign in</a> to leave a review.</p>
      </div>
    <?php endif; ?>
  </div>

  <div id="reviews-section" class="mt-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Customer Reviews (<?= h(count($reviews)) ?>)</h2>
    <?php if ($reviews && count($reviews) > 0): ?>
      <div class="space-y-4">
        <?php foreach ($reviews as $r): ?>
          <div class="bg-white border rounded-xl p-4">
            <div class="flex items-center justify-between">
              <div>
                <span class="font-semibold text-gray-800"><?= h($r['user_name']) ?></span>
                <div class="flex text-yellow-400 text-sm mt-1">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star <?= $i <= $r['rating'] ? '' : 'text-gray-300' ?>"></i>
                  <?php endfor; ?>
                </div>
              </div>
              <span class="text-sm text-gray-400"><?= h(date('M j, Y', strtotime($r['created_at']))) ?></span>
            </div>
            <?php if ($r['comment']): ?>
              <p class="text-gray-600 mt-2"><?= h($r['comment']) ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-500 text-center py-8">No reviews yet. Be the first to review this product!</p>
    <?php endif; ?>
  </div>

  <?php if ($related && count($related) > 0): ?>
    <div class="mt-16">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($related as $p): ?>
          <div class="bg-white border rounded-xl overflow-hidden hover:shadow-lg transition group">
            <a href="/products/<?= h($p['slug']) ?>">
              <div class="h-40 bg-gray-50 flex items-center justify-center"><i class="fas fa-box text-4xl text-gray-300"></i></div>
              <div class="p-4">
                <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition"><?= h($p['name']) ?></h3>
                <p class="text-lg font-bold text-blue-600 mt-2">$<?= h(number_format($p['price'], 2)) ?></p>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div id="ai-recommendations" class="mt-16">
    <h2 class="text-2xl font-bold text-gray-800 mb-6"><i class="fas fa-robot text-blue-500 mr-2"></i>AI Recommended For You</h2>
    <div id="ai-recs-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
      <div class="col-span-full text-center py-8"><i class="fas fa-spinner fa-spin text-3xl text-gray-300"></i></div>
    </div>
  </div>
</div>
<script>
  document.querySelectorAll('#star-rating .star').forEach(star => {
    star.addEventListener('click', function() {
      const val = parseInt(this.dataset.value);
      document.getElementById('rating-value').value = val;
      document.querySelectorAll('#star-rating .star').forEach((s, i) => {
        if (i < val) { s.className = 'fas fa-star text-yellow-400 cursor-pointer star'; }
        else { s.className = 'far fa-star text-gray-300 cursor-pointer hover:text-yellow-400 transition star'; }
      });
    });
  });

  document.getElementById('review-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    try {
      const res = await fetch('/api/reviews', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.fromEntries(formData))
      });
      const data = await res.json();
      if (data.success) {
        document.getElementById('review-success').classList.remove('hidden');
        this.querySelector('textarea').value = '';
        setTimeout(() => location.reload(), 1500);
      }
    } catch (e) { alert('Error submitting review'); }
  });

  async function toggleWishlist(productId) {
    const icon = document.getElementById('wishlist-icon-' + productId);
    const isWishlisted = icon.classList.contains('fas');
    try {
      if (isWishlisted) {
        await fetch('/api/wishlist/remove', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ product_id: productId }) });
        icon.className = 'far fa-heart text-gray-400 hover:text-red-500 text-lg';
      } else {
        await fetch('/api/wishlist/add', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ product_id: productId }) });
        icon.className = 'fas fa-heart text-red-500 text-lg';
      }
    } catch (e) { console.error('Wishlist error:', e); }
  }

  fetch('/api/recommendations/<?= h($product['id']) ?>')
    .then(r => r.json())
    .then(data => {
      const container = document.getElementById('ai-recs-container');
      if (data.recommendations && data.recommendations.length > 0) {
        container.innerHTML = data.recommendations.map(p => `
          <div class="bg-white border rounded-xl overflow-hidden hover:shadow-lg transition group">
            <a href="/products/${p.slug}">
              <div class="h-40 bg-gray-50 flex items-center justify-center"><i class="fas fa-box text-4xl text-gray-300"></i></div>
              <div class="p-4">
                <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition">${p.name}</h3>
                <p class="text-lg font-bold text-blue-600 mt-2">$${Number(p.price).toFixed(2)}</p>
              </div>
            </a>
          </div>
        `).join('');
      } else {
        container.innerHTML = '<div class="col-span-full text-center py-8 text-gray-400">No recommendations available.</div>';
      }
    });
</script>
