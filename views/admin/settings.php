<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Store Settings</h1>
  <?php if ($saved): ?>
    <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm"><i class="fas fa-check-circle mr-1"></i>Settings saved successfully!</div>
  <?php endif; ?>
  <div class="bg-white rounded-xl shadow-sm border p-6 max-w-xl">
    <form method="POST" action="/admin/settings" class="space-y-4">
      <div class="border-b pb-4">
        <h3 class="font-semibold text-gray-800 mb-3">Store Info</h3>
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-1">Store Name</label>
          <input type="text" name="store_name" value="<?= h($settings['store_name'] ?? 'Medical Supply Store') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Store Email</label>
          <input type="email" name="store_email" value="<?= h($settings['store_email'] ?? '') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
      </div>
      <div class="border-b pb-4">
        <h3 class="font-semibold text-gray-800 mb-3">Currency</h3>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Code</label>
            <input type="text" name="currency_code" value="<?= h($settings['currency_code'] ?? 'USD') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Symbol</label>
            <input type="text" name="currency_symbol" value="<?= h($settings['currency_symbol'] ?? '$') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Order Prefix</label>
            <input type="text" name="order_prefix" value="<?= h($settings['order_prefix'] ?? 'MED-') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
        </div>
      </div>
      <div class="border-b pb-4">
        <h3 class="font-semibold text-gray-800 mb-3">Shipping & Tax</h3>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Free Shipping Threshold ($)</label>
            <input type="number" step="0.01" name="shipping_threshold" value="<?= h($settings['shipping_threshold'] ?? 100) ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-400 mt-1">Orders above this get free shipping</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Shipping Cost ($)</label>
            <input type="number" step="0.01" name="shipping_cost" value="<?= h($settings['shipping_cost'] ?? 9.99) ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-400 mt-1">Flat rate below threshold</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tax Rate (%)</label>
            <input type="number" step="0.01" name="tax_rate" value="<?= h($settings['tax_rate'] ?? 0) ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-400 mt-1">Percentage of subtotal</p>
          </div>
        </div>
      </div>
      <div class="border-b pb-4">
        <h3 class="font-semibold text-gray-800 mb-3">Order Rules</h3>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Low Stock Threshold</label>
            <input type="number" name="low_stock_threshold" value="<?= h($settings['low_stock_threshold'] ?? 5) ?>" min="0" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-400 mt-1">Products below this are low stock</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Min Order Amount ($)</label>
            <input type="number" step="0.01" name="min_order_amount" value="<?= h($settings['min_order_amount'] ?? 0) ?>" min="0" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-400 mt-1">Minimum cart total to checkout</p>
          </div>
        </div>
      </div>
      <div>
        <h3 class="font-semibold text-gray-800 mb-3">Other</h3>
        <label class="flex items-center space-x-2">
          <input type="checkbox" name="enable_registration" value="1" <?= ($settings['enable_registration'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-gray-300">
          <span class="text-sm text-gray-700">Enable customer registration</span>
        </label>
      </div>
      <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-save mr-1"></i>Save Settings</button>
    </form>
  </div>
</div>
