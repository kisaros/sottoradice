<?php
$pmBase = rtrim($dominio ?? '/', '/') . '/materiali/pacman-3d/';
$pmUrl = function ($file) use ($pmBase) {
    return htmlspecialchars($pmBase . rawurlencode($file), ENT_QUOTES, 'UTF-8');
};
?>
<div class="sm-project pm-project">
    <section class="container mb-5" aria-label="Il laboratorio in sintesi">
        <div class="sm-summary">
            <?php foreach ([['6', 'Gruppi eterogenei', 'primary'], ['3', 'Ruoli distinti', 'danger'], ['1', 'Costruzione comune', 'warning']] as $pmItem): ?>
                <div class="sm-summary-item"><span
                            class="sm-summary-number text-<?= $pmItem[2] ?>"><?= $pmItem[0] ?></span><span><?= $pmItem[1] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="container project-text mb-5">
        <h2 class="text-left mb-0 pb-3">Il percorso <span class="text-orange">didattico</span></h2>
        <p class="text-p-plus">Dall'equazione della superficie sferica allo studio della posizione reciproca tra sfera e
            piano.</p>
        <div class="appunti-pdf rounded-lg border">
            <a class="sm-resource p-3 p-md-4" href="<?= $pmUrl('sfera-nello-spazio-cartesiano.pdf') ?>" target="_blank">
                <span class="fa-regular fa-file-alt fa-lg bg-purple-25 text-purple rounded-lg p-2"
                      aria-hidden="true"></span>
                <div class="sm-resource-text"><p class="pb-0">La sfera nello spazio cartesiano</p><small
                            class="d-block text-secondary">Appunti</small></div>
                <span class="sm-resource-meta"><small
                            class="bg-purple-25 text-purple px-3 rounded-pill">PDF</small> <span class="fa fa-download"
                                                                                                 aria-hidden="true"></span></span>
            </a>
            <a class="sm-resource p-3 p-md-4" href="https://www.desmos.com/3d/52246e7674?lang=it" target="_blank"
               rel="noopener">
                <span class="fa-solid fa-cube pm-resource-icon fa-lg bg-purple-25 text-purple rounded-lg p-2"
                      aria-hidden="true"></span>
                <div class="sm-resource-text"><p class="pb-0">Sfera e piano</p><small class="d-block text-secondary">Esplorazione
                        interattiva · Desmos 3D</small></div>
                <span class="sm-resource-meta"><span class="fa fa-external-link" aria-hidden="true"></span></span>
            </a>
        </div>
    </section>
    <section class="container project-text mb-5">
        <h2 class="text-left mb-0 pb-3">Il laboratorio <span class="text-teal">collaborativo</span></h2>
        <p class="text-p-plus">Una prima ora di lavoro su carta e una seconda dedicata alla costruzione in GeoGebra
            3D.</p>
        <div class="row">
            <?php foreach ([['calculator', 'Esecutore', 'Svolge i calcoli e applica le procedure.'], ['comment', 'Commentatore', 'Motiva i passaggi e discute le strategie risolutive.'], ['pencil', 'Disegnatore', 'Cura la rappresentazione geometrica.']] as $pmRole): ?>
                <div class="col-12 col-md-4 mb-3">
                    <div class="sm-role p-3 h-100"><span class="fa-solid fa-<?= $pmRole[0] ?> text-teal mb-3"
                                                         aria-hidden="true"></span>
                        <h3 class="text-h6 font-weight-500"><?= $pmRole[1] ?></h3>
                        <p><?= $pmRole[2] ?></p></div>
                </div>
            <?php endforeach; ?></div>
        <h3 class="mt-3 mb-2 font-weight-500">L'esercitazione su carta</h3>
        <p class="text-p-plus">La scheda di lavoro è comune a tutti i gruppi. Ciascun gruppo svolge la parte iniziale e
            il quesito assegnato (3a–3f).</p>
        <?php if (is_file(__DIR__ . '/../../../materiali/pacman-3d/esercitazione-sfera.pdf')): ?>
            <div class="appunti-pdf rounded-lg border mb-4">
                <a class="sm-resource p-3 p-md-4" href="<?= $pmUrl('esercitazione-sfera.pdf') ?>" target="_blank">
                    <span class="fa-regular fa-file-alt fa-lg bg-purple-25 text-purple rounded-lg p-2"
                          aria-hidden="true"></span>
                    <div class="sm-resource-text"><p class="pb-0">Sfera e posizione reciproca sfera/piano</p><small
                                class="d-block text-secondary">Esercitazione</small></div>
                    <span class="sm-resource-meta"><small class="bg-purple-25 text-purple px-3 rounded-pill">PDF</small> <span
                                class="fa fa-download" aria-hidden="true"></span></span>
                </a>
            </div>
        <?php else: ?>
            <p class="text-secondary mb-0">La scheda di esercitazione non è disponibile.</p>
        <?php endif; ?>
    </section>
    <section class="container project-text mb-5">
        <h2 class="text-left mb-0 pb-3"><span class="text-purple">La costruzione</span> finale</h2>
        <p class="text-p-plus">Le soluzioni dei quesiti confluiscono in una costruzione tridimensionale ispirata a
            Pac-Man. Seleziona i gruppi per esplorare i singoli contributi.</p>
        <button type="button" class="sm-action sm-action-primary" id="pm-reveal" aria-expanded="false"
                aria-controls="pm-panel">Mostra la costruzione finale
        </button>
        <div id="pm-panel" hidden class="mt-3"><p id="pm-status" role="status"></p>
            <fieldset class="sm-controls" id="pm-controls" disabled>
                <legend>Contributi dei gruppi</legend>
                <div class="pm-options">
                    <?php foreach (['3a', '3b', '3c', '3d', '3e'] as $pmI => $pmQ): ?>
                        <label><input type="checkbox" data-group="<?= $pmI ?>" checked> Gruppo <?= $pmI + 1 ?>
                            <small>(<?= $pmQ ?>)</small></label>
                    <?php endforeach; ?>
                    <div class="pm-group-six">
                        <button type="button" class="pm-group-play" id="pm-play" disabled><span class="fa fa-play"
                                                                                                aria-hidden="true"></span>
                            Gruppo 6 <small>(3f)</small></button>
                        <button type="button" class="pm-group-reset" id="pm-reset" disabled
                                aria-label="Ripristina il movimento" title="Ripristina"><span class="fa fa-undo"
                                                                                              aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
                <p class="pm-motion-result mt-2 mb-0" id="pm-motion-result" role="status" hidden></p>
                <div class="pm-control-actions mt-3">
                    <button type="button" class="sm-action" id="pm-all">Mostra tutti</button>
                    <button type="button" class="sm-action" id="pm-none">Nascondi tutti</button>
                </div>
            </fieldset>
            <div id="pm-ggb" data-file="<?= $pmUrl('pacman-3d.ggb') ?>"></div>
            <a class="d-inline-block mt-3 text-purple" href="https://www.geogebra.org/classic/b7p767cs" target="_blank"
               rel="noopener noreferrer">Apri il progetto in GeoGebra <span class="fa fa-external-link ml-1"
                                                                            aria-hidden="true"></span></a></div>
    </section>
    <section class="container project-text mb-5">
        <h2 class="text-left mb-0 pb-3">Dalla matematica <span class="pm-code-accent">al codice</span></h2>
        <p class="text-p-plus">A questo progetto si aggiunge il contributo di uno dei miei studenti, <strong>Manuel Gulino</strong>
            (classe 3AINF a.s. 2026/27) che, durante un
            percorso POC per l'orientamento al mondo del lavoro in ambito ICT, ha sviluppato autonomamente a casa una
            versione semplificata di Pac-Man in JavaScript.</p>
        <div class="pm-game">
            <figure class="pm-game-preview">
                <img src="<?= $pmUrl('gioco-anteprima.jpg') ?>"
                     alt="Labirinto isometrico del gioco sviluppato dallo studente" loading="lazy">
            </figure>
            <div class="pm-game-info d-flex flex-column align-items-center align-items-md-start justify-content-center">
                <h3 class="text-center text-md-left">Pac-Man 3D Cartesiano</h3>
                <p class="text-center text-md-left">Un videogioco sviluppato con HTML, CSS e JavaScript, senza un motore
                    grafico 3D.</p>
                <div class="pm-tech"
                     aria-label="Tecnologie utilizzate"><?php foreach (['HTML', 'CSS', 'JavaScript', 'Canvas'] as $pmTech): ?>
                        <span><?= $pmTech ?></span><?php endforeach; ?></div>
                <p class="pm-keyboard">Usa le frecce della tastiera per muoverti e R per ricominciare.</p>
                <div class="pm-game-actions justify-content-center justify-content-md-start">
                    <a class="sm-action sm-action-primary" href="<?= $pmUrl('gioco.html') ?>"
                       target="_blank" rel="noopener">
                        <span class="fa fa-gamepad mr-2" aria-hidden="true"></span>Gioca a Pac-Man
                    </a>
                    <a class="sm-action" href="<?= $pmUrl('gioco.html') ?>" download>
                        <span class="fa fa-download mr-2" aria-hidden="true"></span>Scarica il codice
                    </a>
                </div>
            </div>
        </div>
        <h3 class="mt-4 mb-3 font-weight-500">La matematica dietro il gioco</h3>
        <div class="row pm-concepts">
            <?php foreach ([['table-cells', 'Matrici', 'Una matrice 17 × 17 rappresenta muri, puntini e celle libere.'], ['cube', 'Geometria', 'Una proiezione isometrica trasforma le coordinate spaziali in coordinate sullo schermo.'], ['ruler', 'Distanze', 'La distanza euclidea orienta alcune scelte di movimento dei fantasmi.']] as $pmConcept): ?>
                <div class="col-12 col-md-4 mb-3">
                    <div class="pm-concept h-100"><span class="fa-solid fa-<?= $pmConcept[0] ?> pm-code-accent"
                                                        aria-hidden="true"></span><h4><?= $pmConcept[1] ?></h4>
                        <p><?= $pmConcept[2] ?></p></div>
                </div>
            <?php endforeach; ?></div>
    </section>
</div>
<script>
    (function () {
        function init() {
            var button = document.getElementById('pm-reveal'), panel = document.getElementById('pm-panel'),
                host = document.getElementById('pm-ggb'), status = document.getElementById('pm-status'), api = null,
                loading = false;
            var controls = document.getElementById('pm-controls'),
                checks = Array.from(controls.querySelectorAll('input[data-group]'));
// Labels verified against the original geogebra.xml.
            var objects = [['a', 'o_1', 'u_1'], ['b_1', 'd_1', 'e_1', 'c_2', 'd_2', 'e_2'], ['a_1', 'f_2'], ['o', 'u', 'v', 'g_2', 'h_2', 'k_2'], ['w', 'c_1', 'v_1', 'w_1', 'a_2', 'b_2']];

            var play = document.getElementById('pm-play'), reset = document.getElementById('pm-reset'),
                result = document.getElementById('pm-motion-result'), frame = 0, distance = 0, moving = false,
                ready = false, copies = ['pmBody', 'pmEyeA', 'pmEyeB'];
            var pills = [['o', 'g_2'], ['u', 'h_2'], ['v', 'k_2']];

            function sync() {
                if (!api) return;
                objects.forEach(function (labels, i) {
                    labels.forEach(function (label) {
                        api.setVisible(label, checks[i].checked && !(moving && i === 0));
                    });
                });
                if (ready) copies.forEach(function (label) {
                    api.setVisible(label, moving && checks[0].checked);
                });
                // A pill disappears once the trailing edge has passed its far edge.
                pills.forEach(function (labels, i) {
                    labels.forEach(function (label) {
                        api.setVisible(label, checks[3].checked && (!moving || distance < 3.3 + i - 1e-8));
                    });
                });
            }

            function prepareMotion() {
                if (ready) return true;
                try {
                    if (!api.evalCommand('pmShift = 0')) throw new Error('shift');
                    objects[0].forEach(function (label, i) {
                        if (!api.evalCommand(copies[i] + ' = Translate(' + label + ', (pmShift, 0, 0))')) throw new Error(label);
                        var rgb = api.getColor(label).match(/[0-9a-f]{2}/gi);
                        if (rgb && rgb.length === 3) api.setColor(copies[i], parseInt(rgb[0], 16), parseInt(rgb[1], 16), parseInt(rgb[2], 16));
                        api.setFilling(copies[i], 1);
                        api.setLabelVisible(copies[i], false);
                        api.setVisible(copies[i], false);
                    });
                    api.setVisible('pmShift', false);
                    ready = true;
                    return true;
                } catch (e) {
                    copies.concat(['pmShift']).forEach(function (label) {
                        if (api.exists(label)) api.deleteObject(label);
                    });
                    result.hidden = false;
                    result.textContent = 'Animazione non disponibile. Traslazione richiesta: 5,3 unità lungo x.';
                    return false;
                }
            }

            function stopMotion() {
                cancelAnimationFrame(frame);
                moving = false;
                distance = 0;
                if (ready) api.setValue('pmShift', 0);
                result.hidden = true;
                play.setAttribute('aria-label', 'Gruppo 6: avvia il movimento');
                reset.disabled = true;
                sync();
            }

            play.addEventListener('click', function () {
                stopMotion();
                if (!prepareMotion()) return;
                checks[0].checked = checks[3].checked = true;
                moving = true;
                reset.disabled = false;
                result.hidden = false;
                play.setAttribute('aria-label', 'Gruppo 6: ripeti il movimento');
                var start = null;
                var duration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 4200;

                function tick(now) {
                    if (start === null) start = now;
                    distance = duration ? Math.min(5.3, 5.3 * (now - start) / duration) : 5.3;
                    api.setValue('pmShift', distance);
                    sync();
                    if (distance < 5.3) {
                        result.textContent = 'Traslazione in corso…';
                        frame = requestAnimationFrame(tick);
                    } else {
                        result.textContent = 'Traslazione: 5,3 unità. Centro finale C′(2,3; −5; 1).';
                    }
                }

                frame = requestAnimationFrame(tick);
            });
            reset.addEventListener('click', stopMotion);
            checks.forEach(function (c) {
                c.addEventListener('change', function () {
                    stopMotion();
                });
            });

            function selectAll(value) {
                checks.forEach(function (c) {
                    c.checked = value;
                });
                stopMotion();
            }

            document.getElementById('pm-all').addEventListener('click', function () {
                selectAll(true);
            });
            document.getElementById('pm-none').addEventListener('click', function () {
                selectAll(false);
            });

            function resize() {
                if (api && !panel.hidden && host.clientWidth) api.setSize(host.clientWidth, Math.max(340, Math.round(host.clientWidth * .65)));
            }

            function fail() {
                loading = false;
                api = null;
                controls.disabled = true;
                play.disabled = true;
                status.textContent = 'Impossibile caricare la costruzione. Puoi aprire il progetto direttamente in GeoGebra.';
            }

            function load() {
                loading = true;
                status.textContent = 'Caricamento della costruzione…';
                var timer = setTimeout(fail, 30000);

                function inject() {
                    try {
                        new GGBApplet({
                            appName: 'classic',
                            perspective: 'T',
                            filename: new URL(host.dataset.file, document.baseURI).href,
                            id: "pmApplet",
                            width: Math.max(1, host.clientWidth),
                            height: Math.max(340, Math.round(host.clientWidth * .65)),
                            showToolBar: false,
                            showMenuBar: false,
                            showAlgebraInput: false,
                            appletOnLoad: function (a) {
                                clearTimeout(timer);
                                api = a;
                                loading = false;
                                try {
                                    api.setPerspective('T');
                                    sync();
                                    resize();
                                    controls.disabled = false;
                                    play.disabled = false;
                                    status.textContent = '';
                                } catch (e) {
                                    console.error('Pac-Man GeoGebra:', e);
                                    fail();
                                }
                            }
                        }, true).inject('pm-ggb');
                    } catch (e) {
                        clearTimeout(timer);
                        console.error('Pac-Man GeoGebra:', e);
                        fail();
                    }
                }

                if (window.GGBApplet) {
                    inject();
                } else {
                    var s = document.createElement('script');
                    s.src = 'https://www.geogebra.org/apps/deployggb.js';
                    s.onload = inject;
                    s.onerror = function () {
                        clearTimeout(timer);
                        fail();
                    };
                    document.head.appendChild(s);
                }
            }

            button.addEventListener('click', function () {
                panel.hidden = !panel.hidden;
                button.setAttribute('aria-expanded', String(!panel.hidden));
                button.textContent = panel.hidden ? 'Mostra la costruzione finale' : 'Nascondi la costruzione finale';
                if (panel.hidden && api) stopMotion();
                if (!panel.hidden) {
                    requestAnimationFrame(function () {
                        if (!api && !loading) load(); else resize();
                    });
                }
            });
            window.addEventListener('resize', resize);
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
        else init();
    })();
</script>
