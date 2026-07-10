<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">AI Demand Forecast</h1>
      <p class="text-sm text-gray-500 mt-1">30-day demand predictions for all products</p>
    </div>
    <div class="flex space-x-2">
      <select id="filter-stock" class="border rounded-lg px-3 py-1.5 text-sm" onchange="filterForecasts()">
        <option value="all">All Products</option>
        <option value="low">Low Stock Warning</option>
        <option value="critical">Critical Restock Needed</option>
      </select>
    </div>
  </div>

  <div class="grid grid-cols-1 gap-4">
    <?php if (count($forecasts) === 0): ?>
      <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
        <i class="fas fa-chart-line text-5xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">No sales data available for forecasting yet.</p>
      </div>
    <?php else: ?>
      <?php foreach ($forecasts as $f): ?>
        <div class="bg-white rounded-xl shadow-sm border p-6 forecast-card" data-stock-diff="<?= h($f['totalForecast'] - ($f['suggestedStock'] ?? 0)) ?>">
          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="font-semibold text-gray-800"><?= h($f['productName']) ?></h3>
              <div class="flex items-center space-x-3 mt-1">
                <span class="text-xs px-2 py-0.5 rounded-full <?= $f['confidence'] === 'high' ? 'bg-green-100 text-green-700' : ($f['confidence'] === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600') ?>"><?= h($f['confidence']) ?> confidence</span>
                <span class="text-sm text-gray-500">Avg daily: <?= h(number_format($f['avgDailySales'], 1)) ?> units</span>
                <span class="text-sm text-gray-500">30d forecast: <strong><?= h($f['totalForecast']) ?></strong> units</span>
              </div>
            </div>
            <div class="text-right">
              <p class="text-sm text-gray-500">Suggested Stock</p>
              <p class="text-xl font-bold text-blue-600"><?= h($f['suggestedStock']) ?></p>
            </div>
          </div>
          <div class="flex items-center space-x-1 h-8">
            <?php
              $maxVal = max(max($f['forecast']), 1);
            ?>
            <?php foreach ($f['forecast'] as $i => $val): ?>
              <?php $height = max(($val / $maxVal) * 100, 5); ?>
              <div class="flex-1 bg-gray-100 rounded-sm relative" style="height: 32px;">
                <div class="absolute bottom-0 w-full rounded-sm <?= $val > $f['avgDailySales'] * 1.2 ? 'bg-blue-500' : 'bg-blue-300' ?>" style="height: <?= h($height) ?>%;"></div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="mt-3 flex justify-between text-xs text-gray-400">
            <span>Today</span>
            <span>Day 30</span>
          </div>
          <div class="mt-3 p-3 rounded-lg <?= $f['totalForecast'] > 0 && ($f['suggestedStock'] ?? false) ? 'bg-yellow-50 border border-yellow-200' : 'bg-gray-50' ?>">
            <p class="text-sm text-gray-700"><?= h($f['recommendation']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<script>
  function filterForecasts() {
    const val = document.getElementById('filter-stock').value;
    document.querySelectorAll('.forecast-card').forEach(card => {
      if (val === 'all') { card.style.display = 'block'; return; }
    });
  }
</script>
