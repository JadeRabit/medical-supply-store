<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($title) ?> - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="flex h-screen bg-gray-50">
    <div class="w-64 bg-gray-900 text-white flex-shrink-0 hidden md:block overflow-y-auto sidebar-scroll">
      <div class="p-4 border-b border-gray-700">
        <a href="/admin" class="flex items-center space-x-2">
          <i class="fas fa-shield-alt text-xl text-blue-400"></i>
          <span class="font-bold text-lg">Admin Panel</span>
        </a>
      </div>
      <nav class="p-4 space-y-1">
        <a href="/admin" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Admin Dashboard' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
        </a>
        <a href="/admin/products" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Manage Products' || $title === 'Add Product' || $title === 'Edit Product' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-box w-5"></i><span>Products</span>
        </a>
        <a href="/admin/orders" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title && str_contains($title, 'Order') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-shopping-cart w-5"></i><span>Orders</span>
        </a>
        <a href="/admin/users" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Manage Users' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-users w-5"></i><span>Users</span>
        </a>
        <a href="/admin/reports" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'AI Reports' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-chart-bar w-5"></i><span>AI Reports</span>
        </a>
        <a href="/admin/chatbot" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'AI Assistant' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-robot w-5"></i><span>AI Assistant</span>
        </a>
        <a href="/admin/products/forecast" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'AI Demand Forecast' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-chart-line w-5"></i><span>Demand Forecast</span>
        </a>
        <a href="/admin/inventory-ai" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'AI Inventory Intelligence' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-warehouse w-5"></i><span>AI Inventory</span>
        </a>
        <a href="/admin/inventory" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Inventory Management' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-clipboard-list w-5"></i><span>Inventory</span>
        </a>
        <a href="/admin/inventory/lots" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Lot / Serial Tracking' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-barcode w-5"></i><span>Lot Tracking</span>
        </a>
        <a href="/admin/customers/segmentation" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'AI Customer Segmentation' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-users-cog w-5"></i><span>Segments</span>
        </a>
        <hr class="my-4 border-gray-700">
        <a href="/admin/categories" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Manage Categories' || $title === 'Add Category' || $title === 'Edit Category' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-sitemap w-5"></i><span>Categories</span>
        </a>
        <a href="/admin/coupons" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Manage Coupons' || $title === 'Add Coupon' || $title === 'Edit Coupon' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-tag w-5"></i><span>Coupons</span>
        </a>
        <a href="/admin/reviews" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Manage Reviews' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-star w-5"></i><span>Reviews</span>
        </a>
        <a href="/admin/banners" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Manage Banners' || $title === 'Add Banner' || $title === 'Edit Banner' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-images w-5"></i><span>Banners</span>
        </a>
        <a href="/admin/settings" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Store Settings' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-cog w-5"></i><span>Settings</span>
        </a>
        <hr class="my-4 border-gray-700">
        <a href="/admin/page-analytics" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Page Analytics' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-chart-pie w-5"></i><span>Page Analytics</span>
        </a>
        <a href="/admin/wishlist-insights" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Wishlist Insights' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-heart w-5"></i><span>Wishlist Insights</span>
        </a>
        <a href="/admin/subscribers" class="flex items-center space-x-3 px-4 py-3 rounded-lg <?= $title === 'Newsletter Subscribers' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' ?> transition">
          <i class="fas fa-envelope w-5"></i><span>Subscribers</span>
        </a>
        <hr class="my-4 border-gray-700">
        <a href="/" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">
          <i class="fas fa-store w-5"></i><span>View Store</span>
        </a>
        <a href="/admin/logout" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">
          <i class="fas fa-sign-out-alt w-5"></i><span>Logout</span>
        </a>
      </nav>
    </div>
    <div class="flex-1 flex flex-col overflow-hidden">
      <nav class="bg-white border-b px-6 py-3 flex items-center justify-between md:hidden">
        <a href="/admin" class="flex items-center space-x-2"><i class="fas fa-shield-alt text-blue-600"></i><span class="font-bold">Admin</span></a>
        <div class="flex items-center space-x-4">
          <a href="/" class="text-gray-600"><i class="fas fa-store"></i></a>
          <a href="/admin/logout" class="text-gray-600"><i class="fas fa-sign-out-alt"></i></a>
        </div>
      </nav>
      <div class="flex-1 overflow-y-auto">
