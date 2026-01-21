<?php
require_once "config.php";

$mesaj = "";

if (isset($_POST['login'])) {
  $usern = trim($_POST['username']);
  $pass  = trim($_POST['password']);

  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $usern);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if ($user && password_verify($pass, $user['password'])) {
    // salvăm userul în sesiune
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['user_type'] = $user['user_type'];

    header("Location: index.php");
    exit;
  } else {
    $mesaj = "Username sau parolă greșită.";
  }
}
?>
<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Login</title>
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

    <main class="page-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-6 col-lg-5">
            <div class="contact-card p-4">
              <h1 class="mb-3">Login</h1>

              <?php if ($mesaj !== ""): ?>
                <div class="alert alert-danger py-2"><?php echo $mesaj; ?></div>
              <?php endif; ?>

              <form method="post">
                <div class="mb-3">
                  <label class="form-label">Username</label>
                  <input type="text" name="username" class="form-control" />
                </div>

                <div class="mb-3">
                  <label class="form-label">Parolă</label>
                  <input type="password" name="password" class="form-control" />
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100">
                  Intră în cont
                </button>

                <p class="mt-3 mb-0 text-muted-light">
                  Nu ai cont?
                  <a href="register.php">Creează unul nou</a>.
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
