<?php
session_start();
require_once 'connection.php';
if (!isset($_SESSION['korisnik_id'])) { header("Location: login.php"); exit(); }

$korisnik_id = $_SESSION['korisnik_id'];
$poruka = '';

if (isset($_POST['dodaj_u_dnevnik'])) {
    $knjiga_id = intval($_POST['knjiga_id']);
    $provjera = $conn->prepare("SELECT id FROM evidencija_citanja WHERE korisnik_id = ? AND knjiga_id = ?");
    $provjera->bind_param("ii", $korisnik_id, $knjiga_id);
    $provjera->execute();
    if ($provjera->get_result()->num_rows == 0) {
        $unos = $conn->prepare("INSERT INTO evidencija_citanja (korisnik_id, knjiga_id, status) VALUES (?, ?, 'planiram')");
        $unos->bind_param("ii", $korisnik_id, $knjiga_id);
        $unos->execute();
        $poruka = "<div class='alert-message' style='background-color: #d4edda; color: #155724;'>Knjiga dodata!</div>";
    }
}

if (isset($_POST['unesi_novu_knjigu'])) {
    $naslov = trim($_POST['naslov']);
    $autor = trim($_POST['autor']);
    $godina = intval($_POST['godina_izdanja']);
    $zanr_id = intval($_POST['zanr_id']);

    if (!empty($naslov) && !empty($autor)) {
        $unos_knjige = $conn->prepare("INSERT INTO knjige (naslov, autor, godina_izdanja, unio_korisnik_id) VALUES (?, ?, ?, ?)");
        $unos_knjige->bind_param("ssii", $naslov, $autor, $godina, $korisnik_id);
        if ($unos_knjige->execute()) {
            $nova_knjiga_id = $unos_knjige->insert_id;
            $unos_zanra = $conn->prepare("INSERT INTO knjiga_zanr (knjiga_id, zanr_id) VALUES (?, ?)");
            $unos_zanra->bind_param("ii", $nova_knjiga_id, $zanr_id);
            $unos_zanra->execute();
            $poruka = "<div class='alert-message' style='background-color: #d4edda; color: #155724;'>Nova knjiga uspješno dodata!</div>";
        }
    }
}

$zanrovi = $conn->query("SELECT * FROM zanrovi");
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <title>Katalog Knjiga</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="dashboard-header">
    <div class="container header-container">
        <div class="logo"><h1>📚 BookTracker</h1></div>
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
        <h3>Dodaj knjigu u bazu</h3>
        <form action="katalog.php" method="POST" id="novaKnjigaForm" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
            <div class="form-group"><input type="text" id="naslov" name="naslov" placeholder="Naslov"></div>
            <div class="form-group"><input type="text" id="autor" name="autor" placeholder="Autor"></div>
            <div class="form-group"><input type="number" id="godina_izdanja" name="godina_izdanja" placeholder="Godina"></div>
            <div class="form-group">
                <select name="zanr_id" style="padding: 12px; border-radius: 12px;">
                    <?php while ($z = $zanrovi->fetch_assoc()): ?>
                        <option value="<?php echo $z['id']; ?>"><?php echo htmlspecialchars($z['naziv']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" name="unesi_novu_knjigu" class="btn btn-primary">Dodaj</button>
        </form>
    </div>

    <div class="search-container glass-panel" style="margin-bottom: 30px; padding: 20px;">
        <input type="text" id="ajaxSearch" placeholder="Pretraži po naslovu ili autoru..." style="padding: 10px; width: 40%; border-radius: 8px; border: 1px solid #ccc;">
        <select id="ajaxZanrFilter" style="padding: 10px; margin-left: 10px; border-radius: 8px; border: 1px solid #ccc;">
            <option value="">Svi žanrovi</option>
            <?php
            $filter_zanrovi = $conn->query("SELECT * FROM zanrovi");
            while ($fz = $filter_zanrovi->fetch_assoc()):
                ?>
                <option value="<?php echo $fz['id']; ?>"><?php echo htmlspecialchars($fz['naziv']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="book-grid" id="rezultatiKataloga">
    </div>
</main>

<script>
    function fetchKnjige() {
        const q = document.getElementById('ajaxSearch').value;
        const zanr = document.getElementById('ajaxZanrFilter').value;

        fetch('ajax_pretraga.php?q=' + q + '&zanr=' + zanr)
            .then(response => response.text())
            .then(html => {
                document.getElementById('rezultatiKataloga').innerHTML = html;
            });
    }

    document.getElementById('ajaxSearch').addEventListener('input', fetchKnjige);
    document.getElementById('ajaxZanrFilter').addEventListener('change', fetchKnjige);

    fetchKnjige();
</script>
</body>
</html>