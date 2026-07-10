<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Total Products</p><p class="text-3xl font-bold text-gray-800 mt-1"><?= h($totalProducts) ?></p></div>
        <div class="bg-blue-100 p-3 rounded-lg"><i class="fas fa-box text-xl text-blue-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Total Orders</p><p class="text-3xl font-bold text-gray-800 mt-1"><?= h($totalOrders) ?></p></div>
        <div class="bg-green-100 p-3 rounded-lg"><i class="fas fa-shopping-cart text-xl text-green-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Total Customers</p><p class="text-3xl font-bold text-gray-800 mt-1"><?= h($totalUsers) ?></p></div>
        <div class="bg-purple-100 p-3 rounded-lg"><i class="fas fa-users text-xl text-purple-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Revenue</p><p class="text-3xl font-bold text-gray-800 mt-1">$<?= h(number_format($revenue, 2)) ?></p></div>
        <div class="bg-yellow-100 p-3 rounded-lg"><i class="fas fa-dollar-sign text-xl text-yellow-600"></i></div>
      </div>
    </div>
  </div>

  <?php if ($insights): ?>
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 text-white mb-8">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold"><i class="fas fa-robot mr-2"></i>AI Store Snapshot</h2>
        <span class="text-xs bg-white/20 px-3 py-1 rounded-full">Last 30 days</span>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="bg-white/10 rounded-lg p-3">
          <p class="text-blue-200">Revenue Growth</p>
          <p class="text-xl font-bold"><?= $insights['growth'] >= 0 ? '+' : '' ?><?= number_format($insights['growth'], 1) ?>%</p>
        </div>
        <div class="bg-white/10 rounded-lg p-3">
          <p class="text-blue-200">Repeat Rate</p>
          <p class="text-xl font-bold"><?= h($insights['repeatRate']) ?>%</p>
        </div>
        <div class="bg-white/10 rounded-lg p-3">
          <p class="text-blue-200">Top Category</p>
          <p class="text-xl font-bold truncate"><?= h($insights['topCategory'] ?? 'N/A') ?></p>
        </div>
        <div class="bg-white/10 rounded-lg p-3">
          <p class="text-blue-200">Pending Orders</p>
          <p class="text-xl font-bold"><?= h($insights['pendingOrders']) ?></p>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Recent Orders</h2>
      <?php if (count($recentOrders) === 0): ?><p class="text-gray-500 text-sm">No orders yet</p><?php else: ?>
        <div class="space-y-3">
          <?php foreach ($recentOrders as $o): ?>
            <a href="/admin/orders/<?= h($o['id']) ?>" class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition">
              <div><p class="font-medium text-sm">#<?= h($o['order_number']) ?></p><p class="text-xs text-gray-500"><?= h($o['user_name']) ?> - $<?= h(number_format($o['total'], 2)) ?></p></div>
              <span class="text-xs px-2 py-1 rounded-full <?= $o['status'] === 'delivered' ? 'bg-green-100 text-green-700' : ($o['status'] === 'shipped' ? 'bg-blue-100 text-blue-700' : ($o['status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')) ?>"><?= h($o['status']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Low Stock Alert</h2>
      <?php if (count($lowStock) === 0): ?><p class="text-green-600 text-sm"><i class="fas fa-check-circle mr-1"></i>All products are well stocked</p><?php else: ?>
        <div class="space-y-3">
          <?php foreach ($lowStock as $p): ?>
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
              <div><p class="font-medium text-sm"><?= h($p['name']) ?></p></div>
              <span class="text-sm font-bold text-red-600"><?= h($p['stock']) ?> left</span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
