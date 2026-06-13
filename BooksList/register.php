<?php
session_start();
require_once 'connection.php';

if (isset($_SESSION['korisnik_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $lozinka = $_POST['lozinka'];

    if (empty($email) || empty($lozinka)) {
        $error = "Molimo unesite email i lozinku.";
    } else {
        $stmt = $conn->prepare("SELECT id, ime, lozinka, uloga FROM korisnici WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($lozinka, $row['lozinka'])) {
                $_SESSION['korisnik_id'] = $row['id'];
                $_SESSION['ime'] = $row['ime'];
                $_SESSION['uloga'] = $row['uloga'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Pogrešna lozinka.";
            }
        } else {
            $error = "Korisnik sa tim emailom ne postoji.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookTracker - Prijava</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="index.php" class="auth-logo">📚 BookTracker</a>
            <h2>Dobrodošao nazad</h2>
            <p>Unesi svoje podatke da pristupiš biblioteci.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert-message" style="margin-bottom: 20px;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email adresa</label>
                <input type="email" id="email" name="email" placeholder="ime@primjer.com">
            </div>
            <div class="form-group">
                <label for="lozinka">Lozinka</label>
                <input type="password" id="lozinka" name="lozinka" placeholder="Unesi lozinku">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Prijavi se</button>
        </form>

        <div class="auth-footer">
            <p>Nemaš nalog? <a href="register.php">Kreiraj ga ovdje</a></p>
        </div>
    </div>
</div>
</body>
</html>