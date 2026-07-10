<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Coupons</h1>
    <a href="/admin/coupons/add" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Coupon</a>
  </div>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Code</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Discount</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Min Order</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Uses</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Expires</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Status</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php if (count($coupons) === 0): ?>
          <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No coupons yet. <a href="/admin/coupons/add" class="text-blue-600">Create one</a></td></tr>
        <?php else: ?>
          <?php foreach ($coupons as $c): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-mono font-bold text-sm"><?= h($c['code']) ?></td>
              <td class="px-6 py-4 text-sm"><?= $c['discount_type'] === 'percentage' ? h($c['discount_value']) . '%' : '$' . h(number_format($c['discount_value'], 2)) ?></td>
              <td class="px-6 py-4 text-center text-sm"><?= $c['min_order'] > 0 ? '$' . number_format($c['min_order'], 2) : 'None' ?></td>
              <td class="px-6 py-4 text-center text-sm"><?= h($c['used_count']) ?><?= $c['max_uses'] > 0 ? ' / ' . h($c['max_uses']) : '' ?></td>
              <td class="px-6 py-4 text-center text-sm"><?= $c['expires_at'] ? h(date('M j, Y', strtotime($c['expires_at']))) : 'Never' ?></td>
              <td class="px-6 py-4 text-center">
                <span class="text-xs px-2 py-1 rounded-full <?= $c['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>"><?= $c['is_active'] ? 'Active' : 'Inactive' ?></span>
              </td>
              <td class="px-6 py-4 text-center">
                <a href="/admin/coupons/edit/<?= h($c['id']) ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                <form action="/admin/coupons/delete/<?= h($c['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this coupon?')">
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
