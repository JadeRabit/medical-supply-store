<div class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>
  <?php if ($error): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6"><?= h($error) ?></div><?php endif; ?>
  <form action="/cart/checkout" method="POST" id="checkout-form" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white border rounded-xl p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-4">Shipping Information</h3>
        <div class="grid grid-cols-1 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" value="<?= h($user['name']) ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" value="<?= h($user['email']) ?>" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Shipping Address *</label>
            <textarea name="shipping_address" rows="3" required class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Street, City, State, ZIP Code"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Order Notes (Optional)</label>
            <textarea name="notes" rows="2" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Special instructions..."></textarea>
          </div>
        </div>
      </div>

      <div class="bg-white border rounded-xl p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-4">Payment Method</h3>
        <div class="space-y-3">
          <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
            <input type="radio" name="payment_method" value="cod" checked onchange="togglePayment(this.value)" class="mr-3">
            <div><span class="font-medium">Cash on Delivery</span><p class="text-sm text-gray-500">Pay when you receive your order</p></div>
          </label>
          <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
            <input type="radio" name="payment_method" value="card" onchange="togglePayment(this.value)" class="mr-3">
            <div><span class="font-medium">Credit / Debit Card</span><p class="text-sm text-gray-500">Visa, Mastercard, and more</p></div>
          </label>
          <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
            <input type="radio" name="payment_method" value="paypal" onchange="togglePayment(this.value)" class="mr-3">
            <div><span class="font-medium">PayPal</span><p class="text-sm text-gray-500">Pay with your PayPal account</p></div>
          </label>
        </div>

        <div id="card-form" class="hidden mt-6 p-4 bg-gray-50 border rounded-lg">
          <h4 class="font-semibold text-gray-700 mb-4">Card Details</h4>
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name</label>
              <input type="text" id="card-name" name="card_name" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="John Doe">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Card Number</label>
              <div class="relative">
                <input type="text" id="card-number" name="card_number" maxlength="19" class="w-full border rounded-lg p-2.5 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="1234 5678 9012 3456" oninput="formatCardNumber(this)">
                <span id="card-icon" class="absolute left-3 top-1/2 -translate-y-1/2 text-lg"></span>
              </div>
              <p id="card-type-label" class="text-xs text-gray-500 mt-1"></p>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                <input type="text" id="card-expiry" name="card_expiry" maxlength="5" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="MM/YY" oninput="formatExpiry(this)">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CVV</label>
                <input type="text" id="card-cvv" name="card_cvv" maxlength="4" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="123" oninput="this.value=this.value.replace(/\D/g,'')">
              </div>
            </div>
          </div>
        </div>

        <div id="paypal-form" class="hidden mt-6 p-4 bg-gray-50 border rounded-lg">
          <h4 class="font-semibold text-gray-700 mb-4">PayPal Payment</h4>
          <div class="flex items-center space-x-2 mb-4">
            <span class="text-2xl font-bold text-blue-500" style="font-style:italic;">Pay</span><span class="text-2xl font-bold text-blue-700" style="font-style:italic;">Pal</span>
          </div>
          <p class="text-sm text-gray-600 mb-3">You will be redirected to PayPal to complete your payment after placing the order.</p>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">PayPal Email</label>
            <input type="email" id="paypal-email" name="paypal_email" class="w-full border rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="your@email.com">
          </div>
        </div>
      </div>
    </div>

    <div class="bg-white border rounded-xl p-6 h-fit">
      <h3 class="font-semibold text-gray-800 text-lg mb-4">Order Summary</h3>
      <div class="space-y-3 max-h-64 overflow-y-auto mb-4">
        <?php foreach ($items as $item): ?>
          <div class="flex justify-between text-sm">
            <span><?= h($item['name']) ?> x<?= h($item['qty']) ?></span>
            <span class="font-medium">$<?= h(number_format($item['price'] * $item['qty'], 2)) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <hr class="mb-3">
      <div class="space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-gray-600">Subtotal</span><span>$<?= h(number_format($subtotal, 2)) ?></span></div>
        <div class="flex justify-between"><span class="text-gray-600">Shipping</span><span><?= $shipping === 0 ? 'FREE' : '$' . number_format($shipping, 2) ?></span></div>
        <?php if (isset($tax) && $tax > 0): ?><div class="flex justify-between"><span class="text-gray-600">Tax</span><span>$<?= h(number_format($tax, 2)) ?></span></div><?php endif; ?>
        <div id="checkout-discount" class="hidden flex justify-between text-green-600"><span>Discount</span><span id="checkout-discount-amount">-$0.00</span></div>
        <hr>
        <div class="flex justify-between text-lg"><span class="font-semibold">Total</span><span class="font-bold text-blue-600">$<span id="checkout-total"><?= h(number_format($total, 2)) ?></span></span></div>
      </div>
      <input type="hidden" name="coupon_code" id="checkout-coupon" value="">
      <button type="submit" id="place-order-btn" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition mt-6">Place Order</button>
    </div>
  </form>
</div>

<script>
function togglePayment(value) {
  document.getElementById('card-form').classList.toggle('hidden', value !== 'card');
  document.getElementById('paypal-form').classList.toggle('hidden', value !== 'paypal');
}

function formatCardNumber(input) {
  let val = input.value.replace(/\D/g, '').slice(0, 16);
  let formatted = val.replace(/(.{4})/g, '$1 ').trim();
  input.value = formatted;
  detectCard(val);
}

function detectCard(num) {
  const icon = document.getElementById('card-icon');
  const label = document.getElementById('card-type-label');
  if (!num) { icon.textContent = ''; label.textContent = ''; return; }
  if (num.startsWith('4')) {
    icon.textContent = '💳';
    label.textContent = 'Visa';
    label.className = 'text-xs text-blue-600 font-semibold mt-1';
  } else if (num.startsWith('5')) {
    icon.textContent = '💳';
    label.textContent = 'Mastercard';
    label.className = 'text-xs text-orange-600 font-semibold mt-1';
  } else if (num.startsWith('3')) {
    icon.textContent = '💳';
    label.textContent = 'American Express';
    label.className = 'text-xs text-green-600 font-semibold mt-1';
  } else {
    icon.textContent = '💳';
    label.textContent = 'Unknown Card';
    label.className = 'text-xs text-gray-500 mt-1';
  }
}

function formatExpiry(input) {
  let val = input.value.replace(/\D/g, '').slice(0, 4);
  if (val.length >= 2) val = val.slice(0, 2) + '/' + val.slice(2);
  input.value = val;
}

function luhnCheck(num) {
  let sum = 0, alt = false;
  for (let i = num.length - 1; i >= 0; i--) {
    let d = parseInt(num[i], 10);
    if (alt) { d *= 2; if (d > 9) d -= 9; }
    sum += d; alt = !alt;
  }
  return sum % 10 === 0;
}

document.getElementById('checkout-form').addEventListener('submit', function(e) {
  const method = document.querySelector('input[name="payment_method"]:checked').value;
  if (method === 'card') {
    const num = document.getElementById('card-number').value.replace(/\s/g, '');
    const name = document.getElementById('card-name').value.trim();
    const expiry = document.getElementById('card-expiry').value.trim();
    const cvv = document.getElementById('card-cvv').value.trim();
    if (!name) { e.preventDefault(); alert('Please enter the cardholder name'); return; }
    if (num.length !== 16 || !/^\d+$/.test(num)) { e.preventDefault(); alert('Please enter a valid 16-digit card number'); return; }
    if (!luhnCheck(num)) { e.preventDefault(); alert('Invalid card number'); return; }
    if (!/^\d{2}\/\d{2}$/.test(expiry)) { e.preventDefault(); alert('Please enter a valid expiry date (MM/YY)'); return; }
    if (cvv.length < 3) { e.preventDefault(); alert('Please enter a valid CVV'); return; }
  } else if (method === 'paypal') {
    const email = document.getElementById('paypal-email').value.trim();
    if (!email) { e.preventDefault(); alert('Please enter your PayPal email address'); return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { e.preventDefault(); alert('Please enter a valid email address'); return; }
    document.getElementById('place-order-btn').disabled = true;
    document.getElementById('place-order-btn').textContent = 'Redirecting to PayPal...';
    return;
  }
});
</script>
