<div class="max-w-4xl mx-auto px-4 py-8">
  <a href="/account" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-6 font-medium"><i class="fas fa-arrow-left mr-2"></i>Back to Account</a>

  <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Order #<?= h($order['order_number']) ?></h1>
          <p class="text-gray-500 mt-1">Placed on <?= date('F j, Y \a\t g:i A', strtotime($order['created_at'])) ?></p>
        </div>
        <span class="px-3 py-1 text-sm font-medium rounded-full self-start
          <?php
            $statusClass = 'bg-yellow-100 text-yellow-700';
            if ($order['status'] === 'delivered') $statusClass = 'bg-green-100 text-green-700';
            elseif ($order['status'] === 'shipped') $statusClass = 'bg-blue-100 text-blue-700';
            elseif ($order['status'] === 'processing') $statusClass = 'bg-purple-100 text-purple-700';
            elseif ($order['status'] === 'cancelled') $statusClass = 'bg-red-100 text-red-700';
          ?><?= $statusClass ?>"><?= h($order['status']) ?></span>
      </div>
    </div>

    <div class="p-6 border-b border-gray-100">
      <h3 class="font-semibold text-gray-900 mb-4">Order Status</h3>
      <div class="flex items-center space-x-2">
        <?php $steps = ['pending', 'processing', 'shipped', 'delivered']; ?>
        <?php $currentIdx = array_search($order['status'], $steps); ?>
        <?php foreach ($steps as $i => $s): ?>
          <div class="flex items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium
              <?= $i <= $currentIdx ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400' ?>">
              <?php if ($i < $currentIdx): ?><i class="fas fa-check"></i><?php else: ?><?= $i + 1 ?><?php endif; ?>
            </div>
            <span class="text-xs ml-1.5 <?= $i <= $currentIdx ? 'text-blue-600 font-medium' : 'text-gray-400' ?>"><?= ucfirst($s) ?></span>
            <?php if ($i < count($steps) - 1): ?>
              <div class="w-12 h-0.5 mx-2 <?= $i < $currentIdx ? 'bg-blue-600' : 'bg-gray-200' ?>"></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="p-6 border-b border-gray-100">
      <h3 class="font-semibold text-gray-900 mb-4">Items</h3>
      <div class="space-y-3">
        <?php foreach ($items as $item): ?>
          <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden">
                <?php if ($item['image']): ?>
                  <img src="<?= h($item['image']) ?>" alt="<?= h($item['product_name']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <i class="fas fa-box"></i>
                <?php endif; ?>
              </div>
              <div>
                <p class="font-medium text-gray-900"><?= h($item['product_name']) ?></p>
                <p class="text-sm text-gray-500">Qty: <?= h($item['quantity']) ?> x $<?= number_format($item['price'], 2) ?></p>
                <?php $itemLots = array_filter($lots, fn($l) => $l['order_item_id'] == $item['id']); if (count($itemLots) > 0): ?>
                  <p class="text-xs text-gray-400 mt-0.5">Lot: <?= h(implode(', ', array_map(fn($l) => $l['lot_number'], $itemLots))) ?></p>
                <?php endif; ?>
              </div>
            </div>
            <p class="font-semibold text-gray-900">$<?= number_format($item['total'], 2) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($trackingEvents && count($trackingEvents) > 0): ?>
    <div class="p-6 border-b border-gray-100">
      <h3 class="font-semibold text-gray-900 mb-4">Tracking</h3>
      <div class="space-y-4">
        <?php foreach ($trackingEvents as $e): ?>
          <div class="flex items-start space-x-3">
            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
              <?= $e['status'] === 'delivered' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' ?>">
              <i class="fas fa-check text-sm"></i>
            </div>
            <div>
              <p class="font-medium text-gray-900 capitalize"><?= h(str_replace('_', ' ', $e['status'])) ?></p>
              <p class="text-xs text-gray-500"><?= date('M j, Y g:i A', strtotime($e['event_date'])) ?></p>
              <?php if ($e['carrier']): ?><p class="text-xs text-gray-500"><?= h($e['carrier']) ?>: <?= h($e['tracking_number']) ?></p><?php endif; ?>
              <?php if ($e['location']): ?><p class="text-xs text-gray-500"><?= h($e['location']) ?></p><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="p-6">
      <div class="max-w-xs ml-auto space-y-2">
        <div class="flex justify-between text-sm"><span class="text-gray-500">Subtotal</span><span class="text-gray-900">$<?= number_format($order['subtotal'], 2) ?></span></div>
        <div class="flex justify-between text-sm"><span class="text-gray-500">Shipping</span><span class="text-gray-900"><?= $order['shipping'] == 0 ? 'Free' : '$' . number_format($order['shipping'], 2) ?></span></div>
        <?php if ($order['tax'] > 0): ?>
          <div class="flex justify-between text-sm"><span class="text-gray-500">Tax</span><span class="text-gray-900">$<?= number_format($order['tax'], 2) ?></span></div>
        <?php endif; ?>
        <div class="flex justify-between font-bold text-lg pt-2 border-t border-gray-100"><span>Total</span><span class="text-blue-600">$<?= number_format($order['total'], 2) ?></span></div>
      </div>
      <div class="mt-4 text-sm text-gray-500">
        <p><span class="font-medium">Payment:</span> <?= h($order['payment_method'] ?? 'COD') ?> (<?= h($order['payment_status']) ?>)</p>
        <?php if ($order['shipping_address']): ?><p class="mt-1"><span class="font-medium">Shipping to:</span> <?= h($order['shipping_address']) ?></p><?php endif; ?>
      </div>
    </div>
  </div>
</div>
