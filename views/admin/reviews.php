<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Reviews</h1>
    <div class="flex space-x-2">
      <a href="/admin/reviews" class="px-3 py-1.5 rounded-lg text-sm border hover:bg-gray-50">All</a>
      <a href="/admin/reviews?status=flagged" class="px-3 py-1.5 rounded-lg text-sm border hover:bg-gray-50">Flagged</a>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Product</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Customer</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Rating</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Comment</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Sentiment</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Date</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php if (count($reviews) === 0): ?>
          <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No reviews yet</td></tr>
        <?php else: ?>
          <?php foreach ($reviews as $r): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm"><?= h($r['product_name']) ?></td>
              <td class="px-6 py-4 text-sm text-gray-600"><?= h($r['user_name']) ?></td>
              <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center text-yellow-400 text-sm">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star <?= $i <= $r['rating'] ? '' : 'text-gray-300' ?>"></i>
                  <?php endfor; ?>
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate"><?= h($r['comment'] ? mb_substr($r['comment'], 0, 80) . (mb_strlen($r['comment']) > 80 ? '...' : '') : 'No comment') ?></td>
              <td class="px-6 py-4 text-center">
                <span class="text-xs px-2 py-1 rounded-full <?= $r['sentiment']['label'] === 'positive' ? 'bg-green-100 text-green-700' : ($r['sentiment']['label'] === 'negative' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600') ?>">
                  <?= h($r['sentiment']['label']) ?>
                </span>
              </td>
              <td class="px-6 py-4 text-center text-sm text-gray-500"><?= h(date('M j, Y', strtotime($r['created_at']))) ?></td>
              <td class="px-6 py-4 text-center space-x-2">
                <form action="/admin/reviews/flag/<?= h($r['id']) ?>" method="POST" class="inline">
                  <button type="submit" class="<?= $r['is_flagged'] ? 'text-red-500' : 'text-gray-300 hover:text-red-500' ?>" title="<?= $r['is_flagged'] ? 'Unflag' : 'Flag' ?>">
                    <i class="fas fa-flag"></i>
                  </button>
                </form>
                <form action="/admin/reviews/delete/<?= h($r['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this review?')">
                  <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
