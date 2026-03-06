<?php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Simple Calculator</title>
</head>
<body>
    <h2>Simple Calculator</h2>
    <form method="post">
        <input type="number" name="num1" placeholder="Enter first number" required step="any"><br><br>
        <input type="number" name="num2" placeholder="Enter second number" required step="any"><br><br>
        <select name="operation">
            <option value="add">Addition</option>
            <option value="sub">Subtraction</option>
            <option value="mul">Multiplication</option>
            <option value="div">Division</option>
        </select><br><br>
        <button type="submit" name="submit">Calculate</button>
    </form>

<?php
$filePath = __DIR__ . DIRECTORY_SEPARATOR . "File.txt";

if (isset($_POST['submit'])) {
    $num1 = (float) $_POST['num1'];
    $num2 = (float) $_POST['num2'];
    $operation = $_POST['operation'];
    $result = "";
    
    switch ($operation) {
        case "add": $result = $num1 + $num2; break;
        case "sub": $result = $num1 - $num2; break;
        case "mul": $result = $num1 * $num2; break;
        case "div":
            if ($num2 == 0) {
                $result = "Error: Division by zero";
            } else {
                $result = $num1 / $num2;
            }
            break;
    }

    
    echo "<h3>Result: " . htmlspecialchars((string)$result) . "</h3>";

    
    $line = "Operation: $operation | Numbers: $num1 , $num2 | Result: $result" . PHP_EOL;
    file_put_contents($filePath, $line, FILE_APPEND);

    $escapedPath = escapeshellarg($filePath);
    exec("notepad $escapedPath");
}
?>
</body>
</html>
