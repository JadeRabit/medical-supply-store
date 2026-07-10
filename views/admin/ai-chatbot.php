<div class="p-6">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">AI Assistant</h1>
      <p class="text-sm text-gray-500 mt-1">Ask questions about your store analytics</p>
    </div>
    <div class="flex space-x-2">
      <select id="period-select" class="border rounded-lg px-3 py-1.5 text-sm">
        <option value="week">Last 7 Days</option>
        <option value="month" selected>Last 30 Days</option>
        <option value="year">Last Year</option>
      </select>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-sm border overflow-hidden" style="height: calc(100vh - 200px);">
    <div id="chat-messages" class="p-6 overflow-y-auto" style="height: calc(100% - 80px);">
      <div class="flex items-start space-x-3 mb-6">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
          <i class="fas fa-robot text-white"></i>
        </div>
        <div class="bg-blue-50 rounded-2xl rounded-tl-none p-4 max-w-2xl">
          <p class="text-sm text-gray-700">Hi! I'm your AI store assistant. I can help you with:</p>
          <ul class="text-sm text-gray-600 mt-2 space-y-1">
            <li>📊 <strong>Sales Analytics</strong> - "How are my sales this month?"</li>
            <li>📦 <strong>Inventory</strong> - "Any stock alerts?"</li>
            <li>👥 <strong>Customers</strong> - "Tell me about my customers"</li>
            <li>🏷️ <strong>Products</strong> - "How are my products performing?"</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="border-t p-4 bg-gray-50">
      <form id="chat-form" class="flex space-x-3">
        <input type="text" id="chat-input" placeholder="Ask me anything about your store..." class="flex-1 border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition text-sm font-medium"><i class="fas fa-paper-plane mr-1"></i>Send</button>
      </form>
    </div>
  </div>
</div>
<script>
  document.getElementById('chat-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const query = input.value.trim();
    if (!query) return;
    const messages = document.getElementById('chat-messages');

    messages.insertAdjacentHTML('beforeend', `
      <div class="flex items-start justify-end space-x-3 mb-6">
        <div class="bg-blue-600 rounded-2xl rounded-tr-none p-4 max-w-2xl">
          <p class="text-sm text-white">${query.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>
        </div>
        <div class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center flex-shrink-0">
          <i class="fas fa-user text-white"></i>
        </div>
      </div>
    `);

    input.value = '';
    messages.scrollTop = messages.scrollHeight;

    messages.insertAdjacentHTML('beforeend', `
      <div class="flex items-start space-x-3 mb-6" id="typing-indicator">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
          <i class="fas fa-robot text-white"></i>
        </div>
        <div class="bg-gray-100 rounded-2xl rounded-tl-none p-4">
          <div class="flex space-x-1">
            <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
            <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
            <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
          </div>
        </div>
      </div>
    `);

    try {
      const res = await fetch('/admin/chatbot/ask', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ query, period: document.getElementById('period-select').value })
      });
      const data = await res.json();

      document.getElementById('typing-indicator')?.remove();

      messages.insertAdjacentHTML('beforeend', `
        <div class="flex items-start space-x-3 mb-6">
          <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-robot text-white"></i>
          </div>
          <div class="bg-blue-50 rounded-2xl rounded-tl-none p-4 max-w-2xl">
            <p class="text-sm text-gray-700">${data.response}</p>
          </div>
        </div>
      `);
    } catch (e) {
      document.getElementById('typing-indicator')?.remove();
      messages.insertAdjacentHTML('beforeend', `
        <div class="flex items-start space-x-3 mb-6">
          <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-exclamation text-white"></i>
          </div>
          <div class="bg-red-50 rounded-2xl rounded-tl-none p-4 max-w-2xl">
            <p class="text-sm text-red-700">Sorry, I encountered an error. Please try again.</p>
          </div>
        </div>
      `);
    }
    messages.scrollTop = messages.scrollHeight;
  });

  document.getElementById('chat-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') document.getElementById('chat-form').dispatchEvent(new Event('submit'));
  });
</script>
