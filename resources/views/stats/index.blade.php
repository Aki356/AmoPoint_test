<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Статистика посещений</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 32px;
            background: #f5f5f5;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .06);
        }

        canvas {
            max-height: 420px;
        }

        .muted {
            color: #777;
        }

        .container__links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .links a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="container__links">
            <div class="links">
                <a href="/">← На главную</a>
            </div>

            <form method="POST" action="/stats/logout">
                @csrf
                <button
                    type="submit"
                    style="
                padding: 10px 16px;
                border: 0;
                border-radius: 8px;
                background: #111827;
                color: white;
                cursor: pointer;
            ">
                    Выйти
                </button>
            </form>
        </div>
        <h1>Статистика посещений</h1>
        <p class="muted">Данные собираются JS-счётчиком и сохраняются в таблицу <code>visits</code>.</p>

        <div class="card">
            <h2>Уникальные посещения по часам</h2>
            <canvas id="visitsByHourChart"></canvas>
        </div>

        <div class="card">
            <h2>Разбивка по городам</h2>
            <canvas id="visitsByCityChart"></canvas>
        </div>
    </div>

    <script>
        const visitsByHour = @json($visitsByHour);
        const visitsByCity = @json($visitsByCity);

        new Chart(document.getElementById('visitsByHourChart'), {
            type: 'bar',
            data: {
                labels: visitsByHour.map(item => item.hour),
                datasets: [{
                    label: 'Уникальные посещения',
                    data: visitsByHour.map(item => item.unique_visits)
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('visitsByCityChart'), {
            type: 'pie',
            data: {
                labels: visitsByCity.map(item => item.city),
                datasets: [{
                    label: 'Посещения',
                    data: visitsByCity.map(item => item.visits_count)
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
</body>

</html>