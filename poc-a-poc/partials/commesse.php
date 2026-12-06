<section id="lavori" class="section">
    <div class="container"><span class="section-kicker">05 / LE COMMESSE</span>
        <div class="row align-items-end mb-4">
            <div class="col-lg-12"><h2>Quattro idee. <span>Infinite possibilità.</span></h2></div>
            <div class="col-lg-12"><p class="mb-0">Le quattro commesse del laboratorio, tra matematica, grafica e
                    programmazione.</p></div>
        </div>
        <div class="row">
            <?php foreach ($progetti as $i => $progetto): ?>
                <div class="col-12 col-sm-6 col-lg-3 mb-3">
                    <a class="project-card"
                       href="<?php echo htmlspecialchars($progetto['url'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="project-art"
                             style="--project-color:<?php echo htmlspecialchars($progetto['colore'], ENT_QUOTES, 'UTF-8'); ?>">
                            <span class="project-number">0<?php echo $i + 1; ?></span>
                            <span class="project-icon"><?php echo htmlspecialchars($progetto['icona'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="project-body">
                            <small><?php echo htmlspecialchars($progetto['tag'], ENT_QUOTES, 'UTF-8'); ?></small>
                            <h3><?php echo htmlspecialchars($progetto['titolo'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($progetto['descrizione'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <span class="project-link"><?= $i === 1 ? "Perché non pubblichiamo →" : "Esplora il progetto →" ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <?php require __DIR__ . "/pitagorica.php"; ?>
        <?php require __DIR__ . "/iniziativa.php"; ?>
    </div>
</section>
