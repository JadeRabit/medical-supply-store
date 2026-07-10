<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Users</h1>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Name</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Email</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Role</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Joined</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php foreach ($users as $u): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4"><div class="flex items-center space-x-3"><div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-medium"><?= h(strtoupper($u['name'][0])) ?></div><span><?= h($u['name']) ?></span></div></td>
            <td class="px-6 py-4 text-sm text-gray-600"><?= h($u['email']) ?></td>
            <td class="px-6 py-4">
              <span class="text-xs px-2 py-1 rounded-full <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' ?>"><?= h($u['role']) ?></span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-500"><?= h(date('M j, Y', strtotime($u['created_at']))) ?></td>
            <td class="px-6 py-4 text-center">
              <?php if ($u['role'] !== 'admin'): ?>
                <form action="/admin/users/delete/<?= h($u['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                  <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                </form>
              <?php else: ?>
                <span class="text-gray-400">-</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
