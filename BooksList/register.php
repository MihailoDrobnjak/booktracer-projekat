<?php
session_start();
require_once 'connection.php';

if (isset($_SESSION['korisnik_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ime = trim($_POST['ime']);
    $email = trim($_POST['email']);
    $lozinka = $_POST['lozinka'];
    $potvrda = $_POST['potvrda_lozinke'];

    if (empty($ime) || empty($email) || empty($lozinka) || empty($potvrda)) {
        $error = "Sva polja su obavezna.";
    } elseif ($lozinka !== $potvrda) {
        $error = "Lozinke se ne poklapaju.";
    } elseif (strlen($lozinka) < 6) {
        $error = "Lozinka mora imati najmanje 6 karaktera.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM korisnici WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Korisnik sa ovim emailom već postoji!";
        } else {
            $hashed_password = password_hash($lozinka, PASSWORD_DEFAULT);

            $insert = $conn->prepare("INSERT INTO korisnici (ime, email, lozinka) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $ime, $email, $hashed_password);

            if ($insert->execute()) {
                $success = "Uspješna registracija! Sada se možete prijaviti.";
            } else {
                $error = "Došlo je do greške prilikom registracije.";
            }
            $insert->close();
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
    <title>BookTracker - Registracija</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="index.php" class="auth-logo">📚 BookTracker</a>
            <h2>Kreiraj svoj nalog</h2>
            <p>Započni svoje čitalačko putovanje već danas.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert-message" style="margin-bottom: 20px;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert-message" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724; margin-bottom: 20px;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="ime">Ime i prezime</label>
                <input type="text" id="ime" name="ime" placeholder="Npr. Ana Jovanović">
            </div>
            <div class="form-group">
                <label for="email">Email adresa</label>
                <input type="email" id="email" name="email" placeholder="ime@primjer.com">
            </div>
            <div class="form-group">
                <label for="lozinka">Lozinka</label>
                <input type="password" id="lozinka" name="lozinka" placeholder="Minimalno 6 karaktera">
            </div>
            <div class="form-group">
                <label for="potvrda_lozinke">Potvrdi lozinku</label>
                <input type="password" id="potvrda_lozinke" name="potvrda_lozinke" placeholder="Ponovi lozinku">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Registruj se</button>
        </form>

        <div class="auth-footer">
            <p>Već imaš nalog? <a href="login.php">Prijavi se ovdje</a></p>
        </div>
    </div>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value.trim();
        const lozinka = document.getElementById('lozinka').value;

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Greška klijentske validacije: Email nije u ispravnom formatu!');
            return;
        }

        const passRegex = /^(?=.*[0-9])[a-zA-Z0-9!@#$%^&*]{6,}$/;
        if (!passRegex.test(lozinka)) {
            e.preventDefault();
            alert('Greška klijentske validacije: Lozinka mora imati barem 6 karaktera i sadržati najmanje jedan broj!');
            return;
        }
    });
</script>

</body>
</html>