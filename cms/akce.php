<?php
$eventsFile = __DIR__ . '/events.json';
$events = [];

if (file_exists($eventsFile)) {
    $json = file_get_contents($eventsFile);
    $events = json_decode($json, true);
    
    if ($events === null) {
        $events = [];
        $jsonError = "Chyba: JSON je špatně formátovaný nebo prázdný.";
    }
} else {
    $events = [];
    $jsonError = "Chyba: Soubor events.json nenalezen!";
}

// rozdělení na nadcházející a proběhlé
$upcoming = array_filter($events, fn($e) => ($e['status'] ?? 'upcoming') === 'upcoming');
$past = array_filter($events, fn($e) => ($e['status'] ?? 'upcoming') === 'past');
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Western Doly - Akce</title>
    <link rel="stylesheet" href="akce.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <div class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-list">
                <li><a href="westerndoly/html/index.html">Domů</a></li>
                <li><a href="westerndoly/html/accomodation.html">Ubytování</a></li>
                <li><a href="westerndoly/html/akce.php" class="active">Akce</a></li>
                <li><a href="westerndoly/html/gallery.html">Galerie</a></li>
                <li><a href="westerndoly/html/trips.html">Výlety</a></li>
                <li><a href="westerndoly/html/association.html">Spolek</a></li>
                <li><a href="westerndoly/html/livingcars.html">Karavany</a></li>
                <li><a href="westerndoly/html/projizdky.html">Projížďky</a></li>
                <li><a href="westerndoly/html/contact.html">Kontakt</a></li>
            </ul>
        </nav>

        <section class="hero">
            <h2>Nadcházející události</h2>
            <h1>„ Akce v Hill Valley “</h1>
        </section>
    </header>

    <main>
        <section class="events-intro">
            <div class="intro-content">
                <h1>Zážitkové akce v westernovém stylu</h1>
                <p>Přijeďte zažít nezapomenutelné chvíle plné dobrodružství, muziky a zábavy v autentickém prostředí našeho westernového městečka. Každý měsíc pro vás připravujeme speciální akce, které vás přenesou do časů Divokého západu.</p>
                <div class="badges">
                    <div class="badge">Rodinné akce</div>
                    <div class="badge">Kovbojské show</div>
                    <div class="badge">Hudební večery</div>
                    <div class="badge">Workshopy</div>
                </div>
            </div>
            <div class="intro-image">
                <img src="../img/eventshero.jpg" alt="Westernové městečko Hill Valley">
            </div>
        </section>

        <!-- Nadcházející akce -->
        <section class="upcoming-events">
            <div class="section-header">
                <h2>Nadcházející akce</h2>
                <div class="divider"></div>
                <p>Najděte si čas na naše nejžádanější akce</p>
            </div>

            <div class="events-grid">
                <?php if (!empty($upcoming)): ?>
                    <?php foreach($upcoming as $event): ?>
                        <div class="event-card">
                            <div class="event-date">
                                <div class="date-day"><?php echo htmlspecialchars($event['day']); ?></div>
                                <div class="date-month"><?php echo strtoupper(htmlspecialchars($event['month'])); ?></div>
                                <div class="date-year"><?php echo htmlspecialchars($event['year']); ?></div>
                            </div>
                            <div class="event-content">
                                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                <div class="event-meta">
                                    <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($event['time']); ?></span>
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['place']); ?></span>
                                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($event['capacity']); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($event['desc']); ?></p>
                                <div class="event-actions">
                                    <a href="#" class="btn secondary">Více informací</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:red;"><?php echo $jsonError ?? "Žádné nadcházející akce."; ?></p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Proběhlé akce -->
        <section class="past-events">
            <div class="section-header">
                <h2>Proběhlé akce</h2>
                <div class="divider"></div>
                <p>Podívejte se, jaké akce jsme pro vás již připravili</p>
            </div>

            <div class="events-gallery">
                <?php if (!empty($past)): ?>
                    <?php foreach($past as $event): ?>
                        <div class="gallery-item">
                            <div class="image-container">
                                <img src="../img/eventshero.jpg" alt="Proběhlá akce">
                            </div>
                            <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                            <p><?php echo htmlspecialchars($event['day']." ".$event['month']." ".$event['year']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:red;"><?php echo $jsonError ?? "Žádné proběhlé akce."; ?></p>
                <?php endif; ?>
            </div>
            
            
        </section>
    </main>
    
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2025 Westernové městečko Hill Valley. Všechna práva vyhrazena.</p>
            <p>
                <a href="termsofusage.html" target="_blank">Podmínky použití</a> 
                <span class="footer-divider">|</span>
                <a href="security.html" target="_blank">Ochrana osobních údajů</a>
            </p>
        </div>
    </footer>
    
    <script>
        // Mobilní menu toggle
        document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
            document.querySelector('.nav-list').classList.toggle('active');
        });
    </script>
</body>
</html>
