<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Page Analytics</h1>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border p-6 text-center">
      <div class="text-3xl font-bold text-blue-600"><?= h(number_format($totalVisits)) ?></div>
      <p class="text-gray-500 text-sm mt-1">Total Page Visits</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6 text-center">
      <div class="text-3xl font-bold text-emerald-600"><?= h(number_format($uniqueVisitors)) ?></div>
      <p class="text-gray-500 text-sm mt-1">Unique Visitors</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6 text-center">
      <div class="text-3xl font-bold text-purple-600"><?= h($avgDaily) ?></div>
      <p class="text-gray-500 text-sm mt-1">Avg Visits / Day</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6 text-center">
      <div class="text-3xl font-bold text-orange-600 truncate" title="<?= h($mostVisited) ?>"><?= h(strlen($mostVisited) > 12 ? substr($mostVisited, 0, 12) . '...' : $mostVisited) ?></div>
      <p class="text-gray-500 text-sm mt-1">Most Visited Page</p>
    </div>
  </div>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Top Pages</h2>
      <?php if (count($visitsByPage) === 0): ?>
        <p class="text-gray-400 text-sm">No visit data yet.</p>
      <?php else: ?>
        <?php $maxCount = $visitsByPage[0] ? $visitsByPage[0]['count'] : 1; ?>
        <div class="space-y-3">
          <?php foreach ($visitsByPage as $p): ?>
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-700"><?= h($p['page']) ?></span>
                <span class="text-gray-500"><?= h(number_format($p['count'])) ?></span>
              </div>
              <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-blue-500 rounded-full" style="width:<?= h(number_format($p['count'] / $maxCount * 100, 1)) ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <h2 class="font-semibold text-gray-800 mb-4">Daily Visits (Last 30 Days)</h2>
      <?php if (count($dailyTrend) === 0): ?>
        <p class="text-gray-400 text-sm">No visit data yet.</p>
      <?php else: ?>
        <?php $maxDay = max(array_map(fn($d) => $d['count'], $dailyTrend), 1); ?>
        <div class="space-y-1">
          <?php foreach ($dailyTrend as $d): ?>
            <div class="flex items-center gap-2 text-xs">
              <span class="text-gray-500 w-24 text-right"><?= h($d['date']) ?></span>
              <div class="flex-1 h-3 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full" style="width:<?= h(number_format($d['count'] / $maxDay * 100, 1)) ?>%"></div>
              </div>
              <span class="text-gray-600 w-10 text-right"><?= h($d['count']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
