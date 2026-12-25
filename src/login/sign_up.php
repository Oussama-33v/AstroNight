<?php
session_start();

require __DIR__.'/../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

try {

    $name =$_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql ="INSERT INTO utilisateurs(nom,email,mot_de_passe)
    VALUES (:name,:email,:password)";
    $stmt = $pdo->prepare($sql);
    $stmt ->execute([':name'=>$name,':email'=>$email,'password'=> $password]);

    header("Location: ../seances/index.php");


} catch (PDOException $e) {
    die('Erreur de connexion à la base de données.');
}
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up — AstroNight</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8">
    <!-- Brand -->
    <div class="text-center mb-6">
      <a href="../seances/index.php" class="inline-flex items-center gap-2 font-bold text-2xl text-white">
        <span class="text-amber-400">🪐</span>
        <span>Astro<span class="text-amber-400">Night</span></span>
      </a>
      <p class="text-sm text-slate-400 mt-1">Create an account to book observation evenings</p>
    </div>

    <!-- Sign Up Form -->
    <form method="POST" class="space-y-4">
      <!-- Name -->
      <div>
        <label for="name" class="block text-xs font-medium text-slate-400 mb-1.5">Name</label>
        <input
          type="text"
          id="name"
          name="name"
          required
          placeholder="Your full name"
          class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
        />
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-xs font-medium text-slate-400 mb-1.5">Email</label>
        <input
          type="email"
          id="email"
          name="email"
          required
          placeholder="you@example.com"
          class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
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
          class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
        />
      </div>

      <!-- Sign Up Button -->
      <button
        type="submit"
        class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm py-2.5 rounded-xl transition"
      >
        Sign Up
      </button>
    </form>

    <!-- Log In Button -->
    <div class="mt-4 pt-4 border-t border-slate-800 text-center">
      <p class="text-xs text-slate-400 mb-2.5">Already have an account?</p>
      <a
        href="../seances/index.php"
        class="block w-full border border-slate-700 hover:border-amber-400/60 text-slate-200 hover:text-white font-medium text-sm py-2.5 rounded-xl transition"
      >
        Log In
      </a>
    </div>
  </div>

</body>
</html>