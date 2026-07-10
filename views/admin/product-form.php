<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6"><?= h($title) ?></h1>
  <?php if ($error): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?= h($error) ?></div><?php endif; ?>
  <div class="bg-white rounded-xl shadow-sm border p-6 max-w-3xl">
    <form action="<?= $product ? '/admin/products/edit/' . $product['id'] : '/admin/products/add' ?>" method="POST" enctype="multipart/form-data">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
          <input type="text" name="name" value="<?= h($product ? $product['name'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
          <textarea name="description" rows="4" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"><?= h($product ? $product['description'] : '') ?></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
          <input type="number" name="price" step="0.01" value="<?= h($product ? $product['price'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Compare Price ($)</label>
          <input type="number" name="compare_price" step="0.01" value="<?= h($product ? ($product['compare_price'] ?? '') : '') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
          <input type="number" name="stock" value="<?= h($product ? $product['stock'] : 0) ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
          <select name="category_id" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">No Category</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= h($c['id']) ?>" <?= $product && $product['category_id'] === $c['id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
          <input type="file" name="image" accept="image/*" class="w-full border rounded-lg p-2.5">
          <?php if ($product && $product['image']): ?><input type="hidden" name="existing_image" value="<?= h($product['image']) ?>"><?php endif; ?>
        </div>
        <div class="flex items-center space-x-6 pt-6">
          <label class="flex items-center">
            <input type="checkbox" name="featured" value="1" <?= $product && $product['featured'] ? 'checked' : '' ?> class="mr-2">
            <span class="text-sm">Featured Product</span>
          </label>
          <label class="flex items-center">
            <input type="checkbox" name="prescription_required" value="1" <?= $product && $product['prescription_required'] ? 'checked' : '' ?> class="mr-2">
            <span class="text-sm">Prescription Required</span>
          </label>
        </div>
      </div>
      <div class="mt-6 flex space-x-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition"><i class="fas fa-save mr-1"></i>Save Product</button>
        <a href="/admin/products" class="border px-6 py-2.5 rounded-lg hover:bg-gray-50 transition">Cancel</a>
      </div>
    </form>
  </div>
</div>
