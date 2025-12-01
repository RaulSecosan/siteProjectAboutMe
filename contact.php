<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Raul Secoșan – Contact</title>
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
              <a class="nav-link" href="hobby.php">Hobby</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="contact.php">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <?php
     $nume = "Raul";
      echo $nume."<br/>";
      $listaEducatie = [
        ["nume_institutie" => "UPT", 
        "an_inceput" => 2025, 
        "an_sfarsit" => 2027
        ],

        ["nume_institutie" => "Vest", 
        "an_inceput" => 2022, 
        "an_sfarsit" => 2025
        ],
      ];
      // var_dump($listaEducatie);

      // foreach($listaEducatie as $elementEducatie){
      //   echo "<p> $elementEducatie </p>";
      // }

        foreach($listaEducatie as $elementEducatie){
          foreach($elementEducatie as $educatie){
            echo $educatie. "/br";
          }
        // var_dump($elementEducatie);
        // echo "<br/>";
      }
      // echo $listaEducatie["nume_institutie"];

     ?>
    <!-- CONTINUT -->
    <main class="page-section">
      <div class="container">
        <h1 class="mb-3">Contact</h1>

        <div class="row g-4">
          <div class="col-lg-6">
            <form id="contactForm" class="bg-dark-soft p-4">
              <div class="mb-3">
                <label for="name" class="form-label">Nume</label>
                <input
                  type="text"
                  class="form-control"
                  id="name"
                  placeholder="Introduceți numele"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input
                  type="email"
                  class="form-control"
                  id="email"
                  placeholder="exemplu@email.com"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="message" class="form-label">Mesaj</label>
                <textarea
                  class="form-control"
                  id="message"
                  rows="4"
                  placeholder="Scrieți mesajul aici..."
                  required
                ></textarea>
              </div>

              <button type="submit" class="btn btn-primary">
                Trimite mesaj
              </button>

              <p id="formMessage" class="mt-3 small text-success d-none">
                Mulțumesc! Formularul a fost trimis.
              </p>
            </form>
          </div>

          <div class="col-lg-6">
            <h2 class="h4 mb-3">Date de contact</h2>
            <p class="text-muted-light">
              Pentru colaborări, întrebări sau idei de proiect, mă poți contacta
              folosind formularul sau datele de mai jos.
            </p>

            <ul class="list-unstyled text-muted-light mb-3">
              <li><strong>Locație:</strong> Timișoara, România</li>
              <li><strong>Telefon:</strong> (+4) 0757 437 908</li>
              <li><strong>E-mail:</strong> raulalin_2001@yahoo.com</li>
            </ul>
          </div>
        </div>
      </div>
    </main>

    <footer class="py-4 text-center text-muted-light">
      <div class="container small">© 2025 Raul Secoșan · Pagina de contact</div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
