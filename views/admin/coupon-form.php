<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6"><?= h($title) ?></h1>
  <?php if ($error): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?= h($error) ?></div><?php endif; ?>
  <div class="bg-white rounded-xl shadow-sm border p-6 max-w-2xl">
    <form action="<?= $coupon ? '/admin/coupons/edit/' . $coupon['id'] : '/admin/coupons/add' ?>" method="POST">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Coupon Code</label>
          <input type="text" name="code" value="<?= h($coupon ? $coupon['code'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase" placeholder="SAVE20">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Discount Type</label>
          <select name="discount_type" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="percentage" <?= $coupon && $coupon['discount_type'] === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
            <option value="fixed" <?= $coupon && $coupon['discount_type'] === 'fixed' ? 'selected' : '' ?>>Fixed Amount ($)</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Discount Value</label>
          <input type="number" name="discount_value" step="0.01" value="<?= h($coupon ? $coupon['discount_value'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Min Order Amount ($)</label>
          <input type="number" name="min_order" step="0.01" value="<?= h($coupon ? $coupon['min_order'] : '0') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Max Uses (0 for unlimited)</label>
          <input type="number" name="max_uses" value="<?= h($coupon ? $coupon['max_uses'] : '0') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
          <input type="date" name="expires_at" value="<?= $coupon && $coupon['expires_at'] ? h(explode(' ', $coupon['expires_at'])[0]) : '' ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <?php if ($coupon): ?>
          <div class="flex items-center pt-6">
            <label class="flex items-center">
              <input type="checkbox" name="is_active" value="1" <?= $coupon['is_active'] ? 'checked' : '' ?> class="mr-2">
              <span class="text-sm">Active</span>
            </label>
          </div>
        <?php endif; ?>
      </div>
      <div class="mt-6 flex space-x-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition"><i class="fas fa-save mr-1"></i>Save Coupon</button>
        <a href="/admin/coupons" class="border px-6 py-2.5 rounded-lg hover:bg-gray-50 transition">Cancel</a>
      </div>
    </form>
  </div>
</div>
