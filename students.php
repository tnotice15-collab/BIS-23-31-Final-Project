<?php
require_once 'includes/config.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first = trim($_POST["first_name"] ?? "");
    $last = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $major = trim($_POST["major"] ?? "");

    if ($first && $last && $email && $major) {
        $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email, major) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $first, $last, $email, $major);
        if ($stmt->execute()) {
            $message = "Student added successfully.";
        }
        $stmt->close();
    } else {
        $message = "Please complete all fields.";
    }
}

$students = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WatchNext Final Project | Student Directory</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <main class="container">
    <h1 class="section-title">Student Directory</h1>
    <div class="highlight-line"></div>
    <p class="section-subtitle">Add and view student records using PHP and MySQL.</p>

    <section class="app-grid">
      <div class="form-card">
        <h2>Add Student</h2>
        <br>
        <form method="POST" action="students.php">
          <div>
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" required>
          </div>
          <div>
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" required>
          </div>
          <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
          </div>
          <div>
            <label for="major">Major</label>
            <input type="text" id="major" name="major" required>
          </div>
          <button class="btn" type="submit">Add Student</button>
        </form>
        <?php if ($message): ?>
          <div class="notice success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
      </div>

      <div class="table-card">
        <h2>Saved Students</h2>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Major</th>
              <th>Date Added</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($students && $students->num_rows > 0): ?>
              <?php while ($row = $students->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row["first_name"] . " " . $row["last_name"]); ?></td>
                  <td><?php echo htmlspecialchars($row["email"]); ?></td>
                  <td><?php echo htmlspecialchars($row["major"]); ?></td>
                  <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="4">No students have been added yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
