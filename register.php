<?php
require_once "config.php";

$mesaj = "";

if (isset($_POST['register'])) {
  $first = trim($_POST['first_name']);
  $last  = trim($_POST['last_name']);
  $usern = trim($_POST['username']);
  $pass  = trim($_POST['password']);

  if ($first === "" || $last === "" || $usern === "" || $pass === "") {
    $mesaj = "Te rog completează toate câmpurile.";
  } else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
      "INSERT INTO users(first_name,last_name,username,password,user_type)
       VALUES(?,?,?,?, 'user')"
    );
    $stmt->bind_param("ssss", $first, $last, $usern, $hash);

    if ($stmt->execute()) {
      $mesaj = "Cont creat cu succes! Acum te poți loga.";
    } else {
      $mesaj = "Eroare la înregistrare: " . $conn->error;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Înregistrare utilizator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <!-- Stil -->
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <div class="container">
        <a class="navbar-brand" href="index.php">RS</a>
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
              <a class="nav-link" href="contact.php">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- CONȚINUT -->
    <main class="page-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-6 col-lg-5">
            <div class="contact-card">
              <h1 class="mb-6">Înregistrare</h1>

              <?php if ($mesaj !== ""): ?>
                <div class="alert alert-info py-2"><?php echo $mesaj; ?></div>
              <?php endif; ?>

              <form method="post">
                <div class="mb-3">
                  <label class="form-label">Prenume</label>
                  <input type="text" name="first_name" class="form-control" />
                </div>

                <div class="mb-3">
                  <label class="form-label">Nume</label>
                  <input type="text" name="last_name" class="form-control" />
                </div>

                <div class="mb-3">
                  <label class="form-label">Username</label>
                  <input type="text" name="username" class="form-control" />
                </div>

                <div class="mb-3">
                  <label class="form-label">Parolă</label>
                  <input type="password" name="password" class="form-control" />
                </div>

                <button type="submit" name="register" class="btn btn-primary w-100">
                  Creează cont
                </button>

                <p class="mt-3 mb-0 text-muted-light">
                  Ai deja cont?
                  <a href="login.php">Mergi la login</a>.
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
