<?php
$pocBase = rtrim($dominio, '/') . '/';
$pocUrl = $pocBase . 'poc-a-poc/';
$pocImage = $pocBase . 'foto/poc-a-poc/1.jpg';
?>
<div class="container">
    <a class="poc-content box-link bg-surface-light" href="<?= htmlspecialchars($pocUrl, ENT_QUOTES, 'UTF-8') ?>">
        <div class="poc-text d-flex flex-column justify-content-between">
            <div>
                <span class="poc-overline text-purple">Sottoradice cresce</span>
                <h2 class="poc-title serif font-weight-700 text-left mt-2 mb-3 pb-0">Quattro agenzie, <span
                            class="text-pink">un progetto comune.</span></h2>
                <p class="poc-description mt-0">Sottoradice diventa un laboratorio di professioni ICT: quattro agenzie di
                    studenti lavorano a specifiche commesse per sviluppare il sito.</p>
            </div>
            <div class="poc-cta border-top pt-3 mt-3">
                <div>
                    <strong>POC-a-POC!</strong>
                    <span class="poc-tagline">Una professione alla volta.</span>
                </div>
                <span class="poc-arrow fa fa-arrow-right" aria-hidden="true"></span>
            </div>
        </div>
        <figure class="poc-photo mb-0">
            <img src="<?= htmlspecialchars($pocImage, ENT_QUOTES, 'UTF-8') ?>"
                 alt="Gli studenti del laboratorio POC-a-POC con il sito Sottoradice sul monitor" width="2040"
                 height="1530" loading="lazy">
        </figure>
    </a>
</div>
