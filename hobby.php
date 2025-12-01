<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Raul Secoșan – Hobby & Galerie foto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-dark shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">Raul Secoșan</a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#mainNavbar"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Acasă</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="cv.php">CV</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="hobby.php">Hobby</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.php">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- CONTINUT -->
    <main class="page-section">
      <div class="container">
        <h1 class="mb-3">Hobby & Galerie foto</h1>
        <p class="text-muted-light mb-4">
          Îmi place să experimentez cu imprimare 3D, Arduino, proiecte DIY,
          tenis de masă. Mai jos este o mică selecție de imagini reprezentative.
        </p>

        <div class="row g-3">
          <div class="col-6 col-md-3">
            <img
              src="assets/img/printing3d.png"
              class="img-fluid gallery-thumb"
              data-full="assets/img/printing3d.png"
              alt="Imprimare 3D"
            />
          </div>
          <div class="col-6 col-md-3">
            <img
              src="assets/img/tennis.png"
              class="img-fluid gallery-thumb"
              data-full="assets/img/tennis.png"
              alt="Tenis de masă"
            />
          </div>
          <div class="col-6 col-md-3">
            <img
              src="assets/img/drone.png"
              class="img-fluid gallery-thumb"
              data-full="assets/img/drone.png"
              alt="Zbor cu drona"
            />
          </div>
          <div class="col-6 col-md-3">
            <img
              src="assets/img/arduino.png"
              class="img-fluid gallery-thumb"
              data-full="assets/img/arduino.png"
              alt="Proiect cu Arduino"
            />
          </div>
        </div>
      </div>
    </main>

    <!-- MODAL GALERIE -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-body p-0">
            <img
              id="galleryModalImg"
              src=""
              alt="Imagine galerie"
              class="img-fluid w-100"
            />
          </div>
        </div>
      </div>
    </div>

    <footer class="py-4 text-center text-muted-light">
      <div class="container small">
        © 2025 Raul Secoșan · Hobby & Galerie foto
      </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
