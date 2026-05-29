<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора | MySportPlan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; margin: 0; background: #f4f4f4; }
        .sidebar { width: 250px; background: #fff; border-right: 1px solid #ddd; padding: 20px; }
        .main-content { flex: 1; padding: 30px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; background: white; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; border: 1px solid #ddd; text-align: left; }
        button { padding: 10px 20px; background: #00BCD4; color: white; border: none; cursor: pointer; border-radius: 4px;}
        ul { list-style: none; padding: 0; }
        li { padding: 10px 0; border-bottom: 1px solid #eee; }
        li a { text-decoration: none; color: #333; font-weight: 500; }
        .back-link { margin-top: 30px; display: block; color: #D93025; text-decoration: none; font-size: 0.9rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN PANEL</h2>
        <ul>
            <li><a href="#">Упражнения</a></li>
            <li><a href="#">Пользователи</a></li>
            <li><a href="#">Отчеты</a></li>
        </ul>
        <a href="index.php" class="back-link">← Вернуться на сайт</a>
    </div>
    <div class="main-content">
        <div class="admin-header">
            <h2>Управление упражнениями</h2>
            <button>+ ДОБАВИТЬ УПРАЖНЕНИЕ</button>
        </div>
        <table>
            <tr><th>ID</th><th>Название</th><th>Группа мышц</th><th>Сложность</th><th>Действия</th></tr>
            <tr><td>01</td><td>Отжимания</td><td>Грудь</td><td>Легко</td><td>[Edit] [Del]</td></tr>
            <tr><td>02</td><td>Приседания</td><td>Ноги</td><td>Легко</td><td>[Edit] [Del]</td></tr>
        </table>
    </div>
</body>
</html>
