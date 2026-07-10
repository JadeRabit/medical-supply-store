<div class="p-6">
  <div class="mb-6">
    <a href="/admin/categories" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-arrow-left mr-1"></i>Back to Categories</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2"><?= $category ? 'Edit' : 'Add' ?> Category</h1>
  </div>
  <?php if (isset($error) && $error): ?>
    <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm"><i class="fas fa-exclamation-circle mr-1"></i><?= h($error) ?></div>
  <?php endif; ?>
  <div class="bg-white rounded-xl shadow-sm border p-6 max-w-xl">
    <form method="POST" action="<?= $category ? '/admin/categories/edit/' . $category['id'] : '/admin/categories/add' ?>">
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
        <input type="text" name="name" value="<?= h($category ? $category['name'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
        <input type="text" name="slug" value="<?= h($category ? $category['slug'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"><?= h($category ? ($category['description'] ?? '') : '') ?></textarea>
      </div>
      <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-save mr-1"></i><?= $category ? 'Update' : 'Create' ?> Category</button>
    </form>
  </div>
</div>
