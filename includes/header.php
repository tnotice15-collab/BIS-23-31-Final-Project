<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function activePage($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}
?>
<header>
  <nav>
    <div class="logo-wrap">
      <div class="logo-icon"></div>
      <div>
        <div class="logo-title">WatchNext</div>
        <div class="logo-sub">Final Web Application</div>
      </div>
    </div>
    <div class="nav-links">
      <a class="<?php echo activePage('index.php', $currentPage); ?>" href="index.php">Home</a>
      <a class="<?php echo activePage('calculator.php', $currentPage); ?>" href="calculator.php">Calculator</a>
      <a class="<?php echo activePage('students.php', $currentPage); ?>" href="students.php">Student Directory</a>
      <a class="<?php echo activePage('guestbook.php', $currentPage); ?>" href="guestbook.php">Guestbook</a>
      <a class="<?php echo activePage('bookfinder.php', $currentPage); ?>" href="bookfinder.php">Book Finder</a>
    </div>
  </nav>
</header>
