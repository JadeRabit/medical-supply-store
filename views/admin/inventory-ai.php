<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">AI Inventory Intelligence</h1>
      <p class="text-sm text-gray-500 mt-1">Smart inventory predictions and restock recommendations</p>
    </div>
    <a href="/admin/products" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-plus mr-1"></i>Manage Products</a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Total Products</p><p class="text-3xl font-bold text-gray-800 mt-1"><?= h(count($products)) ?></p></div>
        <div class="bg-blue-100 p-3 rounded-lg"><i class="fas fa-box text-xl text-blue-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Critical Alerts</p><p class="text-3xl font-bold text-red-600 mt-1"><?= h(count(array_filter($predictions, fn($p) => $p['severity'] === 'critical'))) ?></p></div>
        <div class="bg-red-100 p-3 rounded-lg"><i class="fas fa-exclamation-triangle text-xl text-red-600"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Warnings</p><p class="text-3xl font-bold text-yellow-600 mt-1"><?= h(count(array_filter($predictions, fn($p) => $p['severity'] === 'warning'))) ?></p></div>
        <div class="bg-yellow-100 p-3 rounded-lg"><i class="fas fa-exclamation-circle text-xl text-yellow-600"></i></div>
      </div>
    </div>
  </div>

  <?php if (count($predictions) === 0): ?>
    <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
      <i class="fas fa-check-circle text-6xl text-green-300 mb-4"></i>
      <h2 class="text-xl font-semibold text-gray-600">All Stock Levels Healthy</h2>
      <p class="text-gray-400 mt-2">No inventory issues detected. All products are well-stocked.</p>
    </div>
  <?php else: ?>
    <div class="space-y-4">
      <?php foreach ($predictions as $p): ?>
        <div class="bg-white rounded-xl shadow-sm border p-6 <?= $p['severity'] === 'critical' ? 'border-l-4 border-l-red-500' : ($p['severity'] === 'warning' ? 'border-l-4 border-l-yellow-500' : ($p['severity'] === 'low' ? 'border-l-4 border-l-orange-500' : 'border-l-4 border-l-blue-500')) ?>">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <div class="<?= $p['severity'] === 'critical' ? 'bg-red-100 text-red-600' : ($p['severity'] === 'warning' ? 'bg-yellow-100 text-yellow-600' : 'bg-blue-100 text-blue-600') ?> p-2 rounded-lg">
                <i class="fas <?= $p['severity'] === 'critical' ? 'fa-exclamation-triangle' : ($p['severity'] === 'warning' ? 'fa-exclamation-circle' : 'fa-info-circle') ?>"></i>
              </div>
              <div>
                <h3 class="font-semibold text-gray-800"><?= h($p['product']['name']) ?></h3>
                <p class="text-sm text-gray-600 mt-1"><?= h($p['message']) ?></p>
              </div>
            </div>
            <div class="text-right flex-shrink-0 ml-4">
              <p class="text-2xl font-bold <?= $p['product']['stock'] == 0 ? 'text-red-600' : ($p['product']['stock'] <= 5 ? 'text-orange-600' : 'text-blue-600') ?>"><?= h($p['product']['stock']) ?></p>
              <p class="text-xs text-gray-500">in stock</p>
              <a href="/admin/products/edit/<?= h($p['product']['id']) ?>" class="text-blue-600 text-xs hover:underline mt-1 inline-block">Manage</a>
            </div>
          </div>
          <?php if ($p['product']['stock'] > 0): ?>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-2 overflow-hidden">
              <?php $stockPercent = min(($p['product']['stock'] / 50) * 100, 100); ?>
              <div class="h-full rounded-full <?= $p['severity'] === 'critical' ? 'bg-red-500' : ($p['severity'] === 'warning' ? 'bg-yellow-500' : 'bg-blue-500') ?>" style="width: <?= h($stockPercent) ?>%;"></div>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
