<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/admin.css">
    <title>Reset Password | LIBSYS</title>
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #0f172a; }
        .reset-box { background: #1e293b; padding: 30px; border-radius: 12px; width: 100%; max-width: 400px; border: 1px solid rgba(255,255,255,0.1); }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: white; }
    </style>
</head>
<body>
    <div class="reset-box">
        <h3>Lupa Password?</h3>
        <p style="color: #94a3b8; font-size: 14px; margin-bottom: 20px;">Masukkan username dan jawaban keamanan anda.</p>
        
        <form action="api/process_reset.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <p style="font-size: 13px; color: var(--primary); margin-top: 10px;">Pertanyaan: Nama hewan peliharaan pertama?</p>
            <input type="text" name="answer" placeholder="Jawaban Keamanan" required>
            <input type="password" name="new_password" placeholder="Password Baru" required>
            
            <button type="submit" class="btn primary" style="width: 100%; margin-top: 10px;">Reset Password</button>
            <a href="index.php" style="display: block; text-align: center; margin-top: 15px; color: #94a3b8; text-decoration: none; font-size: 13px;">Kembali ke Login</a>
        </form>
    </div>
</body>
</html>