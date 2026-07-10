<div class="max-w-7xl mx-auto px-4 py-8">
  <?php if ($successMsg): ?><div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6"><i class="fas fa-check-circle mr-2"></i><?= h($successMsg) ?></div><?php endif; ?>
  <?php if ($errorMsg): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6"><i class="fas fa-exclamation-circle mr-2"></i><?= h($errorMsg) ?></div><?php endif; ?>

  <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Welcome back, <?= h($user['name']) ?></h1>
      <p class="text-gray-500 mt-1">Manage your account, orders, and preferences.</p>
    </div>
    <a href="/auth/logout" class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
  </div>

  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Orders</p><p class="text-2xl font-bold text-gray-900 mt-1"><?= h($orderCount) ?></p></div>
        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600"><i class="fas fa-shopping-bag"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Wishlist</p><p class="text-2xl font-bold text-gray-900 mt-1"><?= h($wishlistCount) ?></p></div>
        <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center text-red-600"><i class="fas fa-heart"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Reviews</p><p class="text-2xl font-bold text-gray-900 mt-1"><?= h($reviewCount) ?></p></div>
        <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center text-yellow-600"><i class="fas fa-star"></i></div>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div><p class="text-sm text-gray-500">Addresses</p><p class="text-2xl font-bold text-gray-900 mt-1"><?= h($addressCount) ?></p></div>
        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center text-green-600"><i class="fas fa-map-marker-alt"></i></div>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
      <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex border-b border-gray-100 overflow-x-auto">
          <button onclick="switchTab('profile')" class="tab-btn px-6 py-3.5 text-sm font-medium border-b-2 transition whitespace-nowrap <?= $tab === 'profile' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' ?>" data-tab="profile"><i class="fas fa-user mr-2"></i>Profile</button>
          <button onclick="switchTab('orders')" class="tab-btn px-6 py-3.5 text-sm font-medium border-b-2 transition whitespace-nowrap <?= $tab === 'orders' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' ?>" data-tab="orders"><i class="fas fa-shopping-bag mr-2"></i>Orders</button>
          <button onclick="switchTab('wishlist')" class="tab-btn px-6 py-3.5 text-sm font-medium border-b-2 transition whitespace-nowrap <?= $tab === 'wishlist' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' ?>" data-tab="wishlist"><i class="fas fa-heart mr-2"></i>Wishlist</button>
          <button onclick="switchTab('addresses')" class="tab-btn px-6 py-3.5 text-sm font-medium border-b-2 transition whitespace-nowrap <?= $tab === 'addresses' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' ?>" data-tab="addresses"><i class="fas fa-map-marker-alt mr-2"></i>Addresses</button>
        </div>

        <div class="p-6">
          <div class="tab-content <?= $tab === 'profile' ? '' : 'hidden' ?>" id="tab-profile">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Profile Information</h2>
            <form action="/account" method="POST" class="space-y-5 max-w-lg">
              <input type="hidden" name="_action" value="profile">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="<?= h($user['name']) ?>" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="<?= h($user['email']) ?>" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="<?= h($user['phone'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"><?= h($user['address'] ?? '') ?></textarea>
              </div>
              <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition shadow-lg shadow-blue-500/20"><i class="fas fa-save mr-2"></i>Save Changes</button>
            </form>

            <hr class="my-8">

            <h2 class="text-xl font-semibold text-gray-900 mb-6">Change Password</h2>
            <form action="/account" method="POST" class="space-y-5 max-w-lg">
              <input type="hidden" name="_action" value="password">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                <input type="password" name="current_password" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input type="password" name="new_password" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                <input type="password" name="confirm_password" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
              </div>
              <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-gray-700 to-gray-800 text-white rounded-lg font-medium hover:from-gray-800 hover:to-gray-900 transition shadow-lg"><i class="fas fa-key mr-2"></i>Update Password</button>
            </form>
          </div>

          <div class="tab-content <?= $tab === 'orders' ? '' : 'hidden' ?>" id="tab-orders">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Order History</h2>
            <?php if (count($orders) === 0): ?>
              <p class="text-gray-500 text-center py-12">No orders yet. <a href="/products" class="text-blue-600 font-medium">Start shopping</a></p>
            <?php else: ?>
              <div class="space-y-4">
                <?php foreach ($orders as $order): ?>
                  <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition bg-white">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                      <div class="flex-1">
                        <div class="flex items-center space-x-3">
                          <h3 class="font-semibold text-gray-900">#<?= h($order['order_number']) ?></h3>
                          <span class="px-2.5 py-0.5 text-xs font-medium rounded-full 
                            <?php
                              $statusClass = 'bg-yellow-100 text-yellow-700';
                              if ($order['status'] === 'delivered') $statusClass = 'bg-green-100 text-green-700';
                              elseif ($order['status'] === 'shipped') $statusClass = 'bg-blue-100 text-blue-700';
                              elseif ($order['status'] === 'processing') $statusClass = 'bg-purple-100 text-purple-700';
                              elseif ($order['status'] === 'cancelled') $statusClass = 'bg-red-100 text-red-700';
                            ?><?= $statusClass ?>"><?= h($order['status']) ?></span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1"><?= date('F j, Y', strtotime($order['created_at'])) ?></p>
                      </div>
                      <div class="flex items-center space-x-4">
                        <div class="text-right">
                          <p class="font-bold text-gray-900">$<?= number_format($order['total'], 2) ?></p>
                          <p class="text-xs text-gray-500"><?= h($order['payment_method'] ?? 'COD') ?></p>
                        </div>
                        <a href="/account/orders/<?= $order['id'] ?>" class="px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition font-medium">View</a>
                        <button onclick="reorder(<?= $order['id'] ?>)" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"><i class="fas fa-redo mr-1"></i>Reorder</button>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="tab-content <?= $tab === 'wishlist' ? '' : 'hidden' ?>" id="tab-wishlist">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">My Wishlist</h2>
            <?php if (count($wishlistItems) === 0): ?>
              <p class="text-gray-500 text-center py-12">Your wishlist is empty. <a href="/products" class="text-blue-600 font-medium">Browse products</a></p>
            <?php else: ?>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($wishlistItems as $p): ?>
                  <div class="border border-gray-100 rounded-xl p-4 flex items-center space-x-4 hover:shadow-md transition bg-white group">
                    <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                      <?php if ($p['image']): ?>
                        <img src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>" class="w-full h-full object-cover">
                      <?php else: ?>
                        <i class="fas fa-box text-2xl text-gray-300"></i>
                      <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                      <a href="/products/<?= h($p['slug']) ?>" class="font-medium text-gray-900 hover:text-blue-600 transition line-clamp-1"><?= h($p['name']) ?></a>
                      <p class="text-blue-600 font-bold mt-0.5">$<?= number_format($p['price'], 2) ?></p>
                    </div>
                    <button onclick="addToCart(<?= $p['id'] ?>, 1)" class="px-3 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition opacity-0 group-hover:opacity-100"><i class="fas fa-cart-plus"></i></button>
                    <button onclick="removeWishlist(<?= $p['id'] ?>)" class="text-gray-300 hover:text-red-500 transition"><i class="fas fa-times"></i></button>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="tab-content <?= $tab === 'addresses' ? '' : 'hidden' ?>" id="tab-addresses">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-xl font-semibold text-gray-900">Saved Addresses</h2>
              <button onclick="showAddressForm()" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"><i class="fas fa-plus mr-1"></i>Add Address</button>
            </div>

            <?php if (count($addresses) === 0): ?>
              <p class="text-gray-500 text-center py-12">No addresses saved. Click "Add Address" to add one.</p>
            <?php else: ?>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($addresses as $a): ?>
                  <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition bg-white relative">
                    <?php if ($a['is_default']): ?><span class="absolute top-3 right-3 px-2 py-0.5 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">Default</span><?php endif; ?>
                    <div class="flex items-center space-x-2 mb-2">
                      <i class="fas fa-map-marker-alt text-blue-600"></i>
                      <span class="font-semibold text-gray-900"><?= h($a['label']) ?></span>
                    </div>
                    <p class="text-sm text-gray-600"><?= h($a['street']) ?><br><?= h($a['city']) ?>, <?= h($a['state']) ?> <?= h($a['zip']) ?><br><?= h($a['country']) ?></p>
                    <div class="flex items-center space-x-3 mt-4 pt-3 border-t border-gray-50">
                      <?php if (!$a['is_default']): ?>
                        <form action="/account" method="POST" class="inline">
                          <input type="hidden" name="_action" value="address_default">
                          <input type="hidden" name="id" value="<?= $a['id'] ?>">
                          <button type="submit" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Set as Default</button>
                        </form>
                        <span class="text-gray-200">|</span>
                      <?php endif; ?>
                      <button onclick="editAddress(<?= $a['id'] ?>, '<?= h($a['label'], ENT_QUOTES) ?>', '<?= h($a['street'], ENT_QUOTES) ?>', '<?= h($a['city']) ?>', '<?= h($a['state']) ?>', '<?= h($a['zip']) ?>', '<?= h($a['country']) ?>')" class="text-sm text-gray-500 hover:text-gray-700">Edit</button>
                      <span class="text-gray-200">|</span>
                      <form action="/account" method="POST" class="inline" onsubmit="return confirm('Delete this address?')">
                        <input type="hidden" name="_action" value="address_delete">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit" class="text-sm text-red-500 hover:text-red-600">Delete</button>
                      </form>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div id="address-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
              <div class="bg-white rounded-2xl p-6 w-full max-w-lg mx-4 shadow-xl">
                <div class="flex items-center justify-between mb-6">
                  <h3 class="text-lg font-semibold text-gray-900" id="address-modal-title">Add Address</h3>
                  <button onclick="hideAddressForm()" class="text-gray-400 hover:text-gray-600 text-xl"><i class="fas fa-times"></i></button>
                </div>
                <form method="POST" action="/account" id="address-form" class="space-y-4">
                  <input type="hidden" name="_action" value="address_add">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Label</label>
                    <input type="text" name="label" placeholder="Home, Office, etc." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address *</label>
                    <input type="text" name="street" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                  </div>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                      <input type="text" name="city" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                      <input type="text" name="state" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                  </div>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">ZIP Code *</label>
                      <input type="text" name="zip" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                      <input type="text" name="country" value="US" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                  </div>
                  <button type="submit" class="w-full px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition shadow-lg shadow-blue-500/20"><i class="fas fa-save mr-2"></i>Save Address</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="lg:col-span-1">
      <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 mb-4"><i class="fas fa-bell mr-2 text-blue-600"></i>Recent Activity</h3>
        <?php if (count($activity) === 0): ?>
          <p class="text-gray-400 text-sm text-center py-8">No recent activity</p>
        <?php else: ?>
          <div class="space-y-4">
            <?php foreach ($activity as $a): ?>
              <div class="flex items-start space-x-3">
                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-sm flex-shrink-0 <?= $a['type'] === 'order' ? 'text-blue-600' : ($a['type'] === 'review' ? 'text-yellow-600' : 'text-red-600') ?>">
                  <i class="fas fa-<?= h($a['icon']) ?>"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-gray-700"><?= h($a['text']) ?></p>
                  <p class="text-xs text-gray-400 mt-0.5"><?= date('M j, Y', strtotime($a['date'])) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
  function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.getElementById('tab-' + tab).classList.remove('hidden');
    document.querySelectorAll('.tab-btn').forEach(el => {
      el.classList.remove('border-blue-600', 'text-blue-600');
      el.classList.add('border-transparent', 'text-gray-500');
    });
    const btn = document.querySelector(`.tab-btn[data-tab="${tab}"]`);
    if (btn) {
      btn.classList.remove('border-transparent', 'text-gray-500');
      btn.classList.add('border-blue-600', 'text-blue-600');
    }
  }

  async function reorder(orderId) {
    try {
      const res = await fetch('/api/reorder/' + orderId);
      const data = await res.json();
      if (data.success) {
        if (data.count !== undefined) {
          const badge = document.querySelector('.cart-count');
          if (badge) badge.textContent = data.count;
        }
        if (data.skipped && data.skipped.length > 0) {
          alert('Added to cart. Some items were out of stock: ' + data.skipped.join(', '));
        } else {
          alert('Items added to cart!');
        }
      }
    } catch (e) {
      alert('Error adding items to cart');
    }
  }

  async function removeWishlist(productId) {
    await fetch('/api/wishlist/remove', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ product_id: productId }) });
    location.reload();
  }

  function showAddressForm() {
    document.getElementById('address-modal').classList.remove('hidden');
    document.getElementById('address-modal-title').textContent = 'Add Address';
    document.getElementById('address-form').action = '/account';
    document.getElementById('address-form').querySelector('input[name="label"]').value = '';
    document.getElementById('address-form').querySelector('input[name="street"]').value = '';
    document.getElementById('address-form').querySelector('input[name="city"]').value = '';
    document.getElementById('address-form').querySelector('input[name="state"]').value = '';
    document.getElementById('address-form').querySelector('input[name="zip"]').value = '';
    document.getElementById('address-form').querySelector('input[name="country"]').value = 'US';
  }

  function editAddress(id, label, street, city, state, zip, country) {
    document.getElementById('address-modal').classList.remove('hidden');
    document.getElementById('address-modal-title').textContent = 'Edit Address';
    document.getElementById('address-form').action = '/account';
    document.getElementById('address-form').querySelector('input[name="label"]').value = label || '';
    document.getElementById('address-form').querySelector('input[name="street"]').value = street || '';
    document.getElementById('address-form').querySelector('input[name="city"]').value = city || '';
    document.getElementById('address-form').querySelector('input[name="state"]').value = state || '';
    document.getElementById('address-form').querySelector('input[name="zip"]').value = zip || '';
    document.getElementById('address-form').querySelector('input[name="country"]').value = country || 'US';
  }

  function hideAddressForm() {
    document.getElementById('address-modal').classList.add('hidden');
  }

  document.getElementById('address-modal')?.addEventListener('click', function(e) {
    if (e.target === this) hideAddressForm();
  });
</script>
