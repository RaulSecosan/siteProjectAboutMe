<!-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="index.php">Raul</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Acasă</a></li>
        <li class="nav-item"><a class="nav-link" href="cv.php">CV</a></li>
        <li class="nav-item"><a class="nav-link" href="hobby.php">Hobby</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav> -->


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">

    <!-- LOGO -->
    <a class="navbar-brand" href="index.php">Raul Secosan</a>

    <!-- BUTON -->
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#mainNavbar"
      aria-controls="mainNavbar"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENIU -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">

        <!-- Links -->
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
            Acasă
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'cv.php' ? 'active' : '' ?>" href="cv.php">
            CV
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'hobby.php' ? 'active' : '' ?>" href="hobby.php">
            Hobby
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">
            Contact
          </a>
        </li>

        <!-- ZONĂ AUTH -->
        <?php if (function_exists('is_logged_in') && is_logged_in()): ?>

          <li class="nav-item d-flex align-items-center ms-lg-3">
            <span class="navbar-text text-light small">
              Bun venit,
              <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
            </span>
          </li>

          <li class="nav-item ms-lg-2">
            <a class="btn btn-sm btn-outline-light" href="logout.php">Logout</a>
          </li>

        <?php else: ?>

          <li class="nav-item ms-lg-3">
            <a class="nav-link <?= $currentPage === 'login.php' ? 'active' : '' ?>" href="login.php">
              Login
            </a>
          </li>

          <li class="nav-item ms-lg-1">
            <a class="btn btn-sm btn-primary" href="register.php">
              Register
            </a>
          </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>