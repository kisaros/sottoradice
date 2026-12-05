<?php
$smBase = rtrim($dominio ?? '/', '/') . '/materiali/super-mario-e-i-vettori/';
$smUrl = function ($file) use ($smBase) {
    return htmlspecialchars($smBase . rawurlencode($file), ENT_QUOTES, 'UTF-8');
};
$smLessons = [
        ['I vettori nel piano euclideo', 'Equipollenza, modulo, direzione, verso e operazioni tra vettori.', 'vettori.pdf'],
        ['I vettori nel piano cartesiano', 'Componenti, modulo, somma e prodotto per uno scalare.', 'vettori-nel-piano-cartesiano.pdf'],
        ['Prodotto scalare e vettoriale', 'Definizioni e interpretazione geometrica dei prodotti.', 'prodotto-scalare-e-vettoriale.pdf']
];
?>
<div class="sm-project">
    <section class="container mb-5" aria-label="La verifica in sintesi">
        <div class="sm-summary">
            <div class="sm-summary-item"><span
                        class="sm-summary-number text-primary">6</span><span>Gruppi eterogenei</span></div>
            <div class="sm-summary-item"><span class="sm-summary-number text-orange">3</span><span>Ruoli distinti</span>
            </div>
            <div class="sm-summary-item"><span class="sm-summary-number text-teal">1</span><span>Soluzione comune</span>
            </div>
        </div>
    </section>
    <section class="container project-text mb-5" aria-labelledby="sm-lessons-title">
        <h2 class="text-left mb-0 pb-3" id="sm-lessons-title">Il percorso <span class="text-orange">didattico</span>
        </h2>
        <p class="text-p-plus">Dalla definizione geometrica di vettore alla rappresentazione cartesiana e alle
            operazioni. Gli appunti delle lezioni preparano alla verifica di gruppo.</p>
        <div class="appunti-pdf rounded-lg border">
            <?php foreach ($smLessons as $smLesson): ?>
                <a class="sm-resource p-3 p-md-4" href="<?= $smUrl($smLesson[2]) ?>" target="_blank" rel="noopener">
                    <span class="fa-regular fa-file-alt fa-lg bg-purple-25 text-purple rounded-lg p-2"
                          aria-hidden="true"></span>
                    <div class="sm-resource-text"><p class="pb-0"><?= htmlspecialchars($smLesson[0]) ?></p><small
                                class="d-block text-secondary"><?= htmlspecialchars($smLesson[1]) ?></small></div>
                    <span class="sm-resource-meta"><small class="bg-purple-25 text-purple px-3 rounded-pill">PDF</small> <span
                                class="fa fa-download" aria-hidden="true"></span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="container project-text mb-5" aria-labelledby="sm-activity-title">
        <h2 class="text-left mb-0 pb-3" id="sm-activity-title">La verifica <span class="text-teal">collaborativa</span>
        </h2>
        <p class="text-p-plus">Ogni gruppo lavora su un insieme di punti e
            affronta esercizi di calcolo, rappresentazione e argomentazione. I risultati vengono poi rappresentati sul
            piano
            cartesiano.</p>
        <div class="row sm-roles">
            <?php foreach ([['pencil', 'Disegnatore', 'Rappresentazione grafica e operazioni nel piano euclideo.'], ['calculator', 'Esecutore di calcoli', 'Determinazione delle componenti e svolgimento dei calcoli.'], ['clipboard-check', 'Teorico e controllore', 'Motivazione delle risposte e controllo dei risultati.']] as $smRole): ?>
                <div class="col-12 col-md-4 mb-3">
                    <div class="sm-role h-100 p-3"><span class="fa-solid fa-<?= $smRole[0] ?> text-teal"
                                                         aria-hidden="true"></span>
                        <h3 class="text-h6 font-weight-500"><?= $smRole[1] ?></h3>
                        <p><?= $smRole[2] ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
        <h3 class="mt-3 mb-2 font-weight-500">Le sei schede di lavoro</h3>
        <p class="text-p-plus">Le sei schede propongono esercizi analoghi su insiemi di punti differenti. </p>
        <div class="row">
            <?php for ($smGroup = 1; $smGroup <= 6; $smGroup++): ?>
                <div class="col-12 col-sm-6 col-lg-4 mb-3"><a class="sm-sheet border rounded-lg p-3 h-100"
                                                              href="<?= $smUrl('verifica' . $smGroup . '.pdf') ?>"
                                                              download><span class="sm-number"
                                                                             aria-hidden="true"><?= sprintf('%02d', $smGroup) ?></span><span><strong>Gruppo <?= $smGroup ?></strong><small
                                    class="d-block text-secondary">Verifica · PDF</small></span><span
                                class="fa fa-download ml-auto text-purple" aria-hidden="true"></span></a></div>
            <?php endfor; ?>
        </div>
    </section>
    <section class="container project-text mb-5" aria-labelledby="sm-final-title">
        <h2 class="text-left mb-0 pb-3" id="sm-final-title"><span class="text-warning">La soluzione</span> inaspettata
        </h2>
        <blockquote class="sm-quote border-warning mb-4">
            <span class="fa fa-quote-left text-warning" aria-hidden="true"></span>
            <p>«Questa verifica è stata costruita per voi, perché ieri una domanda è rimasta senza risposta».</p>
        </blockquote>
        <p class="text-p-plus">Al termine della verifica, mostro la soluzione comune alla LIM e gli studenti scoprono
            così qual era uno dei miei videogiochi preferiti.</p>
        <button type="button" class="sm-action sm-action-primary" id="sm-reveal" aria-expanded="false"
                aria-controls="sm-panel">Mostra la
            costruzione finale
        </button>
        <div id="sm-panel" hidden class="mt-3">
            <div class="sm-controls" id="sm-controls" hidden>
                <p class="text-p-plus">Esplora la costruzione mostrando o nascondendo le soluzioni dei singoli
                    gruppi.</p>
                <fieldset>
                    <legend>Soluzioni dei gruppi</legend>
                    <div class="sm-options">
                        <?php for ($smGroup = 1; $smGroup <= 6; $smGroup++): ?><label><input type="checkbox"
                                                                                             data-sm-group="<?= $smGroup - 1 ?>"
                                                                                             checked>
                            Gruppo <?= $smGroup ?></label><?php endfor; ?>
                    </div>
                </fieldset>
                <div class="sm-options mt-3">
                    <button type="button" class="sm-action" id="sm-all">Mostra tutti</button>
                    <button type="button" class="sm-action" id="sm-none">Nascondi tutti</button>
                    <label><input type="checkbox" id="sm-grid" checked> Griglia</label><label><input type="checkbox"
                                                                                                     id="sm-axes"
                                                                                                     checked>
                        Assi</label><label><input type="checkbox" id="sm-labels"> Nomi dei punti</label></div>
            </div>
            <p id="sm-status" role="status">Caricamento di GeoGebra…</p>
            <div id="sm-ggb" data-file="<?= $smUrl('mario-bros.ggb') ?>"></div>
            <p class="mt-3"><a href="https://www.geogebra.org/m/xrpsnegk" target="_blank" rel="noopener noreferrer">Apri
                    il progetto originale su GeoGebra <span class="fa fa-external-link" aria-hidden="true"></span></a>
            </p>
        </div>
        <noscript><p><a href="https://www.geogebra.org/m/xrpsnegk">Esplora la costruzione su GeoGebra</a></p></noscript>
    </section>
</div>
<script>
    (function () {
        'use strict';
        var byId = function (id) {
            return document.getElementById(id);
        };
        var reveal = byId('sm-reveal'), panel = byId('sm-panel'), host = byId('sm-ggb'), status = byId('sm-status'),
            controls = byId('sm-controls');
        var checks = Array.from(controls.querySelectorAll('[data-sm-group]')), api = null, started = false;
        var groups = [["q1", "a", "d", "c", "b", "A", "D", "C", "B", "q2", "e", "f", "g", "h", "E", "F", "G", "H", "poly2", "f_1", "n", "o", "p", "q", "g_1", "N", "O", "P", "Q"], ["t1", "q_1", "r", "s", "R", "S", "Q", "poly3", "p_1", "r_1", "s_1", "t", "u", "v", "P", "T", "U", "V", "poly4", "u_1", "w", "z_1", "a_1", "t_1", "W", "Z", "A_1", "q3", "s_2", "b_1", "c_1", "q_2", "B_1", "C_1"], ["poly6", "l_1", "m_1", "n_1", "k_2", "j_2", "F_1", "E_1", "G_1", "K", "J", "q4", "f_2", "g_2", "h_2", "i_2", "D_1", "H_1", "I_1", "J_1", "q9", "j", "k", "i", "l", "I", "L"], ["poly7", "l_2", "m_2", "n_2", "p_2", "r_2", "H_1", "K_1", "L_1", "M_1", "I_1", "q5", "t_2", "a_2", "o_1", "b_2", "N_1", "O_1", "q6", "m_3", "n_3", "p_3", "r_3", "Q_1", "R_1", "W_1", "P_1", "t3", "t_3", "a_3", "b_3", "Z_1"], ["poly8", "w_2", "c_2", "d_2", "e_2", "f_3", "g_3", "h_3", "v_1", "i_3", "W", "P_1", "Q_1", "R_1", "S_1", "T_1", "U_1", "V_1", "D_1", "poly9", "c_3", "d_3", "e_3", "f_4", "g_4", "Z_1", "A_2", "B_2", "C_2", "q7", "h_4", "i_4", "j_4", "k_4", "D_2", "E_2", "F_2"], ["t2", "j_3", "k_3", "l_3", "U_1", "T_1", "V_1", "q8", "l_4", "m_4", "n_4", "p_4", "G_2", "H_2", "I_2", "J_2", "t4", "q_4", "r_4", "s_4", "K_2", "L_2", "M_2"], ["poly5", "h_1", "z_2", "w_1", "d_1", "e_1", "i_1", "q_3", "j_1", "k_1", "s_3", "A_1", "Z", "W", "D_1", "E_1", "F_1", "Q", "C_1", "B_1", "S"]];

        function update() {
            if (!api) return;
            var visible = new Set();
            groups.forEach(function (g, i) {
                if (i === 6 ? checks[1].checked && checks[2].checked : checks[i].checked) g.forEach(function (n) {
                    visible.add(n);
                });
            });
            Array.from(api.getAllObjectNames()).forEach(function (n) {
                api.setVisible(n, visible.has(n));
                if (api.getObjectType(n) === 'point') api.setLabelVisible(n, visible.has(n) && byId('sm-labels').checked);
            });
            api.setGridVisible(byId('sm-grid').checked);
            api.setAxesVisible(byId('sm-axes').checked, byId('sm-axes').checked);
        }

        function resize() {
            if (!api || panel.hidden) return;
            var w = Math.max(1, host.clientWidth), h = Math.max(340, Math.round(w * .72));
            api.setSize(w, h);
            var unit = Math.min(w / 22, h / 22);
            api.setCoordSystem(-1 - w / (2 * unit), -1 + w / (2 * unit), 2 - h / (2 * unit), 2 + h / (2 * unit));
        }

        function fail() {
            status.textContent = 'Impossibile caricare la costruzione. Usa il collegamento al progetto originale.';
        }

        function load() {
            var timer = setTimeout(function () {
                if (!api) fail();
            }, 25000);

            function inject() {
                try {
                    new GGBApplet({
                        appName: 'classic',
                        filename: host.dataset.file,
                        width: Math.max(1, host.clientWidth),
                        height: Math.max(340, Math.round(host.clientWidth * .72)),
                        showToolBar: false,
                        showMenuBar: false,
                        showAlgebraInput: false,
                        showResetIcon: false,
                        enableRightClick: false,
                        enableShiftDragZoom: false,
                        appletOnLoad: function (a) {
                            clearTimeout(timer);
                            api = a;
                            try {
                                api.setPerspective('G');
                                controls.hidden = false;
                                resize();
                                update();
                                status.textContent = '';
                            } catch (e) {
                                fail();
                            }
                        }
                    }, true).inject('sm-ggb');
                } catch (e) {
                    clearTimeout(timer);
                    fail();
                }
            }

            if (window.GGBApplet) {
                inject();
                return;
            }
            var script = document.createElement('script');
            script.src = 'https://www.geogebra.org/apps/deployggb.js';
            script.onload = inject;
            script.onerror = function () {
                clearTimeout(timer);
                fail();
            };
            document.head.appendChild(script);
        }

        reveal.addEventListener('click', function () {
            panel.hidden = !panel.hidden;
            reveal.setAttribute('aria-expanded', String(!panel.hidden));
            reveal.textContent = panel.hidden ? 'Mostra la costruzione finale' : 'Nascondi la costruzione finale';
            if (!panel.hidden) {
                if (!started) {
                    started = true;
                    load();
                } else resize();
            }
        });
        controls.addEventListener('change', update);
        byId('sm-all').addEventListener('click', function () {
            checks.forEach(function (c) {
                c.checked = true;
            });
            update();
        });
        byId('sm-none').addEventListener('click', function () {
            checks.forEach(function (c) {
                c.checked = false;
            });
            update();
        });
        window.addEventListener('resize', resize);
    }());
</script>
