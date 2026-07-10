<div class="p-6">
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">Categories</h1>
      <p class="text-gray-500 text-sm mt-1"><?= h(count($categories ?? [])) ?> categories</p>
    </div>
    <a href="/admin/categories/add" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Category</a>
  </div>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
          <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Slug</th>
          <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Description</th>
          <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Products</th>
          <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php foreach ($categories as $c): ?>
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 font-medium text-gray-800"><?= h($c['name']) ?></td>
            <td class="px-6 py-4 text-sm text-gray-500"><?= h($c['slug']) ?></td>
            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate"><?= h($c['description'] ?? '-') ?></td>
            <td class="px-6 py-4 text-center text-sm"><span class="bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-medium"><?= h($c['product_count']) ?></span></td>
            <td class="px-6 py-4 text-right space-x-2">
              <a href="/admin/categories/edit/<?= h($c['id']) ?>" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-edit"></i></a>
              <form method="POST" action="/admin/categories/delete/<?= h($c['id']) ?>" class="inline" onsubmit="return confirm('Delete this category?')">
                <button type="submit" class="text-red-500 hover:text-red-700 text-sm"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
