<?php
require_once "config.php";

// dacă nu e logat, nu are ce vedea
if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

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
  <meta charset="UTF-8">
  <title>CV</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<main class="page-section">
  <div class="container">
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
    <div class="contact-card">
      <h2 class="h5 mb-3">Experiență profesională</h2>

      <?php if (!$experiente || $experiente->num_rows === 0): ?>
        <p class="text-muted">Nu există experiență profesională introdusă.</p>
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

  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
