<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Campus Connect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen flex flex-col">
  <nav class="bg-white shadow-md p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-blue-700">Campus Connect</h1>
    <a href="login.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Login</a>
  </nav>
  <section class="flex-grow flex items-center justify-center text-center px-4">
    <div>
      <h2 class="text-4xl font-semibold text-gray-800 mb-4">Connect. Manage. Grow.</h2>
      <p class="text-gray-600 mb-6">Unified portal for Admins, Faculty, HODs, Incharges, and Students.</p>
      <a href="login.php" class="bg-blue-600 text-white px-6 py-3 rounded-full">Get Started</a>
    </div>
  </section>
  <footer class="bg-white shadow-inner py-4 text-center text-sm text-gray-500">
    &copy; <?= date('Y') ?> Campus Connect
  </footer>
</body>
</html>
