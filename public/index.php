<?php
require_once dirname(__DIR__) . '/src/config.php';
require_once dirname(__DIR__) . '/src/auth.php';

startSession();
if (!empty($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
    exit;
}

$error = $_SESSION['auth_error'] ?? '';
unset($_SESSION['auth_error']);
?>
<!DOCTYPE html>
<html lang="sv">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Veckoswisha – Logga in</title>
<meta name="description" content="Hantera barnens veckopeng enkelt">
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#4f46e5">
<link rel="icon" href="/icons/icon-192.png">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Veckoswisha">
<script src="https://cdn.tailwindcss.com"></script>
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js'));
}
</script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center p-4">
<div class="w-full max-w-md">
  <div class="text-center mb-8">
    <span class="text-6xl">🪙</span>
    <h1 class="text-3xl font-bold text-indigo-700 mt-2">Veckoswisha</h1>
    <p class="text-gray-500 mt-1">Hantera barnens veckopeng enkelt</p>
  </div>

  <?php if ($error): ?>
  <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div x-data="{ tab: 'login' }" x-init="$el.removeAttribute('x-cloak')">
    <div class="flex bg-white rounded-2xl shadow-sm border border-gray-100 p-1 mb-4">
      <button @click="tab='login'" :class="tab==='login' ? 'bg-indigo-600 text-white' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2.5 rounded-xl text-sm font-semibold transition-all">Logga in</button>
      <button @click="tab='register'" :class="tab==='register' ? 'bg-indigo-600 text-white' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2.5 rounded-xl text-sm font-semibold transition-all">Skapa konto</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
      <form x-show="tab==='login'" action="/api/auth_login.php" method="POST" class="space-y-4">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf()) ?>">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">E-post</label>
          <input type="email" name="email" required autocomplete="email"
                 class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-base">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Lösenord</label>
          <input type="password" name="password" required autocomplete="current-password"
                 class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-base">
        </div>
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input type="checkbox" name="remember_me" value="1"
                 class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
          <span class="text-sm text-gray-600">Kom ihåg mig i 30 dagar</span>
        </label>
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 rounded-xl text-base transition-colors">
          Logga in
        </button>
      </form>

      <form x-show="tab==='register'" action="/api/auth_register.php" method="POST" class="space-y-4" style="display:none">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf()) ?>">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Ditt namn</label>
          <input type="text" name="name" required autocomplete="name"
                 class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-base">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">E-post</label>
          <input type="email" name="email" required autocomplete="email"
                 class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-base">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Lösenord</label>
          <input type="password" name="password" required minlength="8" autocomplete="new-password"
                 class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-base">
        </div>
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 rounded-xl text-base transition-colors">
          Skapa konto
        </button>
      </form>
    </div>
  </div>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
