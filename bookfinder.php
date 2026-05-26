<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WatchNext Final Project | Book Finder</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <main class="container">
    <section class="form-card">
      <h1 class="section-title">Book Finder App</h1>
      <div class="highlight-line"></div>
      <p>This app uses AJAX to load and search book information from an XML file without refreshing the page.</p>
      <br>

      <div class="form-grid">
        <div>
          <label for="bookSearch">Search by Title, Author, Genre, or Platform</label>
          <input type="text" id="bookSearch" placeholder="Example: sci-fi, mystery, Netflix">
        </div>
        <div>
          <label>&nbsp;</label>
          <button class="btn" id="loadBooksBtn" type="button">Load Books</button>
        </div>
      </div>

      <div id="bookResults" class="book-results"></div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
  <script src="js/bookfinder.js"></script>
</body>
</html>
