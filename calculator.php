<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат обчислення</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }
        .calculator-card {
            background-color: #ffffff;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 320px;
            text-align: center;
        }
        .result-title {
            font-size: 16px;
            color: #888;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .result-value {
            font-size: 42px;
            font-weight: 600;
            color: #4a90e2;
            margin: 0 0 24px 0;
            word-wrap: break-word;
        }
        .error-message {
            color: #e74c3c;
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 24px;
        }
        .back-btn {
            display: inline-block;
            width: 100%;
            padding: 14px;
            background-color: #f0f4f8;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.2s ease;
            box-sizing: border-box; /* Щоб кнопка не виходила за краї */
        }
        .back-btn:hover {
            background-color: #e1e8f0;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="calculator-card">
        <div class="result-title">Результат</div>
        
        <?php
        // Отримуємо змінні з перевіркою на існування
        $num1 = isset($_GET["number1"]) ? $_GET["number1"] : null;
        $num2 = isset($_GET["number2"]) ? $_GET["number2"] : null;
        $operation = isset($_GET["operation"]) ? $_GET["operation"] : null;

        $error = "";
        $result = "";

        // Валідація
        if (!is_numeric($num1) || !is_numeric($num2)) {
            $error = "Потрібно ввести два числа!";
        } elseif (!$operation) {
            $error = "Що взагалі Ви хотіли зробити з числами?";
        } else {
            // Обчислення
            switch($operation) {
                case "plus": 
                    $result = $num1 + $num2; 
                    break;
                case "minus": 
                    $result = $num1 - $num2; 
                    break;
                case "multiply": 
                    $result = $num1 * $num2; 
                    break;
                case "divide": 
                    if ($num2 == 0) {
                        $error = "А ви знали, що на нуль ділити не можна?";
                    } else {
                        $result = $num1 / $num2; 
                    }
                    break;
            }
        }

        // Вивід даних
        if ($error) {
            echo "<div class='error-message'>" . htmlspecialchars($error) . "</div>";
        } else {
            echo "<div class='result-value'>" . htmlspecialchars($result) . "</div>";
        }
        ?>

        <!-- Замініть index.html на назву вашого файлу з формою, якщо вона відрізняється -->
        <a href="calculator.html" class="back-btn">Повернутися назад</a>
    </div>
</body>
</html>