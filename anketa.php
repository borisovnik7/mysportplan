<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета | MySportPlan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e0f7fa; display: flex; justify-content: center; align-items: center; padding: 20px; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .radio-group { margin: 10px 0; }
        button { width: 100%; padding: 12px; background: #00A300; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>ВАША АНКЕТА</h2>
        <form action="index.php" method="POST">
            <input type="number" name="weight" placeholder="Ваш вес (кг)" required>
            <input type="number" name="height" placeholder="Ваш рост (см)" required>
            <label>Ваша цель:</label>
            <select name="goal">
                <option value="lose">Похудение</option>
                <option value="gain">Набор мышечной массы</option>
                <option value="fit">Поддержание формы</option>
            </select>
            <label>Уровень подготовки:</label>
            <div class="radio-group">
                <input type="radio" name="level" value="beginner"> Новичок <br>
                <input type="radio" name="level" value="medium"> Средний <br>
                <input type="radio" name="level" value="pro"> Профи
            </div>
            <button type="submit">СОХРАНИТЬ И СОЗДАТЬ ПЛАН</button>
        </form>
    </div>
</body>
</html>
