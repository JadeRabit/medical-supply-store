<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">AI Analytics & Reports</h1>
      <p class="text-sm text-gray-500 mt-1">AI-powered insights and performance metrics</p>
    </div>
    <div class="flex space-x-2">
      <a href="/admin/reports?period=week" class="px-3 py-1.5 rounded-lg text-sm <?= $period === 'week' ? 'bg-blue-600 text-white' : 'border hover:bg-gray-50' ?>">7 Days</a>
      <a href="/admin/reports?period=month" class="px-3 py-1.5 rounded-lg text-sm <?= $period === 'month' ? 'bg-blue-600 text-white' : 'border hover:bg-gray-50' ?>">30 Days</a>
      <a href="/admin/reports?period=year" class="px-3 py-1.5 rounded-lg text-sm <?= $period === 'year' ? 'bg-blue-600 text-white' : 'border hover:bg-gray-50' ?>">1 Year</a>
    </div>
  </div>

  <?php
    $revenueNum = (float)$totalRevenue;
    $ordersNum = (int)$totalOrders;
    $avgNum = (float)$avgOrder;
    $growth = count($monthlyGrowth) >= 2 ? number_format(((float)$monthlyGrowth[0]['revenue'] - (float)$monthlyGrowth[1]['revenue']) / ((float)$monthlyGrowth[1]['revenue'] ?: 1) * 100, 1) : 0;
    $topProduct = count($topProducts) > 0 ? $topProducts[0] : null;
    $repeatRateNum = $totalCustomers > 0 ? number_format(($repeatRate / $totalCustomers) * 100, 1) : 0;
  ?>

  <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 text-white mb-6">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-semibold"><i class="fas fa-robot mr-2"></i>AI Executive Summary</h2>
      <span class="text-xs bg-white/20 px-3 py-1 rounded-full">Period: <?= h($period) ?></span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
      <div class="bg-white/10 rounded-lg p-3">
        <p>Revenue Performance: <strong>$<?= h(number_format($revenueNum, 2)) ?></strong> in total revenue with <strong><?= h($ordersNum) ?></strong> orders processed. 
        Average order value: <strong>$<?= h(number_format($avgNum, 2)) ?></strong>.</p>
      </div>
      <div class="bg-white/10 rounded-lg p-3">
        <p>Growth Trend: Monthly revenue growth is <strong><?= h($growth) ?>%</strong>. 
        Customer repeat rate: <strong><?= h($repeatRateNum) ?>%</strong> (<?= h($repeatRate) ?> returning customers). 
        New customers acquired: <strong><?= h($newUsers) ?></strong>.</p>
      </div>
      <?php if ($topProduct): ?>
        <div class="bg-white/10 rounded-lg p-3 md:col-span-2">
          <p><i class="fas fa-trophy mr-1 text-yellow-300"></i> Top Selling Product: <strong><?= h($topProduct['product_name']) ?></strong> 
          (<?= h($topProduct['total_qty']) ?> units sold, $<?= h(number_format($topProduct['total_revenue'], 2)) ?> revenue). 
          Consider increasing inventory and featuring this product more prominently.</p>
          <?php if ($lowStockItems && count($lowStockItems) > 0): ?>
            <p class="mt-2"><i class="fas fa-exclamation-triangle mr-1 text-yellow-300"></i> Stock Alert: <?= h(count($lowStockItems)) ?> product(s) running low on stock. 
            Reorder recommended: <?= h(implode(', ', array_map(fn($i) => $i['name'] . ' (' . $i['stock'] . ' left)', $lowStockItems))) ?>.</p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Revenue</p><p class="text-3xl font-bold text-gray-800 mt-1">$<?= h(number_format($revenueNum, 2)) ?></p></div>
        <div class="bg-green-100 p-3 rounded-lg"><i class="fas fa-dollar-sign text-xl text-green-600"></i></div>
      </div>
      <p class="text-xs text-gray-400 mt-2">vs last period: <span class="<?= $growth >= 0 ? 'text-green-600' : 'text-red-600' ?>"><?= $growth >= 0 ? '+' : '' ?><?= h($growth) ?>%</span></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Orders</p><p class="text-3xl font-bold text-gray-800 mt-1"><?= h($ordersNum) ?></p></div>
        <div class="bg-blue-100 p-3 rounded-lg"><i class="fas fa-shopping-cart text-xl text-blue-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Avg Order Value</p><p class="text-3xl font-bold text-gray-800 mt-1">$<?= h(number_format($avgNum, 2)) ?></p></div>
        <div class="bg-purple-100 p-3 rounded-lg"><i class="fas fa-chart-line text-xl text-purple-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">New Customers</p><p class="text-3xl font-bold text-gray-800 mt-1"><?= h($newUsers) ?></p></div>
        <div class="bg-orange-100 p-3 rounded-lg"><i class="fas fa-user-plus text-xl text-orange-600"></i></div>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Daily Sales Trend</h2>
      <?php if (count($dailySales) === 0): ?><p class="text-gray-500 text-sm">No data for this period</p><?php else: ?>
        <div class="space-y-2">
          <?php
            $maxRevenue = max(array_map(fn($d) => (float)$d['revenue'], $dailySales), 1);
            $recentDaily = array_slice($dailySales, -14);
          ?>
          <?php foreach ($recentDaily as $d): ?>
            <div class="flex items-center space-x-3">
              <span class="text-xs text-gray-500 w-20 flex-shrink-0"><?= h($d['date']) ?></span>
              <div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden">
                <div class="bg-blue-500 h-full rounded-full" style="width: <?= h(number_format((float)$d['revenue'] / $maxRevenue * 100, 0)) ?>%"></div>
              </div>
              <div class="flex space-x-3 text-xs w-32 text-right">
                <span class="text-gray-600 w-16"><?= h($d['orders']) ?> orders</span>
                <span class="font-medium w-16">$<?= h(number_format((float)$d['revenue'], 0)) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Category Performance</h2>
      <?php if (count($categorySales) === 0): ?><p class="text-gray-500 text-sm">No data for this period</p><?php else: ?>
        <?php $maxCatRevenue = max(array_map(fn($c) => (float)$c['revenue'], $categorySales), 1); ?>
        <div class="space-y-3">
          <?php foreach ($categorySales as $c): ?>
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-700"><?= h($c['name']) ?></span>
                <span class="font-medium">$<?= h(number_format((float)$c['revenue'], 2)) ?></span>
              </div>
              <div class="bg-gray-100 rounded-full h-3 overflow-hidden">
                <div class="bg-green-500 h-full rounded-full" style="width: <?= h(number_format((float)$c['revenue'] / $maxCatRevenue * 100, 0)) ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Top Selling Products</h2>
      <?php if (count($topProducts) === 0): ?><p class="text-gray-500 text-sm">No sales data</p><?php else: ?>
        <div class="space-y-3">
          <?php foreach (array_slice($topProducts, 0, 5) as $i => $p): ?>
            <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded-lg">
              <div class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold <?= $i === 0 ? 'bg-yellow-100 text-yellow-700' : ($i === 1 ? 'bg-gray-200 text-gray-600' : ($i === 2 ? 'bg-orange-100 text-orange-700' : 'bg-blue-50 text-blue-600')) ?>"><?= $i + 1 ?></div>
              <div class="flex-1"><p class="text-sm font-medium"><?= h($p['product_name']) ?></p><p class="text-xs text-gray-500"><?= h($p['total_qty']) ?> units sold</p></div>
              <p class="font-medium text-sm">$<?= h(number_format((float)$p['total_revenue'], 2)) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Monthly Revenue Growth</h2>
      <?php if (count($monthlyGrowth) === 0): ?><p class="text-gray-500 text-sm">No data available</p><?php else: ?>
        <div class="space-y-2">
          <?php foreach (array_reverse($monthlyGrowth) as $m): ?>
            <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-lg">
              <span class="text-sm font-medium"><?= h($m['month']) ?></span>
              <div class="flex space-x-4 text-sm">
                <span class="text-gray-500"><?= h($m['orders']) ?> orders</span>
                <span class="font-medium text-green-600">$<?= h(number_format((float)$m['revenue'], 2)) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Orders by Status</h2>
      <?php if (count($ordersByStatus) === 0): ?><p class="text-gray-500 text-sm">No orders</p><?php else: ?>
        <?php $statusColors = ['pending' => 'bg-yellow-500', 'shipped' => 'bg-blue-500', 'delivered' => 'bg-green-500', 'cancelled' => 'bg-red-500']; ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <?php foreach ($ordersByStatus as $s): ?>
            <div class="text-center p-4 bg-gray-50 rounded-lg">
              <div class="text-2xl font-bold text-gray-800"><?= h($s['count']) ?></div>
              <div class="flex items-center justify-center mt-2">
                <span class="w-2 h-2 rounded-full <?= $statusColors[$s['status']] ?? 'bg-gray-400' ?> mr-2"></span>
                <span class="text-sm text-gray-600 capitalize"><?= h($s['status']) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">AI Price Optimization</h2>
      <?php if ($priceOpts && count($priceOpts) > 0): ?>
        <div class="space-y-3">
          <?php foreach ($priceOpts as $p): ?>
            <div class="p-3 bg-gray-50 rounded-lg">
              <div class="flex justify-between items-start">
                <div><p class="font-medium text-sm"><?= h($p['productName']) ?></p><p class="text-xs text-gray-500">Current: $<?= h(number_format($p['currentPrice'], 2)) ?> | Avg: $<?= h(number_format($p['avgCompetitorPrice'], 2)) ?></p></div>
                <span class="text-xs px-2 py-0.5 rounded-full <?= $p['confidence'] === 'high' ? 'bg-green-100 text-green-700' : ($p['confidence'] === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600') ?>"><?= h($p['confidence']) ?></span>
              </div>
              <p class="text-xs text-gray-600 mt-1"><?= h($p['suggestion']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="text-gray-500 text-sm">No pricing data available for optimization yet.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">AI Recommendations</h2>
      <div class="space-y-3 text-sm">
        <?php if ($topProduct): ?>
          <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
            <i class="fas fa-lightbulb text-yellow-500 mt-0.5"></i>
            <div><p class="font-medium text-gray-800">Boost Your Best Seller</p><p class="text-gray-600">"<?= h($topProduct['product_name']) ?>" is your top seller. Create a bundle deal or offer a discount when purchased with complementary items.</p></div>
          </div>
        <?php endif; ?>
        <?php if ($repeatRateNum < 30): ?>
          <div class="flex items-start space-x-3 p-3 bg-purple-50 rounded-lg">
            <i class="fas fa-users text-blue-500 mt-0.5"></i>
            <div><p class="font-medium text-gray-800">Improve Customer Retention</p><p class="text-gray-600">Your repeat rate is <?= h($repeatRateNum) ?>%. Consider a loyalty program or email follow-ups to bring customers back.</p></div>
          </div>
        <?php endif; ?>
        <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg">
          <i class="fas fa-chart-line text-green-500 mt-0.5"></i>
          <div><p class="font-medium text-gray-800">Inventory Optimization</p><p class="text-gray-600">Top categories: <?= h(implode(', ', array_map(fn($c) => $c['name'], array_slice($categorySales, 0, 3)))) ?>. Focus marketing spend on high-performing categories.</p></div>
        </div>
        <?php if ($lowStockItems && count($lowStockItems) > 0): ?>
          <div class="flex items-start space-x-3 p-3 bg-red-50 rounded-lg">
            <i class="fas fa-exclamation-triangle text-red-500 mt-0.5"></i>
            <div><p class="font-medium text-gray-800">Restock Alert</p><p class="text-gray-600"><?= h(implode(', ', array_map(fn($i) => $i['name'], $lowStockItems))) ?> need restocking. Set up automatic reorder points to prevent stockouts.</p></div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
