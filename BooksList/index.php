<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookTracker - Tvoj kutak za knjige</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="container header-container">
        <div class="logo">
            <h1>📚 BookTracker</h1>
        </div>
        <nav>
            <a href="login.php" class="btn btn-outline">Prijava</a>
            <a href="register.php" class="btn btn-primary">Registracija</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <h2>Tvoja lična biblioteka,<br> <span>uvijek pri ruci.</span></h2>
                <p>Zaboravi na zaboravljene naslove. Organizuj, ocijeni i prati svaki pročitani redak u svom novom digitalnom kutku.</p>
                <br>
                <a href="register.php" class="btn btn-primary btn-large">Započni svoju priču</a>
            </div>
        </div>
    </section>

    <section class="reviews-section container">
        <h2 class="section-title text-center" style="margin-bottom: 30px;">Šta kažu naši korisnici</h2>

        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">

            <div class="review-card" style="flex: 1; min-width: 280px; max-width: 350px;">
                <div class="review-meta">
                    <h4>Ana Jovanović</h4>
                    <p style="color: #f39c12; margin: 5px 0;">⭐⭐⭐⭐⭐</p>
                </div>
                <p class="review-text">"Revolucija za moju biblioteku! Napokon ne zaboravljam dokle sam stigla i šta želim sljedeće da čitam."</p>
            </div>

            <div class="review-card" style="flex: 1; min-width: 280px; max-width: 350px;">
                <div class="review-meta">
                    <h4>Marko Todorović</h4>
                    <p style="color: #f39c12; margin: 5px 0;">⭐⭐⭐⭐⭐</p>
                </div>
                <p class="review-text">"Prelijep dizajn i neverovatno lako za korišćenje. Dodavanje knjiga je brzo, a sistem radi bez greške."</p>
            </div>

            <div class="review-card" style="flex: 1; min-width: 280px; max-width: 350px;">
                <div class="review-meta">
                    <h4>Emina K.</h4>
                    <p style="color: #f39c12; margin: 5px 0;">⭐⭐⭐⭐⭐</p>
                </div>
                <p class="review-text">"Jedina aplikacija za knjige koja mi zapravo treba. Nema nepotrebnih opcija, samo čisto i efikasno praćenje."</p>
            </div>

        </div>
    </section>

    <section class="reading-journal container" style="margin-top: 60px;">
        <h2 class="section-title text-center">Tvoje čitalačko putovanje</h2>

        <div class="timeline">
            <div class="timeline-thread"></div>

            <div class="timeline-entry left-entry">
                <div class="entry-content">
                    <span class="watermark-number">01</span>
                    <h3>Pronađi sljedeću avanturu</h3>
                    <p>Zaboravi na bilješke po papirićima. Pretraži našu bazu i jednim klikom dodaj naslove koje jedva čekaš da otvoriš.</p>
                </div>
            </div>

            <div class="timeline-entry right-entry">
                <div class="entry-content">
                    <span class="watermark-number">02</span>
                    <h3>Prati svako poglavlje</h3>
                    <p>Knjiga je na polici, u rukama, ili pročitana? Tvoj profil raste i mijenja se zajedno sa tvojim čitalačkim navikama.</p>
                </div>
            </div>

            <div class="timeline-entry left-entry">
                <div class="entry-content">
                    <span class="watermark-number">03</span>
                    <h3>Sačuvaj utiske</h3>
                    <p>Nije svaka knjiga remek-djelo. Ocijeni ono što si pročitao i stvori svoju jedinstvenu kolekciju favorita.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<section class="cta-banner" style="text-align: center; margin-top: 50px; padding: 40px 0; background-color: rgba(124, 169, 130, 0.1);">
    <div class="container cta-content">
        <h2>Spreman da ispišeš svoju prvu stranicu?</h2>
        <p style="margin-bottom: 20px;">Pridruži se čitaocima koji već organizuju svoju biblioteku sa nama.</p>
        <a href="register.php" class="btn btn-primary">Kreiraj svoj nalog</a>
    </div>
</section>

<footer class="site-footer" style="margin-top: 50px; padding: 30px 0; border-top: 1px solid #ccc;">
    <div class="container footer-container" style="display: flex; justify-content: space-between; flex-wrap: wrap;">

        <div class="footer-about">
            <h3>📚 BookTracker</h3>
            <p>Projekat iz predmeta Web Programiranje.</p>
        </div>

        <div class="footer-info">
            <p>Autor: <strong>Mihailo Drobnjak</strong></p>
            <p>Indeks: <strong>02/24</strong></p>
            <p>Firma: <strong>Nezaposlen D.O.O</strong></p>
        </div>
    </div>
</footer>

</body>
</html>