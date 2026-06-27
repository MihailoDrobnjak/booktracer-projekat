<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['korisnik_id'])) {
    header("Location: login.php");
    exit();
}

$korisnik_id = $_SESSION['korisnik_id'];
$ime = $_SESSION['ime'];
$uloga = $_SESSION['uloga'];

if ($uloga === 'admin') {
    $ukupno_korisnika = $conn->query("SELECT COUNT(id) AS c FROM korisnici")->fetch_assoc()['c'];
    $ukupno_knjiga = $conn->query("SELECT COUNT(id) AS c FROM knjige")->fetch_assoc()['c'];
    $ukupno_recenzija = $conn->query("SELECT COUNT(id) AS c FROM evidencija_citanja WHERE komentar != ''")->fetch_assoc()['c'];

    $svi_korisnici = $conn->query("SELECT id, ime, email, uloga FROM korisnici ORDER BY id DESC");
} else {
    $stmt_status = $conn->prepare("SELECT COUNT(id) AS c FROM evidencija_citanja WHERE korisnik_id = ? AND status = ?");

    $status = 'planiram';
    $stmt_status->bind_param("is", $korisnik_id, $status);
    $stmt_status->execute();
    $ukupno_planiram = $stmt_status->get_result()->fetch_assoc()['c'];

    $status = 'citam';
    $stmt_status->bind_param("is", $korisnik_id, $status);
    $stmt_status->execute();
    $ukupno_citam = $stmt_status->get_result()->fetch_assoc()['c'];

    $status = 'procitano';
    $stmt_status->bind_param("is", $korisnik_id, $status);
    $stmt_status->execute();
    $ukupno_procitano = $stmt_status->get_result()->fetch_assoc()['c'];
    $stmt_status->close();

    $upit_dnevnik = $conn->prepare("
        SELECT e.id AS evidencija_id, k.naslov, k.autor, e.status, e.ocjena, e.komentar 
        FROM evidencija_citanja e
        JOIN knjige k ON e.knjiga_id = k.id
        WHERE e.korisnik_id = ?
        ORDER BY e.datum_unosa DESC
    ");
    $upit_dnevnik->bind_param("i", $korisnik_id);
    $upit_dnevnik->execute();
    $dnevnik_rezultati = $upit_dnevnik->get_result();
}
?>
<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radna ploča - BookTracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="dashboard-header">
    <div class="container header-container">
        <div class="logo">
            <h1>📚 BookTracker</h1>
        </div>
        <nav class="dashboard-nav">
            <a href="dashboard.php" class="nav-link active">Radna ploča</a>
            <a href="katalog.php" class="nav-link">Katalog knjiga</a>
            <a href="izvjestaji.php" class="nav-link">Izvještaji</a>
            <a href="logout.php" class="btn btn-outline btn-sm">Odjavi se</a>
        </nav>
    </div>
</header>

<main class="dashboard-main">
    <div class="container">

        <div class="welcome-banner">
            <div class="welcome-text">
                <h2>Dobrodošao/la nazad, <span><?php echo htmlspecialchars($ime); ?></span>!</h2>
                <p>Ovo je tvoj <?php echo ($uloga === 'admin') ? 'kontrolni centar (Admin)' : 'lični kutak za čitanje'; ?>.</p>
            </div>
        </div>

        <?php if ($uloga === 'admin'): ?>
            <section class="admin-dashboard">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Ukupno korisnika</h3>
                        <div class="stat-number"><?php echo $ukupno_korisnika; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Knjiga u katalogu</h3>
                        <div class="stat-number"><?php echo $ukupno_knjiga; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Ukupno recenzija</h3>
                        <div class="stat-number"><?php echo $ukupno_recenzija; ?></div>
                    </div>
                </div>

                <div class="table-container glass-panel">
                    <h3>Spisak registrovanih korisnika</h3>
                    <table class="dashboard-table">
                        <thead>
                        <tr>
                            <th>Ime</th>
                            <th>Email</th>
                            <th>Uloga</th>
                            <th>Akcije</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($korisnik = $svi_korisnici->fetch_assoc()): ?>
                            <tr id="user-<?php echo $korisnik['id']; ?>">
                                <td><strong><?php echo htmlspecialchars($korisnik['ime']); ?></strong></td>
                                <td><?php echo htmlspecialchars($korisnik['email']); ?></td>
                                <td><?php echo htmlspecialchars($korisnik['uloga']); ?></td>
                                <td>
                                    <?php if($korisnik['uloga'] !== 'admin'): ?>
                                        <button class="btn-delete-user btn-delete" data-id="<?php echo $korisnik['id']; ?>">Izbriši nalog</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <script>
                document.querySelectorAll('.btn-delete-user').forEach(btn => {
                    btn.addEventListener('click', function() {
                        if (confirm('Da li ste sigurni da želite trajno obrisati ovog korisnika?')) {
                            const userId = this.getAttribute('data-id');
                            const formData = new FormData();
                            formData.append('akcija', 'admin_delete_user');
                            formData.append('id', userId);

                            fetch('ajax_update_dnevnik.php', { method: 'POST', body: formData })
                                .then(res => res.text())
                                .then(data => {
                                    if(data.trim() === 'uspjesno') {
                                        document.getElementById('user-' + userId).remove();
                                    } else {
                                        alert("Greška pri brisanju korisnika.");
                                    }
                                });
                        }
                    });
                });
            </script>

        <?php else: ?>
            <section class="user-dashboard">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Planiram pročitati</h3>
                        <div class="stat-number"><?php echo $ukupno_planiram; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Trenutno čitam</h3>
                        <div class="stat-number"><?php echo $ukupno_citam; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Pročitano</h3>
                        <div class="stat-number"><?php echo $ukupno_procitano; ?></div>
                    </div>
                </div>

                <div class="table-container glass-panel">
                    <div class="table-header-flex">
                        <h3>Moj Dnevnik Čitanja</h3>
                        <a href="katalog.php" class="btn btn-primary btn-sm">+ Dodaj novu knjigu</a>
                    </div>

                    <?php if (isset($dnevnik_rezultati) && $dnevnik_rezultati->num_rows > 0): ?>
                        <table class="dashboard-table" style="font-size: 14px;">
                            <thead>
                            <tr>
                                <th>Naslov</th>
                                <th>Autor</th>
                                <th>Status</th>
                                <th>Ocjena (1-5)</th>
                                <th>Komentar</th>
                                <th>Akcije</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php while ($red = $dnevnik_rezultati->fetch_assoc()): ?>
                                <tr id="red-<?php echo $red['evidencija_id']; ?>">
                                    <td><strong><?php echo htmlspecialchars($red['naslov']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($red['autor']); ?></td>
                                    <td>
                                        <select class="status-select" data-id="<?php echo $red['evidencija_id']; ?>" style="padding: 5px;">
                                            <option value="planiram" <?php echo ($red['status'] == 'planiram') ? 'selected' : ''; ?>>Planiram</option>
                                            <option value="citam" <?php echo ($red['status'] == 'citam') ? 'selected' : ''; ?>>Čitam</option>
                                            <option value="procitano" <?php echo ($red['status'] == 'procitano') ? 'selected' : ''; ?>>Pročitano</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="ocjena-input" id="ocjena-<?php echo $red['evidencija_id']; ?>" value="<?php echo $red['ocjena']; ?>" min="1" max="5" style="width: 50px; padding: 5px;">
                                    </td>
                                    <td>
                                        <input type="text" class="komentar-input" id="komentar-<?php echo $red['evidencija_id']; ?>" value="<?php echo htmlspecialchars((string)$red['komentar']); ?>" placeholder="Tvoj utisak..." style="width: 120px; padding: 5px;">
                                    </td>
                                    <td style="display: flex; gap: 5px; flex-direction: column;">
                                        <button class="btn-save-review btn btn-primary btn-sm" data-id="<?php echo $red['evidencija_id']; ?>" style="font-size: 11px; padding: 5px;">Sačuvaj utisak</button>
                                        <button class="btn-delete" data-id="<?php echo $red['evidencija_id']; ?>" style="font-size: 11px; padding: 5px;">Ukloni</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>Tvoj dnevnik je trenutno prazan. Dodaj prvu knjigu iz kataloga!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

    </div>
</main>

<?php if ($uloga !== 'admin'): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.status-select').forEach(select => {
                select.addEventListener('change', function() {
                    const formData = new FormData();
                    formData.append('akcija', 'update_status');
                    formData.append('evidencija_id', this.getAttribute('data-id'));
                    formData.append('status', this.value);

                    fetch('ajax_update_dnevnik.php', { method: 'POST', body: formData })
                        .then(res => res.text())
                        .then(data => {
                            if(data.trim() === 'uspjesno') {
                                this.style.backgroundColor = '#e8f5e9';
                                setTimeout(() => { this.style.backgroundColor = 'white'; }, 1000);
                            } else {
                                alert("Greška pri čuvanju statusa.");
                            }
                        });
                });
            });

            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm('Ukloniti ovu knjigu iz dnevnika?')) {
                        const evidencijaId = this.getAttribute('data-id');
                        const formData = new FormData();
                        formData.append('akcija', 'delete');
                        formData.append('evidencija_id', evidencijaId);

                        fetch('ajax_update_dnevnik.php', { method: 'POST', body: formData })
                            .then(res => res.text())
                            .then(data => {
                                if(data.trim() === 'uspjesno') {
                                    const red = document.getElementById('red-' + evidencijaId);
                                    red.style.opacity = '0';
                                    setTimeout(() => red.remove(), 500);
                                } else {
                                    alert("Greška pri brisanju.");
                                }
                            });
                    }
                });
            });

            document.querySelectorAll('.btn-save-review').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const ocjena = document.getElementById('ocjena-' + id).value;
                    const komentar = document.getElementById('komentar-' + id).value;

                    const formData = new FormData();
                    formData.append('akcija', 'update_review');
                    formData.append('evidencija_id', id);
                    formData.append('ocjena', ocjena);
                    formData.append('komentar', komentar);

                    fetch('ajax_update_dnevnik.php', { method: 'POST', body: formData })
                        .then(res => res.text())
                        .then(data => {
                            if(data.trim() === 'uspjesno') {
                                alert("Utisak je uspješno sačuvan!");
                            } else {
                                alert("Greška pri čuvanju utiska.");
                            }
                        });
                });
            });
        });
    </script>
<?php endif; ?>

</body>
</html>