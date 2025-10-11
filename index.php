<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: rgba(128, 128, 128, 0.2); /* Light grey, semi-transparent */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .center-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .calculator-box {
            background: #222d3d; /* Dark blue-grey for contrast */
            color: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 320px;
        }
        form {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
            align-items: center;
        }
        .inputs-row {
            display: flex;
            gap: 10px;
            width: 100%;
            justify-content: center;
        }
        input[type="number"] {
            width: 120px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #bbb;
            font-size: 1rem;
        }
        .buttons-row {
            display: flex;
            gap: 10px;
            width: 100%;
            justify-content: center;
        }
        button {
            padding: 8px 18px;
            border-radius: 5px;
            border: none;
            background: #555;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #222;
        }
        h2, h3 {
            color: #fff;
            margin-bottom: 18px;
        }
        h3 {
            margin-top: 0;
        }
    </style>
    <div class="center-container">
<!-- Then, wrap everything from `<h2>Simple Calculator</h2>` down to the end of your PHP code with `</div>`. -->
    <h2 style="color: black;">Simple Calculator</h2>
    <form method="post" action="">
        <input type="number" name="num1" required placeholder="First number">
        <input type="number" name="num2" required placeholder="Second number">
        <button type="submit" name="operation" value="add">Add</button>
        <button type="submit" name="operation" value="subtract">Subtract</button>
        <button type="submit" name="operation" value="multiply">Multiply</button>
        <button type="submit" name="operation" value="divide">Divide</button>
    </form>


    <?php
    if (isset($_POST['operation'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operation = $_POST['operation'];
        $result = '';
        switch ($operation) {
            case 'add':
                $result = $num1 + $num2;
                echo "<h3>Result: $num1 + $num2 = $result</h3>";
                break;
            case 'subtract':
                $result = $num1 - $num2;
                echo "<h3>Result: $num1 - $num2 = $result</h3>";
                break;
            case 'multiply':
                $result = $num1 * $num2;
                echo "<h3>Result: $num1 × $num2 = $result</h3>";
                break;
            case 'divide':
                if ($num2 == 0) {
                    echo "<h3>Cannot divide by zero.</h3>";
                } else {
                    $result = $num1 / $num2;
                    echo "<h3>Result: $num1 ÷ $num2 = $result</h3>";
                }
                break;
        }
    }
    ?>

</body>
</html>