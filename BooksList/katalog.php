<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['korisnik_id'])) {
    header("Location: login.php");
    exit();
}

$korisnik_id = $_SESSION['korisnik_id'];
$poruka = '';

if (isset($_POST['dodaj_u_dnevnik'])) {
    $knjiga_id = intval($_POST['knjiga_id']);

    $provjera = $conn->prepare("SELECT id FROM evidencija_citanja WHERE korisnik_id = ? AND knjiga_id = ?");
    $provjera->bind_param("ii", $korisnik_id, $knjiga_id);
    $provjera->execute();

    if ($provjera->get_result()->num_rows > 0) {
        $poruka = "<div class='alert-message'>Ova knjiga je već u tvom dnevniku!</div>";
    } else {
        $unos = $conn->prepare("INSERT INTO evidencija_citanja (korisnik_id, knjiga_id, status) VALUES (?, ?, 'planiram')");
        $unos->bind_param("ii", $korisnik_id, $knjiga_id);
        if ($unos->execute()) {
            $poruka = "<div class='alert-message' style='background-color: #d4edda; color: #155724; border-color: #c3e6cb;'>Knjiga dodata u dnevnik!</div>";
        }
        $unos->close();
    }
    $provjera->close();
}

if (isset($_POST['unesi_novu_knjigu'])) {
    $naslov = trim($_POST['naslov']);
    $autor = trim($_POST['autor']);
    $godina = intval($_POST['godina_izdanja']);

    if (empty($naslov) || empty($autor)) {
        $poruka = "<div class='alert-message'>Naslov i autor su obavezni!</div>";
    } else {
        $unos_knjige = $conn->prepare("INSERT INTO knjige (naslov, autor, godina_izdanja, unio_korisnik_id) VALUES (?, ?, ?, ?)");
        $unos_knjige->bind_param("ssii", $naslov, $autor, $godina, $korisnik_id);
        if ($unos_knjige->execute()) {
            $poruka = "<div class='alert-message' style='background-color: #d4edda; color: #155724; border-color: #c3e6cb;'>Nova knjiga uspješno dodata!</div>";
        }
        $unos_knjige->close();
    }
}

$search_term = '';
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search_term = trim($_GET['q']);
    $like_term = "%" . $search_term . "%";

    $upit = $conn->prepare("SELECT id, naslov, autor, godina_izdanja FROM knjige WHERE naslov LIKE ? OR autor LIKE ? ORDER BY id DESC");
    $upit->bind_param("ss", $like_term, $like_term);
    $upit->execute();
    $sve_knjige = $upit->get_result();
    $upit->close();
} else {
    $sve_knjige = $conn->query("SELECT id, naslov, autor, godina_izdanja FROM knjige ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Knjiga - BookTracker</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="dashboard-header">
    <div class="container header-container">
        <div class="logo">
            <h1>📚 BookTracker</h1>
        </div>
        <nav class="dashboard-nav">
            <a href="dashboard.php" class="nav-link">Radna ploča</a>
            <a href="katalog.php" class="nav-link active">Katalog knjiga</a>
            <a href="izvjestaji.php" class="nav-link">Izvještaji</a>
            <a href="logout.php" class="btn btn-outline btn-sm">Odjavi se</a>
        </nav>
    </div>
</header>

<main class="dashboard-main container">

    <?php if (!empty($poruka)) echo $poruka; ?>

    <div class="glass-panel" style="margin-bottom: 40px;">
        <h3>Nedostaje knjiga? Dodaj je u katalog!</h3>
        <p>Popuni formu ispod da obogatiš našu bazu. Nova knjiga će biti vidljiva svim korisnicima.</p>

        <form action="katalog.php" method="POST" id="novaKnjigaForm" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div class="form-group" style="margin-bottom: 0; flex: 2; min-width: 200px;">
                <label for="naslov">Naslov knjige</label>
                <input type="text" id="naslov" name="naslov" placeholder="Npr. Znakovi pored puta">
            </div>
            <div class="form-group" style="margin-bottom: 0; flex: 2; min-width: 200px;">
                <label for="autor">Autor</label>
                <input type="text" id="autor" name="autor" placeholder="Npr. Ivo Andrić">
            </div>
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 100px;">
                <label for="godina_izdanja">Godina</label>
                <input type="number" id="godina_izdanja" name="godina_izdanja" placeholder="Npr. 1976">
            </div>
            <button type="submit" name="unesi_novu_knjigu" class="btn btn-primary" style="padding: 12px 24px; height: 45px;">Dodaj u bazu</button>
        </form>
        <div id="js-error" class="alert-message" style="display:none; margin-top: 15px;"></div>
    </div>

    <div class="search-container glass-panel" style="margin-bottom: 30px; padding: 20px;">
        <form action="katalog.php" method="GET" style="display: flex; gap: 15px; align-items: center;">
            <input type="text" name="q" placeholder="Pretraži po naslovu ili autoru..."
                   value="<?php echo htmlspecialchars($search_term); ?>"
                   style="flex: 1; padding: 12px 16px; border-radius: 12px; border: 1px solid rgba(124, 169, 130, 0.4); outline: none;">

            <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Traži</button>

            <?php if (!empty($search_term)): ?>
                <a href="katalog.php" class="btn btn-outline" style="padding: 12px 24px;">Poništi</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="book-grid">
        <?php while ($knjiga = $sve_knjige->fetch_assoc()): ?>
            <div class="book-card">
                <div class="book-info">
                    <h4 class="book-title"><?php echo htmlspecialchars($knjiga['naslov']); ?></h4>
                    <p class="book-author"><?php echo htmlspecialchars($knjiga['autor']); ?></p>
                    <span class="book-year"><?php echo htmlspecialchars($knjiga['godina_izdanja']); ?></span>
                </div>
                <form action="katalog.php" method="POST">
                    <input type="hidden" name="knjiga_id" value="<?php echo $knjiga['id']; ?>">
                    <button type="submit" name="dodaj_u_dnevnik" class="btn btn-outline btn-sm" style="width: 100%;">+ Dodaj u dnevnik</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>

</main>

<script>
    document.getElementById('novaKnjigaForm').addEventListener('submit', function(event) {
        const naslov = document.getElementById('naslov').value.trim();
        const autor = document.getElementById('autor').value.trim();
        const errorDiv = document.getElementById('js-error');

        if (naslov === '' || autor === '') {
            event.preventDefault();
            errorDiv.textContent = 'Klijentska provjera: Naslov i autor moraju biti popunjeni!';
            errorDiv.style.display = 'block';
        } else {
            errorDiv.style.display = 'none';
        }
    });
</script>

</body>
</html>