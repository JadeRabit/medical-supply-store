<div class="p-6">
  <div class="mb-6">
    <a href="/admin/banners" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-arrow-left mr-1"></i>Back to Banners</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2"><?= h($title) ?></h1>
  </div>
  <?php if (isset($error) && $error): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?= h($error) ?></div><?php endif; ?>
  <div class="bg-white rounded-xl shadow-sm border p-6 max-w-2xl">
    <?php $isEdit = isset($banner) && $banner; ?>
    <form action="<?= $isEdit ? '/admin/banners/edit/' . $banner['id'] : '/admin/banners/add' ?>" method="POST" enctype="multipart/form-data">
      <div class="grid grid-cols-1 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
          <input type="text" name="title" value="<?= h($isEdit ? $banner['title'] : '') ?>" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
          <input type="text" name="subtitle" value="<?= h($isEdit ? ($banner['subtitle'] ?? '') : '') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Link URL</label>
          <input type="text" name="link" value="<?= h($isEdit ? ($banner['link'] ?? '') : '') ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="/products?category=diagnostic">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
          <input type="file" name="image" accept="image/*" class="w-full border rounded-lg p-2.5">
          <?php if ($isEdit && $banner['image']): ?><p class="text-xs text-gray-400 mt-1">Current: <?= h($banner['image']) ?></p><?php endif; ?>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Background Gradient</label>
          <select name="bg_color" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="from-blue-600 to-blue-800" <?= $isEdit && $banner['bg_color'] === 'from-blue-600 to-blue-800' ? 'selected' : '' ?>>Blue</option>
            <option value="from-green-600 to-green-800" <?= $isEdit && $banner['bg_color'] === 'from-green-600 to-green-800' ? 'selected' : '' ?>>Green</option>
            <option value="from-purple-600 to-purple-800" <?= $isEdit && $banner['bg_color'] === 'from-purple-600 to-purple-800' ? 'selected' : '' ?>>Purple</option>
            <option value="from-red-600 to-red-800" <?= $isEdit && $banner['bg_color'] === 'from-red-600 to-red-800' ? 'selected' : '' ?>>Red</option>
            <option value="from-orange-600 to-orange-800" <?= $isEdit && $banner['bg_color'] === 'from-orange-600 to-orange-800' ? 'selected' : '' ?>>Orange</option>
            <option value="from-indigo-600 to-indigo-800" <?= $isEdit && $banner['bg_color'] === 'from-indigo-600 to-indigo-800' ? 'selected' : '' ?>>Indigo</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
          <input type="number" name="sort_order" value="<?= h($isEdit ? $banner['sort_order'] : 0) ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex items-center space-x-6">
          <label class="flex items-center">
            <input type="checkbox" name="is_active" value="1" <?= !$isEdit || $banner['is_active'] ? 'checked' : '' ?> class="mr-2">
            <span class="text-sm">Active</span>
          </label>
        </div>
      </div>
      <div class="mt-6 flex space-x-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition"><i class="fas fa-save mr-1"></i><?= $isEdit ? 'Update' : 'Save' ?> Banner</button>
        <a href="/admin/banners" class="border px-6 py-2.5 rounded-lg hover:bg-gray-50 transition">Cancel</a>
      </div>
    </form>
  </div>
</div>
