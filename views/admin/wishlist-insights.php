<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Wishlist Insights</h1>
  <?php if (count($items) === 0): ?>
    <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
      <i class="fas fa-heart text-5xl text-gray-300 mb-4"></i>
      <p class="text-gray-500">No wishlist data yet.</p>
    </div>
  <?php else: ?>
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Product</th>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Price</th>
            <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Times Wishlisted</th>
            <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($items as $idx => $item): ?>
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4">
                <div class="flex items-center space-x-3">
                  <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                    <?php if ($item['image']): ?>
                      <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                      <i class="fas fa-box text-gray-400"></i>
                    <?php endif; ?>
                  </div>
                  <div>
                    <a href="/products/<?= h($item['slug']) ?>" class="font-medium text-gray-800 hover:text-blue-600"><?= h($item['name']) ?></a>
                    <div class="text-xs text-gray-400">#<?= $idx + 1 ?> in popularity</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 text-sm font-medium text-blue-600">$<?= h(number_format($item['price'], 2)) ?></td>
              <td class="px-6 py-4 text-center">
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold"><?= h($item['wishlist_count']) ?></span>
              </td>
              <td class="px-6 py-4 text-right">
                <a href="/products/<?= h($item['slug']) ?>" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-external-link-alt"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
