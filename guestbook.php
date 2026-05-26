<?php
require_once 'includes/config.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $guestMessage = trim($_POST["message"] ?? "");

    if ($name && $guestMessage) {
        $stmt = $conn->prepare("INSERT INTO guestbook_entries (name, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $guestMessage);
        if ($stmt->execute()) {
            $message = "Guestbook message added successfully.";
        }
        $stmt->close();
    } else {
        $message = "Please enter your name and message.";
    }
}

$entries = $conn->query("SELECT * FROM guestbook_entries ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WatchNext Final Project | Guestbook</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <main class="container">
    <h1 class="section-title">Guestbook</h1>
    <div class="highlight-line"></div>
    <p class="section-subtitle">Visitors can sign the guestbook and view previous messages saved in MySQL.</p>

    <section class="app-grid">
      <div class="form-card">
        <h2>Sign the Guestbook</h2>
        <br>
        <form method="POST" action="guestbook.php">
          <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
          </div>
          <div>
            <label for="message">Message</label>
            <textarea id="message" name="message" required></textarea>
          </div>
          <button class="btn" type="submit">Submit Message</button>
        </form>
        <?php if ($message): ?>
          <div class="notice success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
      </div>

      <div class="table-card">
        <h2>Guestbook Entries</h2>
        <?php if ($entries && $entries->num_rows > 0): ?>
          <?php while ($row = $entries->fetch_assoc()): ?>
            <div class="book-card">
              <h3><?php echo htmlspecialchars($row["name"]); ?></h3>
              <p><?php echo nl2br(htmlspecialchars($row["message"])); ?></p>
              <p class="book-meta"><?php echo htmlspecialchars($row["submitted_at"]); ?></p>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="book-card">No guestbook entries yet.</div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
