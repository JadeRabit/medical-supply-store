<div class="p-6">
  <a href="/admin/orders" class="text-blue-600 hover:text-blue-700 text-sm mb-4 inline-block"><i class="fas fa-arrow-left mr-1"></i>Back to Orders</a>
  <h1 class="text-2xl font-bold text-gray-800 mb-6">Order #<?= h($order['order_number']) ?></h1>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Order Items</h2>
        <table class="w-full">
          <thead><tr class="text-left text-sm text-gray-500"><th class="pb-2">Product</th><th class="pb-2 text-right">Price</th><th class="pb-2 text-center">Qty</th><th class="pb-2 text-right">Total</th></tr></thead>
          <tbody class="divide-y">
            <?php foreach ($items as $item): ?>
              <tr><td class="py-3"><?= h($item['product_name']) ?></td><td class="py-3 text-right">$<?= h(number_format($item['price'], 2)) ?></td><td class="py-3 text-center"><?= h($item['quantity']) ?></td><td class="py-3 text-right font-medium">$<?= h(number_format($item['total'], 2)) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr><td colspan="3" class="pt-3 text-right font-semibold">Subtotal</td><td class="pt-3 text-right">$<?= h(number_format($order['subtotal'], 2)) ?></td></tr>
            <tr><td colspan="3" class="text-right">Shipping</td><td class="text-right">$<?= h(number_format($order['shipping'], 2)) ?></td></tr>
            <tr><td colspan="3" class="text-right font-bold">Total</td><td class="text-right font-bold text-blue-600">$<?= h(number_format($order['total'], 2)) ?></td></tr>
          </tfoot>
        </table>
      </div>
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Shipping Address</h2>
        <p class="text-gray-600"><?= h($order['shipping_address']) ?></p>
        <?php if ($order['notes']): ?><div class="mt-4"><h3 class="font-medium text-sm text-gray-700">Notes:</h3><p class="text-gray-600 text-sm"><?= h($order['notes']) ?></p></div><?php endif; ?>
      </div>
    </div>
    <div class="space-y-6">
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Customer</h2>
        <p class="font-medium"><?= h($order['user_name']) ?></p>
        <p class="text-sm text-gray-500"><?= h($order['email']) ?></p>
        <?php if ($order['phone']): ?><p class="text-sm text-gray-500"><?= h($order['phone']) ?></p><?php endif; ?>
      </div>
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Payment</h2>
        <div class="text-sm space-y-2">
          <div class="flex justify-between"><span class="text-gray-500">Method</span><span><?= h($order['payment_method'] ?? '-') ?></span></div>
          <div class="flex justify-between"><span class="text-gray-500">Status</span><span class="<?= $order['payment_status'] === 'paid' ? 'text-green-600 font-medium' : ($order['payment_status'] === 'refunded' ? 'text-red-600 font-medium' : 'text-yellow-600 font-medium') ?>"><?= h($order['payment_status'] ?? 'unpaid') ?></span></div>
          <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>$<?= h(number_format($order['subtotal'], 2)) ?></span></div>
          <div class="flex justify-between"><span class="text-gray-500">Shipping</span><span>$<?= h(number_format($order['shipping'], 2)) ?></span></div>
          <?php if ($order['tax'] > 0): ?><div class="flex justify-between"><span class="text-gray-500">Tax</span><span>$<?= h(number_format($order['tax'], 2)) ?></span></div><?php endif; ?>
          <div class="flex justify-between font-bold border-t pt-2 mt-2"><span>Total</span><span class="text-blue-600">$<?= h(number_format($order['total'], 2)) ?></span></div>
        </div>
      </div>
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Update Status</h2>
        <?php if ($order['status'] === 'pending'): ?>
          <div class="grid grid-cols-2 gap-3 mb-4">
            <form action="/admin/orders/status/<?= h($order['id']) ?>" method="POST" onsubmit="return confirm('Approve this order?')">
              <input type="hidden" name="status" value="processing">
              <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition text-sm font-semibold"><i class="fas fa-check mr-1"></i>Approve</button>
            </form>
            <form action="/admin/orders/status/<?= h($order['id']) ?>" method="POST" onsubmit="return confirm('Reject this order?')">
              <input type="hidden" name="status" value="cancelled">
              <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition text-sm font-semibold"><i class="fas fa-times mr-1"></i>Reject</button>
            </form>
          </div>
        <?php endif; ?>
        <form action="/admin/orders/status/<?= h($order['id']) ?>" method="POST">
          <select name="status" class="w-full border rounded-lg p-2.5 mb-3">
            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
            <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
            <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
          </select>
          <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm">Update</button>
        </form>
      </div>

      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Add Tracking</h2>
        <form action="/admin/orders/<?= h($order['id']) ?>/tracking" method="POST" class="space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs text-gray-500 mb-1">Carrier</label><input type="text" name="carrier" placeholder="UPS, FedEx, USPS" class="w-full border rounded-lg p-2 text-sm"></div>
            <div><label class="block text-xs text-gray-500 mb-1">Tracking #</label><input type="text" name="tracking_number" class="w-full border rounded-lg p-2 text-sm"></div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs text-gray-500 mb-1">Status</label><select name="status" class="w-full border rounded-lg p-2 text-sm"><option value="picked_up">Picked Up</option><option value="in_transit">In Transit</option><option value="out_for_delivery">Out for Delivery</option><option value="delivered">Delivered</option></select></div>
            <div><label class="block text-xs text-gray-500 mb-1">ETA</label><input type="date" name="eta" class="w-full border rounded-lg p-2 text-sm"></div>
          </div>
          <div><label class="block text-xs text-gray-500 mb-1">Location</label><input type="text" name="location" placeholder="City, State" class="w-full border rounded-lg p-2 text-sm"></div>
          <div><label class="block text-xs text-gray-500 mb-1">Description</label><input type="text" name="description" placeholder="Package arrived at facility" class="w-full border rounded-lg p-2 text-sm"></div>
          <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm"><i class="fas fa-truck mr-1"></i>Add Tracking Event</button>
        </form>
      </div>

      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Tracking Events</h2>
        <?php if ($trackingEvents && count($trackingEvents) > 0): ?>
          <div class="space-y-3 text-sm">
            <?php foreach ($trackingEvents as $e): ?>
              <div class="flex items-start space-x-3">
                <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                  <?= $e['status'] === 'delivered' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' ?>">
                  <i class="fas fa-check text-xs"></i>
                </div>
                <div>
                  <p class="font-medium"><?= h(str_replace('_', ' ', $e['status'])) ?></p>
                  <p class="text-xs text-gray-500"><?= h(date('M j, Y g:i A', strtotime($e['event_date']))) ?></p>
                  <?php if ($e['carrier']): ?><p class="text-xs text-gray-500"><?= h($e['carrier']) ?>: <?= h($e['tracking_number']) ?></p><?php endif; ?>
                  <?php if ($e['location']): ?><p class="text-xs text-gray-500"><?= h($e['location']) ?></p><?php endif; ?>
                  <?php if ($e['description']): ?><p class="text-xs text-gray-400"><?= h($e['description']) ?></p><?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-sm text-gray-400">No tracking events yet.</p>
        <?php endif; ?>
      </div>
      <div class="bg-white rounded-xl shadow-sm border p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Timeline</h2>
        <div class="space-y-3 text-sm">
          <div class="flex items-center text-green-600"><i class="fas fa-check-circle mr-2"></i>Order placed - <?= h(date('M j, Y g:i A', strtotime($order['created_at']))) ?></div>
          <?php if ($order['status'] !== 'pending'): ?><div class="flex items-center text-blue-600"><i class="fas fa-check-circle mr-2"></i>Status: <?= h($order['status']) ?></div><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
