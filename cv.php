<?php
require_once "config.php";

// dacă nu e logat, nu are ce vedea
// if (!is_logged_in()) {
//     header("Location: login.php");
//     exit;
// }

$uid = (int)$_SESSION['user_id'];

/* =========================
   CREATE – adăugare experiență (ADMIN, doar pentru el)
   ========================= */
if (is_admin() && isset($_POST['add_exp'])) {
    $an_inceput = (int)$_POST['an_inceput'];
    $an_sfarsit = (int)$_POST['an_sfarsit'];
    $firma      = trim($_POST['firma']);
    $pozitie    = trim($_POST['pozitie']);
    $oras       = trim($_POST['oras']);

    $stmt = $conn->prepare("
        INSERT INTO experienta_profesionala
        (user_id, an_inceput, an_sfarsit, firma, pozitie, oras)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iiisss", $uid, $an_inceput, $an_sfarsit, $firma, $pozitie, $oras);
    $stmt->execute();
}

/* =========================
   DELETE – ștergere experiență (ADMIN, doar dacă e a lui)
   ========================= */
if (is_admin() && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM experienta_profesionala WHERE id = $id AND user_id = $uid");
}

/* =========================
   UPDATE – modificare experiență (ADMIN, doar dacă e a lui)
   ========================= */
if (is_admin() && isset($_POST['update_exp'])) {
    $id         = (int)$_POST['id'];
    $an_inceput = (int)$_POST['an_inceput'];
    $an_sfarsit = (int)$_POST['an_sfarsit'];
    $firma      = trim($_POST['firma']);
    $pozitie    = trim($_POST['pozitie']);
    $oras       = trim($_POST['oras']);

    $stmt = $conn->prepare("
        UPDATE experienta_profesionala
        SET an_inceput = ?, an_sfarsit = ?, firma = ?, pozitie = ?, oras = ?
        WHERE id = ? AND user_id = ?
    ");
    $stmt->bind_param("iisssii", $an_inceput, $an_sfarsit, $firma, $pozitie, $oras, $id, $uid);
    $stmt->execute();
}

/* =========================
   READ – întotdeauna doar experiențele userului logat
   ========================= */
$experiente = $conn->query("
    SELECT * FROM experienta_profesionala
    WHERE user_id = $uid
    ORDER BY an_sfarsit DESC, an_inceput DESC
");
?>

<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Raul Secoșan – CV</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>

  <body>
    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>

    <!-- CONTINUT CV -->
    <main class="page-section">
      <div class="container">
        <!-- DESPRE MINE + CARD CONTACT -->
        <section class="mb-5">
          <div class="row g-4 align-items-center">
            <div class="col-lg-8">
              <h1 class="mb-2">Curriculum Vitae</h1>
              <p class="lead text-muted-light mb-3">
                Telecommunications & Network Technician, cu background în
                Electronică și Telecomunicații și interes pentru proiecte web,
                IoT și automatizări.
              </p>
              <p class="mb-0 text-muted-light">
                Abordez proiectele practic: de la configurare de echipamente de
                rețea până la prototipuri de aplicații și simulări pentru
                prezentare.
              </p>
            </div>

            <div class="col-lg-4">
              <div class="contact-card p-3">
                <h5 class="mb-3">Date de contact</h5>
                <p class="mb-1"><strong>Locație:</strong> Timișoara, România</p>
                <p class="mb-1"><strong>Telefon:</strong> (+4) 0757 437 908</p>
                <p class="mb-1">
                  <strong>E-mail:</strong> raulalin_2001@yahoo.com
                </p>
                <p class="mb-1">
                  <strong>Naționalitate:</strong> Română
                </p>
                <p class="mb-0">
                  <strong>Limbi:</strong> Română (nativă), Engleză (B1)
                </p>
              </div>
            </div>
          </div>
        </section>

        <!-- EXPERIENȚĂ + EDUCAȚIE -->
          <h1 class="mb-4">Experiență profesională</h1>

    <!-- FORMULAR – DOAR ADMIN -->
    <?php if (is_admin()): ?>
      <div class="contact-card mb-5">
        <h2 class="h5 mb-3">Adaugă experiență</h2>

        <form method="post">
          <div class="row g-3">
            <div class="col-md-2">
              <input type="number" name="an_inceput" class="form-control" placeholder="An început" required>
            </div>
            <div class="col-md-2">
              <input type="number" name="an_sfarsit" class="form-control" placeholder="An sfârșit" required>
            </div>
            <div class="col-md-3">
              <input type="text" name="firma" class="form-control" placeholder="Firmă" required>
            </div>
            <div class="col-md-3">
              <input type="text" name="pozitie" class="form-control" placeholder="Poziție" required>
            </div>
            <div class="col-md-2">
              <input type="text" name="oras" class="form-control" placeholder="Oraș" required>
            </div>
          </div>

          <button type="submit" name="add_exp" class="btn btn-primary mt-3">Adaugă</button>
        </form>
      </div>
    <?php endif; ?>

    <!-- LISTA EXPERIENȚELOR -->
    <div class="contact-card p-4 mb-5">
      <h2 class="h5 mb-3">Experiență profesională din DB pe fiecare user</h2>

      <?php if (!$experiente || $experiente->num_rows === 0): ?>
        <p class="text-muted">Nu există experiență profesională introdusă sau nu sunteti logat</p>
      <?php endif; ?>

      <?php if ($experiente): ?>
        <?php while ($row = $experiente->fetch_assoc()): ?>
          <?php $collapseId = "editExp_" . (int)$row['id']; ?>

          <div class="card mb-3">
            <div class="card-body">

              <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                  <strong><?php echo (int)$row['an_inceput']; ?> – <?php echo (int)$row['an_sfarsit']; ?></strong><br>
                  <?php echo htmlspecialchars($row['pozitie']); ?> – <?php echo htmlspecialchars($row['firma']); ?>
                  (<?php echo htmlspecialchars($row['oras']); ?>)
                </div>

                <?php if (is_admin()): ?>
                  <div class="d-flex gap-2">
                    <button
                      class="btn btn-sm btn-outline-light"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#<?php echo $collapseId; ?>"
                    >
                      Editează
                    </button>

                    <a
                      class="btn btn-sm btn-danger"
                      href="cv.php?delete=<?php echo (int)$row['id']; ?>"
                      onclick="return confirm('Sigur ștergi această experiență?');"
                    >
                      Șterge
                    </a>
                  </div>
                <?php endif; ?>
              </div>

              <?php if (is_admin()): ?>
                <div class="collapse mt-3" id="<?php echo $collapseId; ?>">
                  <div class="border-top pt-3">
                    <form method="post">
                      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">

                      <div class="row g-2">
                        <div class="col-md-2">
                          <input type="number" name="an_inceput" class="form-control form-control-sm"
                                 value="<?php echo (int)$row['an_inceput']; ?>">
                        </div>
                        <div class="col-md-2">
                          <input type="number" name="an_sfarsit" class="form-control form-control-sm"
                                 value="<?php echo (int)$row['an_sfarsit']; ?>">
                        </div>
                        <div class="col-md-3">
                          <input type="text" name="firma" class="form-control form-control-sm"
                                 value="<?php echo htmlspecialchars($row['firma']); ?>">
                        </div>
                        <div class="col-md-3">
                          <input type="text" name="pozitie" class="form-control form-control-sm"
                                 value="<?php echo htmlspecialchars($row['pozitie']); ?>">
                        </div>
                        <div class="col-md-2">
                          <input type="text" name="oras" class="form-control form-control-sm"
                                 value="<?php echo htmlspecialchars($row['oras']); ?>">
                        </div>
                      </div>

                      <div class="mt-2 d-flex gap-2">
                        <button type="submit" name="update_exp" class="btn btn-sm btn-success">Salvează</button>
                        <button type="button" class="btn btn-sm btn-secondary"
                                data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>">
                          Anulează
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              <?php endif; ?>

            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>

        <section class="mb-5">
          <div class="row g-4">
            <div class="col-lg-6">
              <h2 class="h4 mb-3">Experiență profesională</h2>

              <div class="list-group list-group-flush custom-list">
                <div class="list-group-item">
                  <h5 class="mb-1">
                    Telecommunications & Network Technician
                  </h5>
                  <p class="small mb-1 text-muted-light">
                    /2025 – Prezent · Smart Network Consulting
                  </p>
                  <p class="mb-0 text-muted-light">
                    Configurare, depanare și mentenanță pentru echipamente de
                    rețea și soluții de comunicații radio pentru clienți.
                  </p>
                </div>

                <div class="list-group-item">
                  <h5 class="mb-1">Network Automation Academy</h5>
                  <p class="small mb-1 text-muted-light">
                    08/2024 – 10/2024 · Savnet
                  </p>
                  <p class="mb-0 text-muted-light">
                    Program intensiv axat pe CCNA și automatizare de rețea, cu
                    laboratoare practice.
                  </p>
                </div>

                <div class="list-group-item">
                  <h5 class="mb-1">Work and Travel Program</h5>
                  <p class="small mb-1 text-muted-light">
                    06/2023 – 09/2023 · Montana, SUA
                  </p>
                  <p class="mb-0 text-muted-light">
                    Experiență internațională, lucru în echipă și adaptare la un
                    mediu nou.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <h2 class="h4 mb-3">Educație & cursuri</h2>

              <div class="list-group list-group-flush custom-list">
                <div class="list-group-item">
                  <h5 class="mb-1">
                    Politehnica University of Timișoara – ETcTI
                  </h5>
                  <p class="small mb-1 text-muted-light">
                    09/2020 – 02/2025 · Facultatea de Electronică,
                    Telecomunicații și Tehnologii Informaționale
                  </p>
                  <p class="mb-0 text-muted-light">
                    Absolvent, cu proiecte orientate spre IoT și aplicații web.
                  </p>
                </div>

                <div class="list-group-item">
                  <h5 class="mb-1">SAVNET – Cisco CCNA M1 & M2</h5>
                  <p class="small mb-1 text-muted-light">
                    Introduction to Networks · Switching, Routing and Wireless
                    Essentials
                  </p>
                  <p class="mb-0 text-muted-light">
                    Baze solide de rețelistică, topologii, routing și switching.
                  </p>
                </div>

                <div class="list-group-item">
                  <h5 class="mb-1">Alte cursuri relevante</h5>
                  <p class="mb-0 text-muted-light">
                    Python Essentials, curs Full-Stack Developer (Codecool), C#
                    Fundamentals (Veoneer), maraton HTML & CSS (GOIT), program
                    psihopedagogic – Nivel I.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- COMPETENȚE + PROIECTE -->
        <section>
          <div class="row g-4">
            <div class="col-lg-6">
              <h2 class="h4 mb-3">Competențe tehnice</h2>
              <div class="row">
                <div class="col-6">
                  <ul class="list-unstyled text-muted-light mb-0">
                    <li>HTML, CSS, Bootstrap</li>
                    <li>JavaScript</li>
                    <li>React</li>
                    <li>React Native</li>
                    <li>Python</li>
                  </ul>
                </div>
                <div class="col-6">
                  <ul class="list-unstyled text-muted-light mb-0">
                    <li>Cisco Networking (CCNA)</li>
                    <li>Figma</li>
                    <li>SketchUp 2D & 3D</li>
                    <li>Draw.io</li>
                  </ul>
                </div>
              </div>

              <h3 class="h5 mt-4">Soft skills</h3>
              <ul class="list-unstyled text-muted-light mb-0">
                <li>Comunicare</li>
                <li>Atenție la detalii</li>
                <li>Lucru în echipă & independent</li>
              </ul>
            </div>

            <div class="col-lg-6">
              <h2 class="h4 mb-3">Proiecte personale</h2>

              <div class="mb-3">
                <h5 class="mb-1">IoT-based Smart Home Control App</h5>
                <p class="small mb-1 text-muted-light">
                  React Native · Arduino · Firebase
                </p>
                <p class="mb-1 text-muted-light">
                  Aplicație mobilă care integrează senzori de foc, gaz, ploaie,
                  mișcare, magnetici, temperatură și umiditate. Permite monitorizare
                  în timp real și acțiuni automatizate.
                </p>
                <a
                  href="https://github.com/RaulSecosan/homeControlSystem.git"
                  target="_blank"
                  class="small"
                  >Vezi proiect pe GitHub</a
                >
              </div>

              <div>
                <h5 class="mb-1">
                  Mobile-Optimized Web App for English Language
                </h5>
                <p class="small mb-1 text-muted-light">React · Firebase</p>
                <p class="mb-1 text-muted-light">
                  Aplicație web pentru învățarea limbii engleze prin categorii și
                  imagini sugestive, gândită să fie ușor de folosit de pe telefon.
                </p>
                <a
                  href="https://github.com/RaulSecosan/englishWebFirstHosted.git"
                  target="_blank"
                  class="small"
                  >Vezi proiect pe GitHub</a
                >
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>

    <footer class="py-4 text-center text-muted-light">
      <div class="container small">
        © 2025 Raul Secoșan · CV 
      </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
