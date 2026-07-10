<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Orders</h1>
    <div class="flex space-x-2">
      <a href="/admin/orders" class="px-3 py-1.5 rounded-lg text-sm <?= !$currentStatus ? 'bg-blue-600 text-white' : 'border hover:bg-gray-50' ?>">All</a>
      <a href="/admin/orders?status=pending" class="px-3 py-1.5 rounded-lg text-sm <?= $currentStatus === 'pending' ? 'bg-yellow-500 text-white' : 'border hover:bg-gray-50' ?>">Pending</a>
      <a href="/admin/orders?status=processing" class="px-3 py-1.5 rounded-lg text-sm <?= $currentStatus === 'processing' ? 'bg-blue-600 text-white' : 'border hover:bg-gray-50' ?>">Processing</a>
      <a href="/admin/orders?status=shipped" class="px-3 py-1.5 rounded-lg text-sm <?= $currentStatus === 'shipped' ? 'bg-blue-600 text-white' : 'border hover:bg-gray-50' ?>">Shipped</a>
      <a href="/admin/orders?status=delivered" class="px-3 py-1.5 rounded-lg text-sm <?= $currentStatus === 'delivered' ? 'bg-green-600 text-white' : 'border hover:bg-gray-50' ?>">Delivered</a>
      <a href="/admin/orders?status=cancelled" class="px-3 py-1.5 rounded-lg text-sm <?= $currentStatus === 'cancelled' ? 'bg-red-600 text-white' : 'border hover:bg-gray-50' ?>">Cancelled</a>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Order #</th>
          <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Customer</th>
          <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Total</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Payment</th>
          <th class="text-center px-6 py-3 text-sm font-medium text-gray-500">Status</th>
          <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Date</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php foreach ($orders as $o): ?>
          <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.location='/admin/orders/<?= h($o['id']) ?>'">
            <td class="px-6 py-4 font-medium">#<?= h($o['order_number']) ?></td>
            <td class="px-6 py-4 text-sm text-gray-600"><?= h($o['user_name']) ?></td>
            <td class="px-6 py-4 text-right font-medium">$<?= h(number_format($o['total'], 2)) ?></td>
            <td class="px-6 py-4 text-center text-xs">
              <div><?= h($o['payment_method'] ?? '-') ?></div>
              <span class="<?= $o['payment_status'] === 'paid' ? 'text-green-600' : ($o['payment_status'] === 'refunded' ? 'text-red-600' : 'text-yellow-600') ?>"><?= h($o['payment_status'] ?? 'unpaid') ?></span>
            </td>
            <td class="px-6 py-4 text-center">
              <span class="text-xs px-2 py-1 rounded-full <?= $o['status'] === 'delivered' ? 'bg-green-100 text-green-700' : ($o['status'] === 'shipped' ? 'bg-blue-100 text-blue-700' : ($o['status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')) ?>"><?= h($o['status']) ?></span>
            </td>
            <td class="px-6 py-4 text-right text-sm text-gray-500"><?= h(date('M j, Y', strtotime($o['created_at']))) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
