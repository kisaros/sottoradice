<?php
// Inserire qui titoli e descrizioni specifici, indicizzati per numero di foto.
$diarioTesti = [
    // 1 => ['titolo' => 'Titolo', 'testo' => 'Descrizione della fotografia.'],
];
$diarioFoto = [];
foreach (glob(__DIR__ . '/../../foto/poc-a-poc/*.jpg') ?: [] as $file) {
    $nome = basename($file);
    if (!preg_match('/^\d+\.jpg$/', $nome)) continue;
    $n = (int) pathinfo($nome, PATHINFO_FILENAME);
    $diarioFoto[$n] = ['url' => '../foto/poc-a-poc/' . $nome,
            'titolo' => $diarioTesti[$n]['titolo'] ?? 'Momenti del laboratorio',
            'testo' => $diarioTesti[$n]['testo'] ?? 'Il percorso POC-a-POC raccontato attraverso le immagini.'];
}
ksort($diarioFoto, SORT_NUMERIC);
$diarioFoto = array_values($diarioFoto);
$esc = static function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
?>
<section id="diario" class="section section-photos">
    <div class="container">
        <span class="section-kicker">06 / DIETRO LE QUINTE</span>
        <h2>Il nostro diario <span>di bordo.</span></h2>
        <?php if ($diarioFoto): $prima = $diarioFoto[0]; $tot = count($diarioFoto); ?>
            <div class="diario-slider" data-diario role="region" aria-label="Diario fotografico">
                <div class="diario-stage">
                    <a class="diario-main" href="<?= $esc($prima['url']) ?>" target="_blank" rel="noopener" aria-label="Ingrandisci fotografia">
                        <img src="<?= $esc($prima['url']) ?>" alt="Fotografia 1 del laboratorio" loading="lazy">
                        <span class="diario-expand" aria-hidden="true">⤢</span>
                    </a>
                    <div class="diario-panel">
                        <div aria-live="polite" aria-atomic="true">
                            <span class="diario-label">DIARIO DI BORDO</span>
                            <div class="diario-count"><strong>01</strong> / <span><?= $tot ?></span></div>
                            <progress class="diario-progress" max="<?= $tot ?>" value="1" aria-label="Avanzamento fotografie"></progress>
                            <h3 class="diario-title"><?= $esc($prima['titolo']) ?></h3>
                            <p class="diario-description"><?= $esc($prima['testo']) ?></p>
                        </div>
                        <div class="diario-controls" hidden>
                            <button type="button" data-prev aria-label="Fotografia precedente">←</button>
                            <button type="button" data-next aria-label="Fotografia successiva">→</button>
                        </div>
                    </div>
                </div>
                <div class="diario-thumbs" aria-label="Seleziona fotografia">
                    <?php foreach ($diarioFoto as $i => $foto): ?>
                        <a href="<?= $esc($foto['url']) ?>" class="diario-thumb" data-title="<?= $esc($foto['titolo']) ?>" data-description="<?= $esc($foto['testo']) ?>" aria-label="Fotografia <?= $i+1 ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?>>
                            <img src="<?= $esc($foto['url']) ?>" alt="" loading="lazy">
                        </a>
                    <?php endforeach; ?>
                </div>
                <dialog class="diario-lightbox" aria-label="Fotografia ingrandita">
                    <button type="button" data-close aria-label="Chiudi">×</button>
                    <button type="button" data-prev aria-label="Fotografia precedente">←</button>
                    <img alt="">
                    <span class="diario-lightbox-count" aria-live="polite">01 / <?= $tot ?></span>
                    <button type="button" data-next aria-label="Fotografia successiva">→</button>
                </dialog>
            </div>
        <?php else: ?><p class="photo-note">Le fotografie non sono ancora disponibili.</p><?php endif; ?>
    </div>
</section>
