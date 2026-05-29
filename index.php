<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySportPlan - Главная</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Весь твой CSS остается без изменений */
        :root { --primary-bg: #00BCD4; --header-bg: #00ACC1; --accent-green: #00A300; --text-dark: #202124; --white: #ffffff; --card-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        body { font-family: 'Segoe UI', Roboto, sans-serif; margin: 0; background-color: #e0f7fa; color: var(--text-dark); overflow-x: hidden; }
        header { background: var(--white); padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        .logo { display: flex; align-items: center; font-weight: bold; font-size: 1.2rem; }
        .logo img { width: 35px; height: 35px; margin-right: 10px; transition: transform 0.5s ease; }
        .logo:hover img { transform: rotate(360deg); }
        nav a { margin: 0 15px; text-decoration: none; color: #1A73E8; font-weight: 500; transition: color 0.3s; position: relative; }
        nav a::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -5px; left: 0; background-color: #1A73E8; transition: width 0.3s; }
        nav a:hover::after { width: 100%; }
        .exit { color: #D93025; font-weight: bold; text-decoration: none; transition: opacity 0.3s; }
        .exit:hover { opacity: 0.7; }
        .hero { background: var(--primary-bg); padding: 40px 5%; display: flex; justify-content: space-between; align-items: center; animation: fadeInUp 0.8s ease-out; }
        .hero-btn { background: var(--accent-green); color: white; border: none; padding: 15px 30px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .hero-btn:hover { background: #008a00; transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,163,0,0.4); }
        .main-container { display: grid; grid-template-columns: 1fr 300px; gap: 20px; padding: 20px 5%; animation: fadeInUp 1s ease-out; }
        h2 { grid-column: 1 / -1; font-size: 1.1rem; text-transform: uppercase; }
        .exercise-card { background: var(--white); padding: 15px; border-radius: 4px; display: flex; align-items: center; margin-bottom: 15px; box-shadow: var(--card-shadow); transition: transform 0.3s, box-shadow 0.3s; }
        .exercise-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .exercise-img { width: 80px; height: 60px; background: #eee; margin-right: 20px; object-fit: cover; border-radius: 4px; }
        .exercise-info { flex-grow: 1; }
        .done-btn { background: #D1E3FF; color: #1A73E8; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; transition: all 0.3s; }
        .done-btn:hover { background: #1A73E8; color: white; }
        .done-btn.completed { background: var(--accent-green); color: white; transform: scale(0.9); }
        .calendar-card { background: var(--white); padding: 20px; border-radius: 4px; box-shadow: var(--card-shadow); text-align: center; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px; margin-top: 15px; font-size: 0.8rem; }
        .day-label { color: #999; font-weight: bold; }
        .day { padding: 8px 0; border-radius: 50%; cursor: pointer; transition: 0.3s; }
        .day:hover:not(.active) { background: #e0f7fa; transform: scale(1.2); }
        .day.active { background: var(--accent-green); color: white; }
        .stats-block { grid-column: 1 / -1; background: white; padding: 20px; border-radius: 4px; border: 1px solid #ddd; }
        footer { text-align: center; padding: 20px; background: #00ACC1; color: white; margin-top: 20px; }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="photo/лого.png" alt="Лого"> <span>MySportPlan</span>
    </div>
    <nav>
        <a href="profile.php">Профиль</a> | <a href="anketa.php">Анкета</a> | <a href="register.php">Регистрация</a> | <a href="admin.php">Админ</a>
    </nav>
    <a href="login.php" class="exit">Выход</a>
</header>

<section class="hero">
    <div>
        <h1>Привет, Никита!</h1>
        <p>Твой прогресс: <strong>ИМТ 24.5</strong></p>
    </div>
    <button class="hero-btn" onclick="window.location.href='anketa.php'">ГЕНЕРИРОВАТЬ НОВЫЙ ПЛАН</button>
</section>

<div class="main-container">
    <h2>Твоя тренировка на сегодня</h2>
    <div class="exercises">
        <div class="exercise-card">
            <img src="photo/плечи.png" class="exercise-img" alt="Упр 1">
            <div class="exercise-info"><strong>Упражнение №1</strong><br><span>3 х 12 раз</span></div>
            <button class="done-btn" onclick="this.classList.toggle('completed')">✓ Готово</button>
        </div>
        <div class="exercise-card">
            <img src="photo/бицепс1.png" class="exercise-img" alt="Упр 2">
            <div class="exercise-info"><strong>Упражнение №2</strong><br><span>3 х 15 раз</span></div>
            <button class="done-btn" onclick="this.classList.toggle('completed')">✓ Готово</button>
        </div>
    </div>

    <aside class="calendar-card">
        <strong>📅 Календарь</strong>
        <div class="calendar-grid">
            <div class="day-label">Пн</div><div class="day-label">Вт</div><div class="day-label">Ср</div><div class="day-label">Чт</div><div class="day-label">Пт</div><div class="day-label">Сб</div><div class="day-label">Вс</div>
            <div></div><div></div><div></div><div></div><div></div><div></div><div class="day">1</div>
            <div class="day">2</div><div class="day">3</div><div class="day">4</div><div class="day">5</div><div class="day">6</div><div class="day">7</div><div class="day">8</div>
            <div class="day">9</div><div class="day active">10</div><div class="day">11</div><div class="day">12</div><div class="day">13</div><div class="day">14</div><div class="day">15</div>
        </div>
    </aside>

    <div class="stats-block">
        <h3>Твой прогресс</h3>
        <canvas id="myChart" style="max-height: 200px;"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['1 Мар', '8 Мар', '15 Мар', '22 Мар'],
            datasets: [{ 
                label: 'Вес (кг)', 
                data: [80, 78, 77, 76], 
                borderColor: '#00ACC1', 
                backgroundColor: 'rgba(0, 188, 212, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            animation: { duration: 2000, easing: 'easeInOutQuart' },
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

<footer>© 2026 MySportPlan.</footer>
</body>
</html>
