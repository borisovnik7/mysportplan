<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация | MySportPlan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e0f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .auth-container { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #00A300; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        button:hover { background: #008a00; }
        a { color: #1A73E8; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2>РЕГИСТРАЦИЯ</h2>
        <form action="index.php" method="POST">
            <input type="text" name="username" placeholder="Имя Фамилия" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Придумайте пароль" required>
            <input type="password" name="password_confirm" placeholder="Повторите пароль" required>
            <button type="submit">СОЗДАТЬ АККАУНТ</button>
        </form>
        <p><a href="login.php">Уже есть аккаунт? Войти</a></p>
    </div>
</body>
</html>
