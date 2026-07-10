<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Products</h1>
    <a href="/admin/products/add" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Product</a>
  </div>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Product</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Category</th>
          <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Price</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Stock</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php foreach ($products as $p): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-box text-gray-400"></i></div>
                <div><p class="font-medium"><?= h($p['name']) ?></p><p class="text-xs text-gray-500"><?= h($p['slug']) ?></p></div>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600"><?= h($p['category_name'] ?? 'Uncategorized') ?></td>
            <td class="px-6 py-4 text-right font-medium">$<?= h(number_format($p['price'], 2)) ?></td>
            <td class="px-6 py-4 text-center">
              <span class="<?= $p['stock'] <= 5 ? 'text-red-600 font-semibold' : 'text-green-600' ?>"><?= h($p['stock']) ?></span>
            </td>
            <td class="px-6 py-4 text-center">
              <a href="/admin/products/edit/<?= h($p['id']) ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
              <form action="/admin/products/delete/<?= h($p['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this product?')">
                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
