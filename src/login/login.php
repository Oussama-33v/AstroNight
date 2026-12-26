<?php
session_start();
require __DIR__ . '/../config/database.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $sql = 'SELECT * FROM utilisateurs WHERE email = :email LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'] ?? 'visitor';
            header("Location: ../seances/index.php");
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Log In — AstroNight</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

  <!-- Full-Page Split Layout -->
  <div class="w-full min-h-screen grid grid-cols-1 md:grid-cols-2">

    <!-- Left: Galaxy Image -->
    <div class="relative hidden md:block min-h-screen">
      <img
        src="https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=1200&q=80"
        alt="Galaxy night sky"
        class="w-full h-full object-cover"
      />
      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent flex flex-col justify-end p-12">
        <p class="text-amber-400 text-xs font-semibold uppercase tracking-widest mb-2">AstroNight Observatory</p>
        <h2 class="text-4xl font-bold text-white leading-tight max-w-md">Explore the cosmos, one evening at a time.</h2>
        <p class="text-base text-slate-300 mt-3 max-w-md">Book lunar observations, planetary nights, and astrophotography workshops.</p>
      </div>
    </div>

    <!-- Right: Form -->
    <div class="flex items-center justify-center p-8 sm:p-12 bg-slate-900">
      <div class="w-full max-w-md">
        <!-- Brand -->
        <div class="text-center mb-8">
          <a href="../seances/index.php" class="inline-flex items-center gap-2 font-bold text-3xl text-white">
            <span class="text-amber-400">🪐</span>
            <span>Astro<span class="text-amber-400">Night</span></span>
          </a>
          <p class="text-sm text-slate-400 mt-2">Sign in to book observation evenings</p>
        </div>

        <!-- Error Message -->
        <?php if ($error): ?>
          <div class="mb-5 bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm px-4 py-3 rounded-xl text-center">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" class="space-y-5">
          <!-- Email -->
          <div>
            <label for="email" class="block text-xs font-medium text-slate-400 mb-1.5">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              required
              placeholder="you@example.com"
              class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
            />
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              required
              placeholder="••••••••"
              class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
            />
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm py-3 rounded-xl transition"
          >
            Log In
          </button>
        </form>

        <!-- Link to Sign Up -->
        <div class="mt-6 pt-6 border-t border-slate-800 text-center">
          <p class="text-xs text-slate-400 mb-3">Don't have an account?</p>
          <a
            href="sign_up.php"
            class="block w-full border border-slate-700 hover:border-amber-400/60 text-slate-200 hover:text-white font-medium text-sm py-3 rounded-xl transition"
          >
            Sign Up
          </a>
        </div>
      </div>
    </div>

  </div>

</body>
</html>