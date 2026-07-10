<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">AI Customer Segmentation</h1>

  <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-purple-100 rounded-xl p-4 text-center">
      <p class="text-2xl font-bold text-purple-700"><?= h(count($segments['vip'])) ?></p>
      <p class="text-sm text-purple-600 font-medium">VIP</p>
      <p class="text-xs text-purple-500">$500+ spent or 5+ orders</p>
    </div>
    <div class="bg-blue-100 rounded-xl p-4 text-center">
      <p class="text-2xl font-bold text-blue-700"><?= h(count($segments['regular'])) ?></p>
      <p class="text-sm text-blue-600 font-medium">Regular</p>
      <p class="text-xs text-blue-500">2+ orders, active</p>
    </div>
    <div class="bg-yellow-100 rounded-xl p-4 text-center">
      <p class="text-2xl font-bold text-yellow-700"><?= h(count($segments['at_risk'])) ?></p>
      <p class="text-sm text-yellow-600 font-medium">At Risk</p>
      <p class="text-xs text-yellow-500">90 days since last order</p>
    </div>
    <div class="bg-green-100 rounded-xl p-4 text-center">
      <p class="text-2xl font-bold text-green-700"><?= h(count($segments['new'])) ?></p>
      <p class="text-sm text-green-600 font-medium">New</p>
      <p class="text-xs text-green-500">Joined in last 30 days</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-2xl font-bold text-gray-700"><?= h(count($segments['inactive'])) ?></p>
      <p class="text-sm text-gray-600 font-medium">Inactive</p>
      <p class="text-xs text-gray-500">No orders or old</p>
    </div>
  </div>

  <div class="space-y-6">
    <?php foreach ($segments as $key => $customers): ?>
      <?php if (count($customers) > 0): ?>
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
          <div class="px-6 py-4 border-b bg-gray-50 flex items-center justify-between">
            <h2 class="font-semibold text-gray-800 capitalize"><?= h($key === 'at_risk' ? 'At Risk' : $key) ?> (<?= h(count($customers)) ?>)</h2>
            <span class="text-xs px-2 py-1 rounded-full <?= $key === 'vip' ? 'bg-purple-100 text-purple-700' : ($key === 'regular' ? 'bg-blue-100 text-blue-700' : ($key === 'at_risk' ? 'bg-yellow-100 text-yellow-700' : ($key === 'new' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'))) ?>">
              <?= h($key === 'vip' ? 'High Value' : ($key === 'regular' ? 'Active' : ($key === 'at_risk' ? 'Needs Attention' : ($key === 'new' ? 'Onboarding' : 'Cold')))) ?>
            </span>
          </div>
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr class="text-left text-xs text-gray-500">
                <th class="px-6 py-2">Name</th>
                <th class="px-6 py-2">Email</th>
                <th class="px-6 py-2 text-right">Orders</th>
                <th class="px-6 py-2 text-right">Total Spent</th>
                <th class="px-6 py-2 text-right">Avg Order</th>
                <th class="px-6 py-2 text-right">Last Order</th>
              </tr>
            </thead>
            <tbody class="divide-y text-sm">
              <?php foreach ($customers as $c): ?>
                <tr class="hover:bg-gray-50">
                  <td class="px-6 py-3"><?= h($c['name']) ?></td>
                  <td class="px-6 py-3 text-gray-500"><?= h($c['email']) ?></td>
                  <td class="px-6 py-3 text-right"><?= h($c['orderCount']) ?></td>
                  <td class="px-6 py-3 text-right font-medium">$<?= h(number_format($c['totalSpent'], 2)) ?></td>
                  <td class="px-6 py-3 text-right">$<?= h(number_format($c['avgOrder'], 2)) ?></td>
                  <td class="px-6 py-3 text-right text-gray-500"><?= $c['daysSinceLastOrder'] < 999 ? h($c['daysSinceLastOrder']) . 'd ago' : 'Never' ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</div>
