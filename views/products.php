<div class="max-w-7xl mx-auto px-4 py-8">
  <div class="flex flex-col md:flex-row gap-8">
    <div class="md:w-64 flex-shrink-0">
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Categories</h3>
        <ul class="space-y-2">
          <li><a href="/products" class="<?= !$curCategory ? 'text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600' ?> transition flex justify-between"><span>All Products</span><span class="text-sm text-gray-400">(<?= h(array_sum(array_column($categories, 'product_count'))) ?>)</span></a></li>
          <?php foreach ($categories as $c): ?>
            <li><a href="/products?category=<?= h($c['slug']) ?>" class="<?= $curCategory && $curCategory['slug'] === $c['slug'] ? 'text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600' ?> transition flex justify-between"><span><?= h($c['name']) ?></span><span class="text-sm text-gray-400">(<?= h($c['product_count']) ?>)</span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="bg-white rounded-xl shadow-sm border p-6 mt-4">
        <h3 class="font-semibold text-gray-800 mb-4">Sort By</h3>
        <select onchange="window.location = this.value" class="w-full border rounded-lg p-2 text-sm">
          <option value="?<?= $category ? 'category=' . h($category) . '&' : '' ?>sort=newest" <?= $sort === 'newest' || !$sort ? 'selected' : '' ?>>Newest First</option>
          <option value="?<?= $category ? 'category=' . h($category) . '&' : '' ?>sort=price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="?<?= $category ? 'category=' . h($category) . '&' : '' ?>sort=price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
          <option value="?<?= $category ? 'category=' . h($category) . '&' : '' ?>sort=name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A-Z</option>
        </select>
      </div>
    </div>
    <div class="flex-1">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-800"><?= h($title) ?></h1>
          <p class="text-gray-500 text-sm mt-1"><?= h($total) ?> product(s) found</p>
        </div>
        <form method="GET" action="/products" class="flex">
          <?php if ($category): ?><input type="hidden" name="category" value="<?= h($category) ?>"><?php endif; ?>
          <input type="text" name="search" placeholder="Search products..." value="<?= h($search ?: '') ?>" class="border rounded-l-lg px-4 py-2 text-sm w-48 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 transition"><i class="fas fa-search"></i></button>
        </form>
      </div>

      <?php if (count($products) === 0): ?>
        <div class="text-center py-16">
          <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
          <h2 class="text-xl font-semibold text-gray-600">No products found</h2>
          <p class="text-gray-400 mt-2">Try adjusting your search or filter criteria.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($products as $p): ?>
            <div class="bg-white border rounded-xl overflow-hidden hover:shadow-lg transition group">
              <a href="/products/<?= h($p['slug']) ?>">
                <div class="h-48 bg-gray-50 flex items-center justify-center overflow-hidden">
                  <?php if ($p['image']): ?>
                    <img src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                  <?php else: ?>
                    <i class="fas fa-box text-5xl text-gray-300"></i>
                  <?php endif; ?>
                </div>
              </a>
              <div class="p-4">
                <a href="/products?category=<?= h($p['category_name'] ? strtolower(str_replace(' ', '-', $p['category_name'])) : '') ?>" class="text-xs text-blue-600 font-medium"><?= h($p['category_name'] ?: 'Uncategorized') ?></a>
                <a href="/products/<?= h($p['slug']) ?>">
                  <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition mt-1"><?= h($p['name']) ?></h3>
                </a>
                <div class="flex items-center justify-between mt-2">
                  <div>
                    <span class="text-lg font-bold text-blue-600">$<?= h(number_format($p['price'], 2)) ?></span>
                    <?php if ($p['compare_price'] && $p['compare_price'] > $p['price']): ?>
                      <span class="text-sm text-gray-400 line-through ml-2">$<?= h(number_format($p['compare_price'], 2)) ?></span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="flex items-center mt-2">
                  <?php if ($p['stock'] > 10): ?>
                    <span class="text-xs text-green-600"><i class="fas fa-check-circle mr-1"></i>In Stock</span>
                  <?php elseif ($p['stock'] > 0): ?>
                    <span class="text-xs text-orange-600"><i class="fas fa-exclamation-circle mr-1"></i>Low Stock (<?= h($p['stock']) ?>)</span>
                  <?php else: ?>
                    <span class="text-xs text-red-600"><i class="fas fa-times-circle mr-1"></i>Out of Stock</span>
                  <?php endif; ?>
                </div>
                <button onclick="addToCart(this.dataset.id, 1)" data-id="<?= h($p['id']) ?>" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm mt-3" <?= $p['stock'] === 0 ? 'disabled' : '' ?>><?= $p['stock'] === 0 ? 'Out of Stock' : 'Add to Cart' ?></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <div class="flex justify-center mt-8 space-x-2">
            <?php if ($page > 1): ?>
              <a href="?<?= $category ? 'category=' . h($category) . '&' : '' ?><?= $search ? 'search=' . h($search) . '&' : '' ?><?= $sort ? 'sort=' . h($sort) . '&' : '' ?>page=<?= h($page - 1) ?>" class="px-4 py-2 border rounded-lg hover:bg-gray-100">&laquo; Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <a href="?<?= $category ? 'category=' . h($category) . '&' : '' ?><?= $search ? 'search=' . h($search) . '&' : '' ?><?= $sort ? 'sort=' . h($sort) . '&' : '' ?>page=<?= h($i) ?>" class="px-4 py-2 border rounded-lg <?= $i === $page ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' ?>"><?= h($i) ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
              <a href="?<?= $category ? 'category=' . h($category) . '&' : '' ?><?= $search ? 'search=' . h($search) . '&' : '' ?><?= $sort ? 'sort=' . h($sort) . '&' : '' ?>page=<?= h($page + 1) ?>" class="px-4 py-2 border rounded-lg hover:bg-gray-100">Next &raquo;</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
