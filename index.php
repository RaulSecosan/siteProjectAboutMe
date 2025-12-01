<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Raul Secoșan – Acasă</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <!-- Style -->
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>

  <body>
    <?php require_once "config.php"; ?>

    <!-- NAVBAR -->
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
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENIU -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">

        <!-- Links -->
        <li class="nav-item">
          <a class="nav-link" href="index.php">Acasă</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="cv.php">CV</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="hobby.php">Hobby</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>

        <!-- ZONĂ AUTH -->
        <?php if (is_logged_in()): ?>

          <!-- User logat -->
          <li class="nav-item d-flex align-items-center ms-lg-3">
            <span class="navbar-text text-light small">
              Bun venit, 
              <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </span>
          </li>

          <li class="nav-item ms-lg-2">
            <a class="btn btn-sm btn-outline-light" href="logout.php">
              Logout
            </a>
          </li>

        <?php else: ?>

          <!-- Nu esti logat -->
          <li class="nav-item ms-lg-3">
            <a class="nav-link" href="login.php">Login</a>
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


    <!-- HERO, sectiunea de prezentare de pe pagina principala -->
    <!-- <header class="hero-section py-5"> -->
    <header class="hero-section">
      <div class="container">
        <!-- g-4 spatiu intre coloane -->
        <div class="row align-items-center g-4">
          <div class="col-lg-7">
            <h1 class="display-4 fw-bold mb-3">Salut, sunt Raul.</h1>

            <p class="lead mb-4 text-muted-light">
              Sunt pasionat de tehnologie, rețelistică și proiecte hardware.
              Creez soluții funcționale, moderne și bine optimizate, orientate
              spre simplitate și performanță
            </p>

            <a href="cv.html" class="btn btn-primary btn-lg me-2">Vezi CV</a>
            <a href="hobby.html" class="btn btn-outline-light btn-lg">
              Galerie hobby
            </a>
          </div>

          <div class="col-lg-5 text-center">
            <div class="hero-img-wrapper mx-auto">
              <img
                src="assets/img/profile.jpg"
                class="hero-img"
                alt="Profil Raul Secoșan"
              />
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- CARDURI -->
    <main class="py-5">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card custom-card h-100">
              <div class="card-body">
                <h5 class="card-title">Experiență</h5>
                <p class="card-text">
                  Telecommunications & Network Technician la Smart Network
                  Consulting și am parcurs programe precum Savnet Network
                  Automation Academy.
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card custom-card h-100">
              <div class="card-body">
                <h5 class="card-title">Proiecte</h5>
                <p class="card-text">
                  IoT-based smart home app (React Native + Arduino + Firebase)
                  și aplicație web pentru învățarea limbii engleze, realizată cu
                  React + Firebase.
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card custom-card h-100">
              <div class="card-body">
                <h5 class="card-title">Obiective</h5>
                <p class="card-text">
                  Să combin partea de rețelistică și hardware cu interfețe web
                  moderne, clare și ușor de înțeles pentru utilizatori reali și
                  scenarii practice.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- FOOTER -->
    <footer class="py-4 text-center text-muted-light">
      <div class="container small">
        © 2025 Raul Secoșan · Proiect HTML & Bootstrap
      </div>
    </footer>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
