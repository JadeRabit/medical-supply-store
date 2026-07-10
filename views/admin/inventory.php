<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Inventory Management</h1>
    <a href="/admin/inventory/lots" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-barcode mr-1"></i>Lot Tracking</a>
  </div>

  <?php if (count($lowStock) > 0): ?>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
      <h3 class="font-semibold text-red-700 mb-2"><i class="fas fa-exclamation-triangle mr-1"></i>Low Stock Alerts</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <?php foreach ($lowStock as $p): ?>
          <div class="bg-white rounded-lg p-3 border border-red-100 flex items-center justify-between">
            <div><p class="text-sm font-medium text-gray-800"><?= h($p['name']) ?></p><p class="text-xs text-gray-500"><?= $p['bin_location'] ? 'Bin: ' . h($p['bin_location']) : 'No bin' ?></p></div>
            <span class="text-sm font-bold <?= $p['stock'] == 0 ? 'text-red-600' : 'text-orange-600' ?>"><?= h($p['stock']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
    <h2 class="font-semibold text-gray-800 mb-4">Products</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="pb-3">Product</th><th class="pb-3">Category</th><th class="pb-3 text-right">Stock</th><th class="pb-3">Reorder Point</th><th class="pb-3">Bin Location</th><th class="pb-3 text-right">Actions</th></tr></thead>
        <tbody class="divide-y">
          <?php foreach ($products as $p): ?>
            <tr class="hover:bg-gray-50 <?= $p['reorder_point'] > 0 && $p['stock'] <= $p['reorder_point'] ? 'bg-red-50' : '' ?>">
              <td class="py-3 font-medium"><?= h($p['name']) ?></td>
              <td class="py-3 text-gray-500"><?= h($p['category_name'] ?? 'Uncategorized') ?></td>
              <td class="py-3 text-right font-bold <?= $p['stock'] == 0 ? 'text-red-600' : '' ?>"><?= h($p['stock']) ?></td>
              <td class="py-3"><?= h($p['reorder_point'] ?? '-') ?></td>
              <td class="py-3"><?= h($p['bin_location'] ?? '-') ?></td>
              <td class="py-3 text-right">
                <button onclick="showAdjust(<?= h($p['id']) ?>, '<?= h(str_replace("'", "\\'", $p['name'])) ?>', <?= h($p['stock']) ?>)" class="text-blue-600 hover:text-blue-700 text-xs font-medium ml-2">Adjust</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="bg-white rounded-xl shadow-sm border p-6">
    <h2 class="font-semibold text-gray-800 mb-4">Recent Stock Movements</h2>
    <?php if (count($logs) === 0): ?><p class="text-gray-400 text-sm">No movements recorded yet.</p><?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead><tr class="text-left text-gray-500 border-b"><th class="pb-3">Date</th><th class="pb-3">Product</th><th class="pb-3">Type</th><th class="pb-3 text-right">Qty</th><th class="pb-3 text-right">Before</th><th class="pb-3 text-right">After</th><th class="pb-3">User</th><th class="pb-3">Notes</th></tr></thead>
          <tbody class="divide-y">
            <?php foreach ($logs as $log): ?>
              <tr class="hover:bg-gray-50">
                <td class="py-2 text-gray-500"><?= h(date('M j, Y', strtotime($log['created_at']))) ?></td>
                <td class="py-2"><?= h($log['product_id']) ?></td>
                <td class="py-2"><span class="px-2 py-0.5 rounded-full text-xs <?= $log['type'] === 'inbound' ? 'bg-green-100 text-green-700' : ($log['type'] === 'outbound' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>"><?= h($log['type']) ?></span></td>
                <td class="py-2 text-right <?= $log['quantity'] > 0 ? 'text-green-600' : 'text-red-600' ?>"><?= $log['quantity'] > 0 ? '+' : '' ?><?= h($log['quantity']) ?></td>
                <td class="py-2 text-right"><?= h($log['stock_before']) ?></td>
                <td class="py-2 text-right font-medium"><?= h($log['stock_after']) ?></td>
                <td class="py-2 text-gray-500"><?= h($log['user_name'] ?? 'System') ?></td>
                <td class="py-2 text-gray-400 text-xs max-w-[200px] truncate"><?= h($log['notes'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Adjust Modal -->
<div id="adjust-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-xl">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-semibold text-gray-900" id="adjust-title">Adjust Stock</h3>
      <button onclick="hideAdjust()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" id="adjust-form" class="space-y-4">
      <p class="text-sm text-gray-500">Current stock: <strong id="current-stock">0</strong></p>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity Change</label>
        <input type="number" name="quantity" required placeholder="Use positive for inbound, negative for outbound" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
        <input type="text" name="reason" placeholder="Restock, damaged, return, etc." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 transition font-medium">Save Adjustment</button>
    </form>
  </div>
</div>

<script>
  function showAdjust(id, name, stock) {
    document.getElementById('adjust-modal').classList.remove('hidden');
    document.getElementById('adjust-title').textContent = 'Adjust: ' + name;
    document.getElementById('current-stock').textContent = stock;
    document.getElementById('adjust-form').action = '/admin/inventory/adjust/' + id;
  }
  function hideAdjust() { document.getElementById('adjust-modal').classList.add('hidden'); }
  document.getElementById('adjust-modal')?.addEventListener('click', function(e) { if (e.target === this) hideAdjust(); });
</script>
