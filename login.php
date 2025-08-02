<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Campus Connect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
  <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-8">
    <h1 class="text-2xl font-bold text-center text-blue-700 mb-6">Campus Connect</h1>

    <?php if (isset($_GET['timeout'])): ?>
      <div class="mb-4 rounded bg-yellow-100 text-yellow-800 px-4 py-2">Session timed out. Please log in again.</div>
    <?php endif; ?>
    <?php if (isset($_SESSION['flash_success'])): ?>
      <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">
        <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
      </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
      <div class="mb-4 rounded bg-red-100 text-red-700 px-4 py-2">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <form action="auth.php" method="POST" class="space-y-4">
      <div>
        <label class="block text-sm text-gray-700 mb-1">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2 border rounded" placeholder="you@example.com">
      </div>
      <div>
        <label class="block text-sm text-gray-700 mb-1">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2 border rounded" placeholder="••••••••">
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded">Login</button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600">
      New user?
      <a href="register.php" class="text-blue-600 hover:underline">Register</a>
    </div>
  </div>
</body>
</html>
