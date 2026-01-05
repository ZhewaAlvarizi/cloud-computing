<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>LIBSYS | Login & Register</title>
  <link rel="stylesheet" href="css/login.css">
  <style>.hidden { display: none; } .toggle { color: blue; cursor: pointer; text-decoration: underline; }</style>
</head>
<body>
<div class="login-wrapper">
  <form id="formLogin" class="login-box" method="POST" action="auth/login.php">
    <h2>LIBSYS Login</h2>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk</button>
    <p onclick="toggleForm()" class="toggle">Belum punya akun? Daftar</p>
    <div style="margin-top: 15px; text-align: center;">
    <a href="reset_password.php" style="color: #94a3b8; text-decoration: none; font-size: 13px;">Lupa password? Klik di sini</a>
</div>
  </form>

  <form id="formRegister" class="login-box hidden" method="POST" action="auth/register.php">
    <h2>Daftar Akun</h2>
    <input type="text" name="username" placeholder="Username Baru" required>
    <input type="password" name="password" placeholder="Password Baru" required>
    <button type="submit" style="background: #2ecc71;">Buat Akun</button>
    <p onclick="toggleForm()" class="toggle">Sudah punya akun? Login</p>
  </form>
</div>

<script>
  function toggleForm() {
    document.getElementById('formLogin').classList.toggle('hidden');
    document.getElementById('formRegister').classList.toggle('hidden');
  }
</script>
</body>
</html>