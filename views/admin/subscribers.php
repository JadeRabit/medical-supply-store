<div class="p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Newsletter Subscribers</h1>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Email</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Subscribed</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php if (count($subscribers) === 0): ?>
          <tr><td colspan="2" class="px-6 py-12 text-center text-gray-500">No subscribers yet</td></tr>
        <?php else: ?>
          <?php foreach ($subscribers as $s): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm"><?= h($s['email']) ?></td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= h(date('M j, Y', strtotime($s['subscribed_at']))) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
