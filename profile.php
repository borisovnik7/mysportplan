<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Настройки профиля | MySportPlan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e0f7fa; display: flex; justify-content: center; align-items: center; padding: 20px; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        .avatar-placeholder { width: 100px; height: 100px; background: #eee; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #00BCD4; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .back-link { display: block; margin-top: 15px; color: #1A73E8; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>НАСТРОЙКИ ПРОФИЛЯ</h2>
        <div class="avatar-placeholder">ФОТО</div>
        <form action="index.php" method="POST">
            <input type="text" name="name" value="Иван Иванов" placeholder="Имя">
            <input type="email" name="email" value="ivan@test.ru" placeholder="Email">
            <button type="submit">ОБНОВИТЬ ДАННЫЕ</button>
        </form>
        <a href="index.php" class="back-link">← На главную</a>
    </div>
</body>
</html>
