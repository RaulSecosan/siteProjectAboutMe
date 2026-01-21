<?php
require_once "config.php";

$mesaj = "";

/*
   Director pentru upload:
   - $uploadDirUrl  -> pentru link în browser (relativ)
   - $uploadDirFs   -> pentru sistemul de fișiere (absolut)
*/
$uploadDirUrl = "uploads/";                     // ce punem în DB / <a href>
$uploadDirFs  = __DIR__ . "/uploads/";          // calea reală pe disc

if (!is_dir($uploadDirFs)) {
    mkdir($uploadDirFs, 0777, true);
}

/*
   CREATE – trimitere mesaj prin formularul de contact
*/
if (isset($_POST['send_message'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($name === "" || $email === "" || $subject === "" || $message === "") {
        $mesaj = "Te rog completează toate câmpurile.";
    } else {
        $filePath   = null;    // ce ajunge în DB (ex: uploads/xyz.png)
        $uploadInfo = "";

        // Upload fișier (opțional)
        if (isset($_FILES['upload_file']) && $_FILES['upload_file']['name'] !== "") {

            if ($_FILES['upload_file']['error'] === UPLOAD_ERR_OK) {
                $originalName = basename($_FILES['upload_file']['name']);
                $safeName  = preg_replace("/[^A-Za-z0-9._-]/", "_", $originalName);
                $filename  = time() . "_" . $safeName;

                // cale completă pe disc
                $targetFileFs  = $uploadDirFs . $filename;
                // cale relativă pentru browser/DB
                $targetFileUrl = $uploadDirUrl . $filename;

                if (move_uploaded_file($_FILES['upload_file']['tmp_name'], $targetFileFs)) {
                    $filePath   = $targetFileUrl;
                    $uploadInfo = " (Fișier încărcat: $filename)";
                } else {
                    // mesaj de debug minimal
                    $uploadInfo = " (Nu am reușit să mut fișierul în uploads/, writable: " .
                        (is_writable($uploadDirFs) ? "DA" : "NU") . ")";
                }
            } else {
                $uploadInfo = " (Eroare la upload, cod: " . $_FILES['upload_file']['error'] . ")";
            }
        }

        $stmt = $conn->prepare("
            INSERT INTO comments (name, email, subject, message, file_path)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssss", $name, $email, $subject, $message, $filePath);

        if ($stmt->execute()) {
            $mesaj = "Mesajul a fost trimis și salvat." . $uploadInfo;
        } else {
            $mesaj = "Eroare la salvare: " . $conn->error;
        }
    }
}

/* DELETE – doar admin */
if (is_admin() && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM comments WHERE id = $id");
}

/* UPDATE – doar admin */
if (is_admin() && isset($_POST['update_comment'])) {
    $id      = (int)$_POST['id'];
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("
        UPDATE comments
        SET name = ?, email = ?, subject = ?, message = ?
        WHERE id = ?
    ");
    $stmt->bind_param("ssssi", $name, $email, $subject, $message, $id);
    $stmt->execute();
}

/* READ – comentarii */
$comentarii = $conn->query("SELECT * FROM comments ORDER BY created_at DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <title>Contact</title>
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

    <!-- CONȚINUT -->
    <main class="page-section">
      <div class="container">
        <h1 class="mb-4">Contact</h1>

        <?php if ($mesaj !== ""): ?>
          <div class="alert alert-info py-2"><?php echo $mesaj; ?></div>
        <?php endif; ?>

        <div class="row">
          <!-- FORMULAR CONTACT -->
          <div class="col-lg-7 mb-4 ">
            <div class="contact-card p-4">
              <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                  <label class="form-label">Nume</label>
                  <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Introduceți numele"
                  />
                </div>

                <div class="mb-3">
                  <label class="form-label">E-mail</label>
                  <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="exemplu@email.com"
                  />
                </div>

                <div class="mb-3">
                  <label class="form-label">Subiect</label>
                  <input
                    type="text"
                    name="subject"
                    class="form-control"
                    placeholder="Introdu subiectul mesajului"
                  />
                </div>

                <div class="mb-3">
                  <label class="form-label">Mesaj</label>
                  <textarea
                    name="message"
                    class="form-control"
                    rows="5"
                    placeholder="Scrieți mesajul aici..."
                  ></textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label">Atașează fișier (opțional)</label>
                  <input type="file" name="upload_file" class="form-control" />
                </div>

                <button type="submit" name="send_message" class="btn btn-primary">
                  Trimite mesaj
                </button>
              </form>
            </div>
          </div>

          <!-- DATE DE CONTACT -->
          <div class="col-lg-5 mb-4">
            <div class="contact-card p-4">
              <h2 class="h4 mb-3">Date de contact</h2>
              <p class="text-muted-light">
                Pentru colaborări, întrebări sau idei de proiect, mă poți contacta folosind
                formularul sau datele de mai jos.
              </p>

              <p><strong>Locație:</strong> Timișoara, România</p>
              <p><strong>Telefon:</strong> (+4) 0757 437 908</p>
              <p><strong>E-mail:</strong> raulalin_2001@yahoo.com</p>
            </div>
          </div>
        </div>

        <!-- MESAJELE PRIMITE -->
        <div class="row mt-5">
          <div class="col-lg-10">
            <div class="contact-card">
              <h2 class="h5 mb-3">Mesaje primite (comentarii)</h2>

              <?php if ($comentarii->num_rows === 0): ?>
                <p class="text-muted mb-0">Nu există comentarii încă.</p>
              <?php endif; ?>

              <?php while ($row = $comentarii->fetch_assoc()): ?>
                <div class="card mb-3">
                  <div class="card-body">
                    <h5 class="card-title mb-1">
                      <?php echo htmlspecialchars($row['subject']); ?>
                    </h5>
                    <h6 class="card-subtitle mb-1 text-muted">
                      <?php echo htmlspecialchars($row['name']); ?>
                      (<?php echo htmlspecialchars($row['email']); ?>)
                      – <?php echo $row['created_at']; ?>
                    </h6>

                    <p class="card-text mb-2">
                      <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                    </p>

                    <?php if (!empty($row['file_path'])): ?>
                      <p class="mb-2">
                        <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">
                          Descarcă fișier atașat
                        </a>
                      </p>
                    <?php endif; ?>

                    <?php if (is_admin()): ?>
                      <form method="post" class="border-top pt-3 mt-3">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />

                        <div class="row g-2 mb-2">
                          <div class="col-md-3">
                            <input
                              type="text"
                              name="name"
                              class="form-control form-control-sm"
                              value="<?php echo htmlspecialchars($row['name']); ?>"
                            />
                          </div>
                          <div class="col-md-3">
                            <input
                              type="email"
                              name="email"
                              class="form-control form-control-sm"
                              value="<?php echo htmlspecialchars($row['email']); ?>"
                            />
                          </div>
                          <div class="col-md-6">
                            <input
                              type="text"
                              name="subject"
                              class="form-control form-control-sm"
                              value="<?php echo htmlspecialchars($row['subject']); ?>"
                            />
                          </div>
                        </div>

                        <div class="mb-2">
                          <input
                            type="text"
                            name="message"
                            class="form-control form-control-sm"
                            value="<?php echo htmlspecialchars($row['message']); ?>"
                          />
                        </div>

                        <div class="mt-1">
                          <button
                            type="submit"
                            name="update_comment"
                            class="btn btn-sm btn-success"
                          >
                            Salvează
                          </button>
                          <a
                            href="contact.php?delete=<?php echo $row['id']; ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Sigur ștergi acest comentariu?');"
                          >
                            Șterge
                          </a>
                        </div>
                      </form>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
