<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат - Таблиця множення</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            color: #333;
            box-sizing: border-box;
        }

        .card {
            background-color: #ffffff;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px; /* Збільшено для таблиці */
            overflow-x: auto; /* Додає скрол на мобільних пристроях */
        }

        h2 {
            text-align: center;
            color: #1a1a1a;
            margin-top: 0;
        }

        .error {
            color: #e74c3c;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        th {
            background-color: #2ebc4f;
            color: white;
            font-weight: 600;
        }

        /* Стиль для першого стовпця (множника) */
        th.row-header {
            background-color: #24963f;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        tr:hover td {
            background-color: #f1f1f1;
        }

        .back-btn {
            display: block;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            padding: 14px;
            background-color: #f0f4f8;
            color: #555;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .back-btn:hover {
            background-color: #e1e8f0;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Таблиця множення</h2>

        <?php
        // Отримуємо дані безпечно
        $number1 = isset($_POST["number1"]) ? (int)$_POST["number1"] : 0;
        $number2 = isset($_POST["number2"]) ? (int)$_POST["number2"] : 0;

        // Логіка користувача з базовою обробкою
        if ($number1 == 0 || $number1 == 1) {
            $number1 = 2;
        }
        if ($number2 == 0) {
            $number2 = 10;
        }

        if ($number1 >= $number2) {
            echo "<div class='error'>Перше число має бути меншим за друге!</div>";
        } else {
            echo "<table>";
            
            // Верхній рядок заголовків (множники від 1 до 10)
            echo "<tr>";
            echo "<th style='background-color: transparent; border: none;'></th>"; // Порожня клітинка
            for ($z = 1; $z <= 10; $z++) {
                echo "<th>" . $z . "</th>";
            }
            echo "</tr>";

            // Генерація рядків таблиці
            for ($i = $number1; $i <= $number2; $i++) {
                echo "<tr>";
                echo "<th class='row-header'>" . $i . "</th>"; // Заголовок рядка
                for ($y = 1; $y <= 10; $y++) {
                    echo "<td>" . ($i * $y) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        }
        ?>

        <!-- Посилання на форму -->
        <a href="table.html" class="back-btn">Повернутися назад</a>
    </div>

</body>
</html>