<?php
$result = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = filter_input(INPUT_POST, "num1", FILTER_VALIDATE_FLOAT);
    $num2 = filter_input(INPUT_POST, "num2", FILTER_VALIDATE_FLOAT);
    $operation = $_POST["operation"] ?? "";

    if ($num1 === false || $num2 === false) {
        $error = "Please enter valid numbers.";
    } else {
        switch ($operation) {
            case "add": $result = $num1 + $num2; break;
            case "subtract": $result = $num1 - $num2; break;
            case "multiply": $result = $num1 * $num2; break;
            case "divide":
                if ($num2 == 0) { $error = "Cannot divide by zero."; }
                else { $result = $num1 / $num2; }
                break;
            default: $error = "Please select an operation.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WatchNext Final Project | Calculator</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <main class="container">
    <section class="form-card">
      <h1 class="section-title">Utility Calculator</h1>
      <div class="highlight-line"></div>
      <p>Enter two numbers and choose an operation. The calculation is processed with PHP.</p>
      <br>

      <form method="POST" action="calculator.php">
        <div class="form-grid">
          <div>
            <label for="num1">First Number</label>
            <input type="number" step="any" id="num1" name="num1" required>
          </div>
          <div>
            <label for="num2">Second Number</label>
            <input type="number" step="any" id="num2" name="num2" required>
          </div>
        </div>

        <div>
          <label for="operation">Operation</label>
          <select id="operation" name="operation" required>
            <option value="add">Add</option>
            <option value="subtract">Subtract</option>
            <option value="multiply">Multiply</option>
            <option value="divide">Divide</option>
          </select>
        </div>

        <button class="btn" type="submit">Calculate</button>
      </form>

      <?php if ($error): ?>
        <div class="notice error"><?php echo htmlspecialchars($error); ?></div>
      <?php elseif ($result !== null): ?>
        <div class="result-box">
          <h2>Result</h2>
          <p><?php echo htmlspecialchars((string)$result); ?></p>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
