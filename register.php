<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Campus Connect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
  <div class="w-full max-w-xl bg-white shadow-lg rounded-lg p-8">
    <h1 class="text-2xl font-bold text-center text-blue-700 mb-6">Staff Registration</h1>
    <p class="text-sm text-gray-600 mb-4">
      <strong>Note:</strong> Students cannot register themselves. Admin uploads students via CSV.
    </p>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="mb-4 rounded bg-red-100 text-red-700 px-4 py-2">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <form action="register_handler.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">Full Name</label>
        <input type="text" name="name" required class="w-full px-4 py-2 border rounded">
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2 border rounded">
      </div>
      <div>
        <label class="block text-sm text-gray-700 mb-1">Role</label>
        <select name="role" required class="w-full px-4 py-2 border rounded">
          <option value="">-- Select Role --</option>
          <option value="faculty">Faculty</option>
          <option value="hod">HOD</option>
          <option value="incharge">Incharge</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div>
        <label class="block text-sm text-gray-700 mb-1">Branch (optional)</label>
        <input type="text" name="branch" class="w-full px-4 py-2 border rounded" placeholder="CSE / ECE / EEE">
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">Designation (optional)</label>
        <input type="text" name="designation" class="w-full px-4 py-2 border rounded">
      </div>
      <div>
        <label class="block text-sm text-gray-700 mb-1">Password</label>
        <input type="password" name="password" required minlength="4" class="w-full px-4 py-2 border rounded">
      </div>
      <div>
        <label class="block text-sm text-gray-700 mb-1">Confirm Password</label>
        <input type="password" name="password_confirm" required minlength="4" class="w-full px-4 py-2 border rounded">
      </div>
      <div class="md:col-span-2">
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded">Register</button>
      </div>
    </form>

    <div class="mt-6 text-center text-sm">
      Already have an account?
      <a href="login.php" class="text-blue-600 hover:underline">Login</a>
    </div>
  </div>
</body>
</html>
