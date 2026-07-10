<?php if (isset($stockErrors) && $stockErrors && count($stockErrors) > 0): ?>
  <?php foreach ($stockErrors as $e): ?>
    <div class="max-w-7xl mx-auto px-4 pt-4"><div class="bg-yellow-50 border-2 border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl text-sm flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i><?= h($e['msg']) ?></div></div>
  <?php endforeach; ?>
<?php endif; ?>
<?php if (isset($error) && $error): ?>
  <div class="max-w-7xl mx-auto px-4 pt-4"><div class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2"><i class="fas fa-exclamation-circle"></i><?= h($error) ?></div></div>
<?php endif; ?>
<div class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-3xl font-bold text-gray-800 mb-8">Shopping Cart</h1>
  <?php if (!$items || count($items) === 0): ?>
    <div class="text-center py-16">
      <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
      <h2 class="text-xl font-semibold text-gray-600">Your cart is empty</h2>
      <p class="text-gray-400 mt-2">Browse our medical supplies and add items to your cart.</p>
      <a href="/products" class="inline-block mt-6 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">Shop Now</a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2 space-y-4">
        <?php foreach ($items as $item): ?>
          <div class="bg-white border rounded-xl p-4 flex items-center space-x-4">
            <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
              <?php if ($item['image']): ?>
                <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <i class="fas fa-box text-3xl text-gray-300"></i>
              <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
              <a href="/products/<?= h($item['slug']) ?>" class="font-semibold text-gray-800 hover:text-blue-600"><?= h($item['name']) ?></a>
              <p class="text-blue-600 font-bold mt-1">$<?= h(number_format($item['price'], 2)) ?></p>
              <div class="flex items-center gap-1 mt-1">
                <?php $stockPct = min($item['stock'] / 50 * 100, 100); ?>
                <div class="w-16 h-1.5 bg-gray-200 rounded-full overflow-hidden"><div class="h-full rounded-full <?= $item['stock'] > 10 ? 'bg-green-500' : ($item['stock'] > 0 ? 'bg-orange-500' : 'bg-red-500') ?>" style="width:<?= h($stockPct) ?>%"></div></div>
                <span class="text-xs <?= $item['stock'] > 10 ? 'text-green-600' : ($item['stock'] > 0 ? 'text-orange-600' : 'text-red-600') ?>"><?= h($item['stock']) ?> left</span>
              </div>
            </div>
            <form action="/cart/update" method="POST" class="flex items-center">
              <input type="hidden" name="id" value="<?= h($item['id']) ?>">
              <button type="button" onclick="var i=this.parentNode.querySelector('input[type=number]');if(parseInt(i.value)>1){i.value=parseInt(i.value)-1;i.form.submit()}" class="px-2 py-1 border rounded-l hover:bg-gray-100">-</button>
              <input type="number" name="qty" value="<?= h($item['qty']) ?>" min="1" max="<?= h($item['stock']) ?>" class="w-14 text-center border-t border-b py-1" onchange="this.form.submit()">
              <button type="button" onclick="var i=this.parentNode.querySelector('input[type=number]');if(parseInt(i.value) < parseInt(i.max)){i.value=parseInt(i.value)+1;i.form.submit()}" class="px-2 py-1 border rounded-r hover:bg-gray-100">+</button>
            </form>
            <div class="text-right flex-shrink-0">
              <p class="font-bold text-gray-800">$<?= h(number_format($item['price'] * $item['qty'], 2)) ?></p>
              <form action="/cart/remove/<?= h($item['id']) ?>" method="POST">
                <button type="submit" class="text-red-500 text-sm hover:text-red-700 mt-1"><i class="fas fa-trash mr-1"></i>Remove</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="bg-white border rounded-xl p-6 h-fit">
        <h3 class="font-semibold text-gray-800 text-lg mb-4">Order Summary</h3>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between"><span class="text-gray-600">Subtotal</span><span class="font-semibold">$<?= h(number_format($subtotal, 2)) ?></span></div>
          <div class="flex justify-between"><span class="text-gray-600">Shipping</span><span class="font-semibold"><?= $shipping === 0 ? 'FREE' : '$' . number_format($shipping, 2) ?></span></div>
          <div id="coupon-section">
            <div class="flex space-x-2 mt-2">
              <input type="text" id="coupon-code" placeholder="Coupon code" class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
              <button type="button" onclick="applyCoupon()" class="bg-gray-100 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-200 transition text-sm font-medium">Apply</button>
            </div>
            <div id="coupon-msg" class="mt-2 text-xs hidden"></div>
            <div id="discount-row" class="hidden flex justify-between mt-2"><span class="text-gray-600">Discount</span><span class="font-semibold text-green-600" id="discount-amount">-$0.00</span></div>
            <input type="hidden" id="applied-coupon" value="">
          </div>
          <hr>
          <div class="flex justify-between text-lg"><span class="font-semibold">Total</span><span class="font-bold text-blue-600">$<span id="total-amount"><?= h(number_format($total, 2)) ?></span></span></div>
        </div>
        <a href="/cart/checkout" class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition mt-6">Proceed to Checkout</a>
        <a href="/products" class="block text-center text-blue-600 hover:text-blue-700 mt-3 text-sm">Continue Shopping</a>
      </div>
    </div>
  <?php endif; ?>
</div>
<script>
  let appliedDiscount = 0;
  async function applyCoupon() {
    const code = document.getElementById('coupon-code').value.trim();
    const msg = document.getElementById('coupon-msg');
    if (!code) return;

    try {
      const res = await fetch('/api/coupon/validate', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ code, subtotal: <?= $subtotal ?> })
      });
      const data = await res.json();
      if (data.valid) {
        appliedDiscount = data.discount;
        document.getElementById('discount-amount').textContent = '-$' + appliedDiscount.toFixed(2);
        document.getElementById('discount-row').classList.remove('hidden');
        document.getElementById('applied-coupon').value = data.code;
        const newTotal = Math.max(0, <?= $total ?> - appliedDiscount);
        document.getElementById('total-amount').textContent = newTotal.toFixed(2);
        msg.className = 'mt-2 text-xs text-green-600';
        msg.textContent = 'Coupon applied! You saved $' + appliedDiscount.toFixed(2);
        document.getElementById('coupon-code').disabled = true;
      } else {
        msg.className = 'mt-2 text-xs text-red-600';
        msg.textContent = data.error || 'Invalid coupon';
      }
    } catch (e) {
      msg.className = 'mt-2 text-xs text-red-600';
      msg.textContent = 'Error validating coupon';
    }
    msg.classList.remove('hidden');
  }
</script>
