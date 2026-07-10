<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Banners</h1>
    <a href="/admin/banners/add" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Banner</a>
  </div>
  <div class="grid grid-cols-1 gap-6">
    <?php if (count($banners) === 0): ?>
      <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
        <i class="fas fa-image text-5xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">No banners yet. <a href="/admin/banners/add" class="text-blue-600">Create one</a></p>
      </div>
    <?php else: ?>
      <?php foreach ($banners as $b): ?>
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
          <div class="bg-gradient-to-r <?= h($b['bg_color'] ?? 'from-blue-600 to-blue-800') ?> p-6 text-white">
            <h3 class="text-xl font-bold"><?= h($b['title']) ?></h3>
            <?php if ($b['subtitle']): ?><p class="text-sm opacity-90 mt-1"><?= h($b['subtitle']) ?></p><?php endif; ?>
          </div>
          <div class="p-4 flex items-center justify-between">
            <div class="flex items-center space-x-4 text-sm">
              <span class="text-gray-500">Link: <?= h($b['link'] ?? 'None') ?></span>
              <span class="text-xs px-2 py-1 rounded-full <?= $b['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>"><?= $b['is_active'] ? 'Active' : 'Inactive' ?></span>
              <span class="text-gray-500">Order: <?= h($b['sort_order']) ?></span>
            </div>
            <div class="space-x-2">
              <a href="/admin/banners/edit/<?= h($b['id']) ?>" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></a>
              <form action="/admin/banners/delete/<?= h($b['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this banner?')">
                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
