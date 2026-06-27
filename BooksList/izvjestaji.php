<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['korisnik_id'])) { header("Location: login.php"); exit(); }

if (isset($_GET['akcija']) && $_GET['akcija'] === 'export') {

    $format = isset($_GET['format']) ? $_GET['format'] : 'json';
    $tip = isset($_GET['tip']) ? $_GET['tip'] : 'katalog';
    $data = [];

    if ($tip === 'katalog') {
        $upit = $conn->query("SELECT id, naslov, autor, godina_izdanja FROM knjige ORDER BY id DESC");
        while ($red = $upit->fetch_assoc()) {
            $data[] = $red;
        }
        $filename = "katalog_knjiga";
    } else {
        $korisnik_id = $_SESSION['korisnik_id'];
        $upit = $conn->prepare("SELECT k.naslov, k.autor, e.status, e.datum_unosa FROM evidencija_citanja e JOIN knjige k ON e.knjiga_id = k.id WHERE e.korisnik_id = ?");
        $upit->bind_param("i", $korisnik_id);
        $upit->execute();
        $rez = $upit->get_result();
        while ($red = $rez->fetch_assoc()) {
            $data[] = $red;
        }
        $filename = "moj_dnevnik_citanja";
    }

    if ($format === 'json') {
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.json"');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }
    elseif ($format === 'xml') {
        header('Content-Type: text/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.xml"');
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><izvjestaj></izvjestaj>');
        foreach ($data as $item) {
            $stavka = $xml->addChild('knjiga');
            foreach ($item as $kljuc => $vrijednost) {
                $stavka->addChild($kljuc, htmlspecialchars((string)$vrijednost));
            }
        }
        echo $xml->asXML();
        exit();
    }
    elseif ($format === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        $output = fopen('php://output', 'w');
        if (count($data) > 0) {
            fputcsv($output, array_keys($data[0]));
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        fclose($output);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izvještaji - BookTracker</title>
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
            <a href="katalog.php" class="nav-link">Katalog knjiga</a>
            <a href="izvjestaji.php" class="nav-link active">Izvještaji</a>
            <a href="logout.php" class="btn btn-outline btn-sm">Odjavi se</a>
        </nav>
    </div>
</header>

<main class="dashboard-main container">

    <div class="welcome-banner">
        <h2>Eksportovanje podataka (API)</h2>
        <p>Ovdje možeš preuzeti svoje podatke iz baze u formatima pogodnim za programsku obradu (JSON, XML i CSV). Odlično za backup ili migraciju podataka.</p>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">

        <div class="glass-panel" style="text-align: center; padding: 40px;">
            <h3>Katalog svih knjiga</h3>
            <p style="margin-bottom: 25px;">Preuzmi kompletan globalni spisak knjiga sa detaljima (naslov, autor, godina).</p>
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <a href="izvjestaji.php?akcija=export&tip=katalog&format=json" class="btn btn-primary">.JSON</a>
                <a href="izvjestaji.php?akcija=export&tip=katalog&format=xml" class="btn btn-outline">.XML</a>
                <a href="izvjestaji.php?akcija=export&tip=katalog&format=csv" class="btn btn-primary" style="background-color: #2c3e2d; border: none;">.CSV</a>
            </div>
        </div>

        <div class="glass-panel" style="text-align: center; padding: 40px;">
            <h3>Moj Dnevnik Čitanja</h3>
            <p style="margin-bottom: 25px;">Preuzmi lični izvještaj samo o onim knjigama koje se nalaze na tvojoj listi čitanja.</p>
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <a href="izvjestaji.php?akcija=export&tip=dnevnik&format=json" class="btn btn-primary">.JSON</a>
                <a href="izvjestaji.php?akcija=export&tip=dnevnik&format=xml" class="btn btn-outline">.XML</a>
                <a href="izvjestaji.php?akcija=export&tip=dnevnik&format=csv" class="btn btn-primary" style="background-color: #2c3e2d; border: none;">.CSV</a>
            </div>
        </div>

    </div>

</main>

</body>
</html>