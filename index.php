<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WatchNext Final Project | Home</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <main class="container">
    <section class="hero">
      <div class="hero-text">
        <div class="reel-strip left"></div>
        <div class="reel-strip right"></div>
        
        <p>
          <span class="eyebrow">Smart Entertainment Platform</span>

<h1>DISCOVER WHAT TO WATCH NEXT.</h1>

<p>
WatchNext helps users discover movies, TV shows, books, and entertainment recommendations through interactive tools, reviews, search features, and personalized experiences all within one cinematic platform.
</p>
        </p>
        <div class="hero-buttons">
          <a class="btn" href="calculator.php">Open Calculator</a>
          <a class="btn btn-outline" href="bookfinder.php">Try Book Finder</a>
        </div>
      </div>
      <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1200&q=80" alt="Movie theater seats">
      </div>
    </section>

    <h2 class="section-title">Explore the Platform</h2>
    <div class="highlight-line"></div>
    <p class="section-subtitle">WatchNext combines entertainment discovery, interactive tools, and community-driven features into one seamless cinematic experience.</p>

    <section class="cards">
      <div class="card">
        <div class="card-icon">🧮</div>
        <h3>Utility Calculator</h3>
        <p>Perform quick calculations instantly using our sleek built-in utility tool designed for speed and simplicity.</p>
        <br><a class="btn" href="calculator.php">View App</a>
      </div>
      <div class="card">
        <div class="card-icon">🎓</div>
        <h3>Community Directory</h3>
        <p>Browse and manage user profiles through a connected directory experience powered by dynamic data integration.</p>
        <br><a class="btn" href="students.php">View App</a>
      </div>
      <div class="card">
        <div class="card-icon">💬</div>
        <h3>Community Lounge</h3>
        <p>Leave messages, share thoughts, and interact with the WatchNext community in a live social space.</p>
        <br><a class="btn" href="guestbook.php">View App</a>
      </div>
      <div class="card">
        <div class="card-icon">📚</div>
        <h3>Discover Books</h3>
        <p>Search and explore curated books dynamically through a fast interactive discovery experience.</p>
        <br><a class="btn" href="bookfinder.php">View App</a>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
