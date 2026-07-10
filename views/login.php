<style>
.auth-container { min-height: calc(100vh - 64px); }
@keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.auth-card { animation: fadeSlideUp 0.5s ease-out; }
@keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
.float-icon { animation: float 3s ease-in-out infinite; }
.float-icon:nth-child(2) { animation-delay: 1s; }
.float-icon:nth-child(3) { animation-delay: 2s; }
.input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
.social-btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px; border: 2px solid; border-radius: 12px; transition: all 0.2s; font-size: 13px; font-weight: 600; }
.social-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
.social-btn-google { border-color: #e5e7eb; color: #4b5563; }
.social-btn-google:hover { border-color: #fecaca; background: #fef2f2; color: #dc2626; }
.social-btn-facebook { border-color: #e5e7eb; color: #4b5563; }
.social-btn-facebook:hover { border-color: #bfdbfe; background: #eff6ff; color: #2563eb; }
.social-btn-whatsapp { border-color: #e5e7eb; color: #4b5563; }
.social-btn-whatsapp:hover { border-color: #bbf7d0; background: #f0fdf4; color: #16a34a; }
.input-field { width: 100%; border: 2px solid #e5e7eb; border-radius: 12px; padding: 12px 12px 12px 40px; font-size: 14px; transition: all 0.2s; background: #f9fafb; }
.input-field:focus { border-color: #60a5fa; box-shadow: 0 0 0 4px rgba(96,165,250,0.2); background: white; outline: none; }
.submit-btn { width: 100%; padding: 14px; border-radius: 12px; font-weight: 700; font-size: 14px; letter-spacing: 0.05em; transition: all 0.2s; border: none; cursor: pointer; }
.submit-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
.submit-btn:active { transform: translateY(0); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
.otp-input { width: 100%; border: 2px solid #e5e7eb; border-radius: 12px; padding: 12px; text-align: center; font-size: 18px; letter-spacing: 0.5em; font-family: monospace; transition: all 0.2s; background: #f9fafb; }
.otp-input:focus { border-color: #4ade80; box-shadow: 0 0 0 4px rgba(74,222,128,0.2); background: white; outline: none; }
</style>

<div class="auth-container flex">
  <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 relative overflow-hidden items-center justify-center">
    <div class="absolute inset-0 opacity-10">
      <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full blur-3xl"></div>
      <div class="absolute bottom-10 right-10 w-96 h-96 bg-indigo-300 rounded-full blur-3xl"></div>
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 bg-blue-300 rounded-full blur-2xl float-icon"></div>
    </div>
    <div class="relative text-white text-center px-12 max-w-lg">
      <div class="mb-8">
        <i class="fas fa-heartbeat text-7xl text-blue-200 mb-6 float-icon"></i>
        <h2 class="text-4xl font-bold mb-4">Welcome Back</h2>
        <p class="text-blue-200 text-lg">Your trusted partner for premium medical supplies and equipment.</p>
      </div>
      <div class="grid grid-cols-2 gap-4 mt-10">
        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
          <div class="text-2xl font-bold">10K+</div>
          <div class="text-blue-200 text-sm">Products</div>
        </div>
        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
          <div class="text-2xl font-bold">50K+</div>
          <div class="text-blue-200 text-sm">Happy Customers</div>
        </div>
        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
          <div class="text-2xl font-bold">99%</div>
          <div class="text-blue-200 text-sm">Satisfaction Rate</div>
        </div>
        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
          <div class="text-2xl font-bold">Free</div>
          <div class="text-blue-200 text-sm">Shipping Over $100</div>
        </div>
      </div>
    </div>
  </div>

  <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="auth-card w-full max-w-md">
      <?php if (!$whatsapp_phone): ?>
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-200">
          <i class="fas fa-user-circle text-3xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Sign In</h1>
        <p class="text-gray-500 mt-1">Access your medical supply account</p>
      </div>

      <?php if ($error): ?>
      <div class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3.5 rounded-xl mb-6 text-sm flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i><?= h($error) ?>
      </div>
      <?php endif; ?>
      <?php if ($success): ?>
      <div class="bg-green-50 border-2 border-green-200 text-green-700 px-4 py-3.5 rounded-xl mb-6 text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i><?= h($success) ?>
      </div>
      <?php endif; ?>

      <div class="mb-6">
        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold text-center mb-3">Continue with</p>
        <div class="grid grid-cols-3 gap-3">
          <a href="/auth/google<?= $redirect ? '?redirect=' . h($redirect) : '' ?>" class="social-btn social-btn-google border-gray-200 text-gray-600 relative">
            <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Google<?php if (!$hasGoogleOAuth): ?><span class="absolute -top-1.5 -right-1.5 bg-yellow-400 text-[9px] font-bold px-1 rounded-full">DEMO</span><?php endif; ?>
          </a>
          <a href="/auth/facebook<?= $redirect ? '?redirect=' . h($redirect) : '' ?>" class="social-btn social-btn-facebook border-gray-200 text-gray-600 relative">
            <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            Facebook<?php if (!$hasFacebookOAuth): ?><span class="absolute -top-1.5 -right-1.5 bg-yellow-400 text-[9px] font-bold px-1 rounded-full">DEMO</span><?php endif; ?>
          </a>
          <button type="button" onclick="showWhatsApp()" class="social-btn social-btn-whatsapp border-gray-200 text-gray-600 relative">
            <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#25D366" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
            WhatsApp
          </button>
        </div>
      </div>

      <div class="flex items-center gap-4 mb-6">
        <div class="flex-1 border-t-2 border-gray-100"></div>
        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">or email</span>
        <div class="flex-1 border-t-2 border-gray-100"></div>
      </div>

      <form action="/auth/login" method="POST">
        <?php if ($redirect): ?><input type="hidden" name="redirect" value="<?= h($redirect) ?>"><?php endif; ?>
        <div class="mb-4">
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
          <div class="relative">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" required class="input-field" placeholder="you@example.com">
          </div>
        </div>
        <div class="mb-2">
          <div class="flex justify-between items-center mb-1.5">
            <label class="block text-sm font-semibold text-gray-700">Password</label>
            <a href="#" class="text-xs text-blue-600 hover:text-blue-700 font-medium">Forgot password?</a>
          </div>
          <div class="relative">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password" id="login-password" required class="input-field pr-10" placeholder="Enter your password">
            <button type="button" onclick="togglePassword('login-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
              <i class="far fa-eye"></i>
            </button>
          </div>
        </div>
        <div class="flex items-center mb-6 mt-4">
          <input type="checkbox" id="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
          <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
        </div>
        <button type="submit" class="submit-btn bg-gradient-to-r from-blue-600 to-indigo-600 text-white hover:from-blue-700 hover:to-indigo-700 shadow-blue-200">
          <i class="fas fa-arrow-right mr-2"></i>Sign In
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-8">
        Don't have an account?
        <a href="/auth/register" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">Create one</a>
      </p>

      <?php else: ?>

      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-200">
          <i class="fab fa-whatsapp text-3xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Verify Phone</h1>
        <p class="text-gray-500 mt-1">A code was sent to <strong class="text-gray-700"><?= h($whatsapp_phone) ?></strong></p>
      </div>

      <form action="/auth/whatsapp/verify" method="POST" class="space-y-4">
        <input type="hidden" name="phone" value="<?= h($whatsapp_phone) ?>">
        <input type="hidden" name="redirect" value="<?= h($redirect) ?>">
        <?php if ($is_new): ?>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Your Name</label>
          <div class="relative">
            <i class="fas fa-user input-icon"></i>
            <input type="text" name="name" required class="input-field" placeholder="Enter your name">
          </div>
        </div>
        <?php endif; ?>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Verification Code</label>
          <input type="text" name="code" required maxlength="6" class="otp-input" placeholder="000000" oninput="this.value=this.value.replace(/\D/g,'')">
        </div>
        <button type="submit" class="submit-btn bg-gradient-to-r from-green-500 to-emerald-600 text-white hover:from-green-600 hover:to-emerald-700 shadow-green-200">
          <i class="fas fa-check mr-2"></i>Verify & Sign In
        </button>
      </form>
      <p class="text-center text-sm text-gray-500 mt-6">
        <a href="/auth/login" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">
          <i class="fas fa-arrow-left mr-1"></i>Use a different method
        </a>
      </p>

      <?php endif; ?>
    </div>
  </div>
</div>

<script>
var whatsappRedirect = <?= json_encode($redirect ?: '') ?>;
function showWhatsApp() {
  var phone = prompt('Enter your WhatsApp phone number (e.g. +1234567890):');
  if (phone && phone.trim()) {
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '/auth/whatsapp/send-code';
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'phone';
    input.value = phone.trim();
    form.appendChild(input);
    if (whatsappRedirect) {
      var rInput = document.createElement('input');
      rInput.type = 'hidden';
      rInput.name = 'redirect';
      rInput.value = whatsappRedirect;
      form.appendChild(rInput);
    }
    document.body.appendChild(form);
    form.submit();
  }
}
function togglePassword(id, btn) {
  var inp = document.getElementById(id);
  if (inp.type === 'password') { inp.type = 'text'; btn.innerHTML = '<i class="far fa-eye-slash"></i>'; }
  else { inp.type = 'password'; btn.innerHTML = '<i class="far fa-eye"></i>'; }
}
</script>
