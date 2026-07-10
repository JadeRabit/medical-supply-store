<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Lot / Serial Tracking</h1>
    <button onclick="showAddLot()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Lot</button>
  </div>

  <?php if ($successMsg): ?><div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4"><?= h($successMsg) ?></div><?php endif; ?>

  <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
    <form method="GET" action="/admin/inventory/lots" class="flex space-x-3">
      <input type="text" name="search" value="<?= h($search) ?>" placeholder="Search by lot #, serial #, or product name" class="flex-1 px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
      <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"><i class="fas fa-search mr-1"></i>Search</button>
      <?php if ($search): ?><a href="/admin/inventory/lots" class="px-4 py-2.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">Clear</a><?php endif; ?>
    </form>
  </div>

  <div class="bg-white rounded-xl shadow-sm border p-6">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="pb-3">Lot #</th><th class="pb-3">Serial #</th><th class="pb-3">Product</th><th class="pb-3 text-right">Qty</th><th class="pb-3">Expiration</th><th class="pb-3">Status</th><th class="pb-3">Order</th><th class="pb-3">Created</th><th class="pb-3 text-center">Actions</th></tr></thead>
        <tbody class="divide-y">
          <?php if (count($lots) === 0): ?>
            <tr><td colspan="9" class="py-8 text-center text-gray-400">No lots found.</td></tr>
          <?php else: ?>
            <?php foreach ($lots as $l): ?>
              <?php $expDate = $l['expiration_date'] ? strtotime($l['expiration_date']) : null; ?>
              <?php $now = time(); ?>
              <?php $daysUntilExp = $expDate ? ceil(($expDate - $now) / (60*60*24)) : 999; ?>
              <tr class="hover:bg-gray-50 <?= $expDate && $daysUntilExp <= 0 ? 'bg-red-50' : ($expDate && $daysUntilExp <= 30 ? 'bg-orange-50' : '') ?>">
                <td class="py-3 font-mono font-medium"><?= h($l['lot_number']) ?></td>
                <td class="py-3 font-mono text-gray-500"><?= h($l['serial_number'] ?? '-') ?></td>
                <td class="py-3"><?= h($l['product_name']) ?></td>
                <td class="py-3 text-right"><?= h($l['quantity']) ?></td>
                <td class="py-3">
                  <?= $expDate ? date('M j, Y', $expDate) : '-' ?>
                  <?php if ($expDate && $daysUntilExp <= 0): ?><span class="text-xs text-red-600 ml-1"><i class="fas fa-exclamation-triangle"></i></span><?php endif; ?>
                  <?php if ($expDate && $daysUntilExp > 0 && $daysUntilExp <= 30): ?><span class="text-xs text-orange-500 ml-1"><i class="fas fa-clock"></i></span><?php endif; ?>
                </td>
                <td class="py-3">
                  <form action="/admin/lots/status/<?= h($l['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Change status to ' + this.status.value + '?')">
                    <select name="status" onchange="this.form.submit()" class="text-xs border rounded px-1 py-0.5 <?= $l['status'] === 'available' ? 'bg-green-50 text-green-700' : ($l['status'] === 'allocated' ? 'bg-blue-50 text-blue-700' : ($l['status'] === 'shipped' ? 'bg-gray-50 text-gray-700' : 'bg-red-50 text-red-700')) ?>">
                      <option value="available" <?= $l['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                      <option value="allocated" <?= $l['status'] === 'allocated' ? 'selected' : '' ?>>Allocated</option>
                      <option value="shipped" <?= $l['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                    </select>
                  </form>
                </td>
                <td class="py-3"><?= $l['order_number'] ? '<a href="/admin/orders/' . h($l['order_id']) . '" class="text-blue-600 hover:text-blue-700">#' . h($l['order_number']) . '</a>' : '-' ?></td>
                <td class="py-3 text-gray-500"><?= h(date('M j, Y', strtotime($l['created_at']))) ?></td>
                <td class="py-3 text-center space-x-1">
                  <button onclick='editLot(<?= json_encode($l) ?>)' class="text-blue-600 hover:text-blue-800 text-sm" title="Edit"><i class="fas fa-edit"></i></button>
                  <form action="/admin/lots/delete/<?= h($l['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this lot?')">
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm" title="Delete"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Lot Modal -->
<div id="lot-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-xl">
    <div class="flex items-center justify-between mb-4">
      <h3 id="lot-modal-title" class="text-lg font-semibold text-gray-900">Add Lot / Serial</h3>
      <button onclick="hideLotModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
    </div>
    <form id="lot-form" action="/admin/lots" method="POST" class="space-y-4">
      <input type="hidden" name="lot_id" id="lot-id">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Product *</label>
        <select name="product_id" id="lot-product" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
          <option value="">Select product</option>
          <?php foreach ($products as $p): ?><option value="<?= h($p['id']) ?>"><?= h($p['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Lot Number *</label>
        <input type="text" name="lot_number" id="lot-number" required placeholder="e.g. LOT-2024-001" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number</label>
        <input type="text" name="serial_number" id="lot-serial" placeholder="Optional serial number" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
          <input type="number" name="quantity" id="lot-qty" value="1" min="1" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Expiration Date</label>
          <input type="date" name="expiration_date" id="lot-exp" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
        <select name="status" id="lot-status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
          <option value="available">Available</option>
          <option value="allocated">Allocated</option>
          <option value="shipped">Shipped</option>
        </select>
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 transition font-medium" id="lot-submit-btn">Save Lot</button>
    </form>
  </div>
</div>

<script>
  function showAddLot() {
    document.getElementById('lot-modal-title').textContent = 'Add Lot / Serial';
    document.getElementById('lot-form').action = '/admin/lots';
    document.getElementById('lot-id').value = '';
    document.getElementById('lot-product').value = '';
    document.getElementById('lot-number').value = '';
    document.getElementById('lot-serial').value = '';
    document.getElementById('lot-qty').value = '1';
    document.getElementById('lot-exp').value = '';
    document.getElementById('lot-status').value = 'available';
    document.getElementById('lot-submit-btn').textContent = 'Save Lot';
    document.getElementById('lot-modal').classList.remove('hidden');
  }
  function editLot(lot) {
    document.getElementById('lot-modal-title').textContent = 'Edit Lot / Serial';
    document.getElementById('lot-form').action = '/admin/lots/edit/' + lot.id;
    document.getElementById('lot-id').value = lot.id;
    document.getElementById('lot-product').value = lot.product_id;
    document.getElementById('lot-number').value = lot.lot_number;
    document.getElementById('lot-serial').value = lot.serial_number || '';
    document.getElementById('lot-qty').value = lot.quantity;
    document.getElementById('lot-exp').value = lot.expiration_date ? lot.expiration_date.split('T')[0] : '';
    document.getElementById('lot-status').value = lot.status || 'available';
    document.getElementById('lot-submit-btn').textContent = 'Update Lot';
    document.getElementById('lot-modal').classList.remove('hidden');
  }
  function hideLotModal() { document.getElementById('lot-modal').classList.add('hidden'); }
  document.getElementById('lot-modal')?.addEventListener('click', function(e) { if (e.target === this) hideLotModal(); });
</script>
